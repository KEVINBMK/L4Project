<?php

declare(strict_types=1);

namespace App\Module\Tache\Presentation\Api;

use App\Module\Document\Infrastructure\Persistence\Doctrine\DocumentRepository;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\UserRepository;
use App\Module\Security\Domain\Service\DocumentVisibilityService;
use App\Module\Security\Domain\Service\RolePolicy;
use App\Module\Security\Infrastructure\Security\DocumentVoter;
use App\Module\Security\Infrastructure\Security\TaskVoter;
use App\Module\Tache\Application\Handler\AffecterTacheHandler;
use App\Module\Tache\Application\Handler\CreerTacheHandler;
use App\Module\Tache\Application\Handler\DemarrerTraitementHandler;
use App\Module\Tache\Application\Handler\TransmettreTacheHandler;
use App\Module\Tache\Domain\Entity\Tache;
use App\Module\Tache\Infrastructure\Persistence\Doctrine\TacheRepository;
use App\Module\Tache\Presentation\Api\Dto\TaskAssignInputDto;
use App\Module\Tache\Presentation\Api\Dto\TaskCreateInputDto;
use App\Module\Tache\Presentation\Api\Dto\TaskOutputDto;
use App\Shared\Domain\Enum\DeviationReason;
use App\Shared\Domain\Enum\Priority;
use App\Shared\Domain\Exception\BusinessRuleViolation;
use DateTimeImmutable;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/v1/taches')]
final class TaskApiController extends AbstractController
{
    public function __construct(
        private readonly RolePolicy $rolePolicy,
        private readonly DocumentVisibilityService $visibility,
        private readonly SerializerInterface $serializer,
        private readonly ValidatorInterface $validator,
    ) {
    }

    #[Route('', name: 'api_v1_taches_index', methods: ['GET'])]
    public function index(TacheRepository $tasks): JsonResponse
    {
        if ($denied = $this->businessAccessDeniedResponse()) {
            return $denied;
        }
        /** @var User $user */
        $user = $this->getUser();

        $items = array_map(
            static fn (Tache $task): array => TaskOutputDto::fromTask($task),
            $tasks->findVisibleForUser($user),
        );

        return new JsonResponse(['data' => $items, 'meta' => ['count' => count($items), 'apiVersion' => 'v1']]);
    }

    #[Route('', name: 'api_v1_taches_create', methods: ['POST'])]
    public function create(
        Request $request,
        DocumentRepository $documents,
        UserRepository $users,
        CreerTacheHandler $creer,
    ): JsonResponse {
        if ($denied = $this->businessAccessDeniedResponse()) {
            return $denied;
        }
        $this->denyAccessUnlessGranted(TaskVoter::CREATE);
        /** @var User $user */
        $user = $this->getUser();

        try {
            /** @var TaskCreateInputDto $input */
            $input = $this->serializer->deserialize($request->getContent() ?: '{}', TaskCreateInputDto::class, 'json');
        } catch (\Throwable) {
            return $this->jsonError('INVALID_JSON', 'Corps JSON invalide.', 400);
        }

        $errors = $this->validator->validate($input);
        if (count($errors) > 0) {
            return $this->validationErrorResponse($errors);
        }

        $document = $documents->findOneByPublicId($input->documentId);
        if (!$document) {
            return $this->jsonError('DOCUMENT_NOT_FOUND', 'Document introuvable.', 404);
        }
        $this->denyAccessUnlessGranted(DocumentVoter::ASSIGN, $document);

        $official = $users->findOneByPublicId($input->responsableOfficielId);
        if (!$official instanceof User) {
            return $this->jsonError('INVALID_REFERENCE', 'Responsable officiel introuvable.', 400);
        }
        $actual = $input->executantReelId
            ? $users->findOneByPublicId($input->executantReelId)
            : null;
        if ($input->executantReelId && !$actual instanceof User) {
            return $this->jsonError('INVALID_REFERENCE', 'Exécutant réel introuvable.', 400);
        }

        $task = (new Tache())
            ->setTitre($input->titre)
            ->setDescription($input->description)
            ->setResponsableOfficiel($official)
            ->setExecutantReel($actual)
            ->setPriorite(Priority::from($input->priorite));
        if ($input->motifEcart) {
            $task->setMotifEcart(DeviationReason::from($input->motifEcart));
        }
        if ($input->echeance) {
            $task->setEcheance(new DateTimeImmutable($input->echeance));
        }

        try {
            $task = $creer($document, $task, $user);
        } catch (BusinessRuleViolation $exception) {
            return $this->jsonError('BUSINESS_RULE', $exception->getMessage(), 403);
        }

        return new JsonResponse([
            'data' => TaskOutputDto::fromTask($task),
            'meta' => ['apiVersion' => 'v1'],
        ], 201);
    }

    #[Route('/{publicId}', name: 'api_v1_taches_show', methods: ['GET'])]
    public function show(string $publicId, TacheRepository $tasks): JsonResponse
    {
        if ($denied = $this->businessAccessDeniedResponse()) {
            return $denied;
        }
        /** @var User $user */
        $user = $this->getUser();

        $task = $tasks->findOneByPublicId($publicId);
        if (!$task) {
            return $this->jsonError('TASK_NOT_FOUND', 'Tâche introuvable.', 404);
        }
        $document = $task->getDocument();
        if (!$document || !$this->visibility->canViewDocument($user, $document)) {
            return $this->jsonError('TASK_FORBIDDEN', 'Accès refusé à cette tâche.', 403);
        }

        return new JsonResponse(['data' => TaskOutputDto::fromTask($task)]);
    }

    #[Route('/{publicId}/affecter', name: 'api_v1_taches_assign', methods: ['POST'])]
    public function assign(
        string $publicId,
        Request $request,
        TacheRepository $tasks,
        DocumentRepository $documents,
        UserRepository $users,
        AffecterTacheHandler $affecter,
    ): JsonResponse {
        if ($denied = $this->businessAccessDeniedResponse()) {
            return $denied;
        }
        /** @var User $user */
        $user = $this->getUser();

        $task = $tasks->findOneByPublicId($publicId);
        $document = $task?->getDocument();
        if (!$task || !$document) {
            // Autoriser aussi l’affectation initiale via documentId dans le corps si la tâche n’existe pas encore.
            try {
                /** @var TaskAssignInputDto $probe */
                $probe = $this->serializer->deserialize($request->getContent() ?: '{}', TaskAssignInputDto::class, 'json');
            } catch (\Throwable) {
                return $this->jsonError('TASK_NOT_FOUND', 'Tâche introuvable.', 404);
            }

            return $this->jsonError('TASK_NOT_FOUND', 'Tâche introuvable. Créez d’abord la tâche via POST /api/v1/taches.', 404);
        }

        $this->denyAccessUnlessGranted(DocumentVoter::ASSIGN, $document);

        try {
            /** @var TaskAssignInputDto $input */
            $input = $this->serializer->deserialize($request->getContent() ?: '{}', TaskAssignInputDto::class, 'json');
        } catch (\Throwable) {
            return $this->jsonError('INVALID_JSON', 'Corps JSON invalide.', 400);
        }

        $errors = $this->validator->validate($input);
        if (count($errors) > 0) {
            return $this->validationErrorResponse($errors);
        }

        $official = $users->findOneByPublicId($input->responsableOfficielId);
        if (!$official instanceof User) {
            return $this->jsonError('INVALID_REFERENCE', 'Responsable officiel introuvable.', 400);
        }
        $actual = $input->executantReelId
            ? $users->findOneByPublicId($input->executantReelId)
            : $official;
        if (!$actual instanceof User) {
            return $this->jsonError('INVALID_REFERENCE', 'Exécutant réel introuvable.', 400);
        }

        $task->setResponsableOfficiel($official)
            ->setExecutantReel($actual)
            ->setPriorite(Priority::from($input->priorite));
        if ($input->titre) {
            $task->setTitre($input->titre);
        }
        if ($input->description !== null) {
            $task->setDescription($input->description);
        }
        if ($input->motifEcart) {
            $task->setMotifEcart(DeviationReason::from($input->motifEcart));
        } elseif ($actual->getId() === $official->getId()) {
            $task->setMotifEcart(null);
        }
        if ($input->echeance) {
            $task->setEcheance(new DateTimeImmutable($input->echeance));
        }

        try {
            $task = $affecter($document, $task, $user);
        } catch (BusinessRuleViolation $exception) {
            return $this->jsonError('BUSINESS_RULE', $exception->getMessage(), 403);
        }

        return new JsonResponse(['data' => TaskOutputDto::fromTask($task), 'meta' => ['apiVersion' => 'v1']]);
    }

    #[Route('/{publicId}/commencer', name: 'api_v1_taches_start', methods: ['POST'])]
    public function start(string $publicId, Request $request, TacheRepository $tasks, DemarrerTraitementHandler $demarrer): JsonResponse
    {
        if ($denied = $this->businessAccessDeniedResponse()) {
            return $denied;
        }
        /** @var User $user */
        $user = $this->getUser();

        $task = $tasks->findOneByPublicId($publicId);
        if (!$task) {
            return $this->jsonError('TASK_NOT_FOUND', 'Tâche introuvable.', 404);
        }
        $this->denyAccessUnlessGranted(TaskVoter::START, $task);
        $document = $task->getDocument() ?? throw $this->createNotFoundException();

        $payload = json_decode($request->getContent() ?: '{}', true) ?? [];
        $observation = \is_array($payload) ? ($payload['observation'] ?? null) : null;

        try {
            $demarrer($document, $user, \is_string($observation) ? $observation : null);
        } catch (BusinessRuleViolation $exception) {
            return $this->jsonError('BUSINESS_RULE', $exception->getMessage(), 403);
        }

        return new JsonResponse(['data' => TaskOutputDto::fromTask($task), 'meta' => ['apiVersion' => 'v1']]);
    }

    #[Route('/{publicId}/transmettre', name: 'api_v1_taches_transmit', methods: ['POST'])]
    public function transmit(string $publicId, Request $request, TacheRepository $tasks, TransmettreTacheHandler $transmettre): JsonResponse
    {
        if ($denied = $this->businessAccessDeniedResponse()) {
            return $denied;
        }
        /** @var User $user */
        $user = $this->getUser();

        $task = $tasks->findOneByPublicId($publicId);
        if (!$task) {
            return $this->jsonError('TASK_NOT_FOUND', 'Tâche introuvable.', 404);
        }
        $this->denyAccessUnlessGranted(TaskVoter::TRANSMIT, $task);
        $document = $task->getDocument() ?? throw $this->createNotFoundException();

        $payload = json_decode($request->getContent() ?: '{}', true) ?? [];
        $observation = \is_array($payload) ? ($payload['observation'] ?? null) : null;

        try {
            $transmettre($document, $user, \is_string($observation) ? $observation : null);
        } catch (BusinessRuleViolation $exception) {
            return $this->jsonError('BUSINESS_RULE', $exception->getMessage(), 403);
        }

        return new JsonResponse(['data' => TaskOutputDto::fromTask($task), 'meta' => ['apiVersion' => 'v1']]);
    }

    private function businessAccessDeniedResponse(): ?JsonResponse
    {
        $user = $this->getUser();
        if ($user instanceof User && $this->rolePolicy->canAccessBusiness($user) && !$user->hasRoleCode('ROLE_ADMIN')) {
            return null;
        }

        return $this->jsonError('BUSINESS_ACCESS_FORBIDDEN', 'Accès métier refusé.', 403);
    }

    private function jsonError(string $code, string $message, int $status): JsonResponse
    {
        return new JsonResponse(['error' => ['code' => $code, 'message' => $message]], $status);
    }

    private function validationErrorResponse(iterable $errors): JsonResponse
    {
        $details = [];
        foreach ($errors as $error) {
            $details[] = [
                'field' => $error->getPropertyPath(),
                'message' => $error->getMessage(),
            ];
        }

        return new JsonResponse([
            'error' => [
                'code' => 'VALIDATION_FAILED',
                'message' => 'Les données fournies sont invalides.',
                'details' => $details,
            ],
        ], 400);
    }
}
