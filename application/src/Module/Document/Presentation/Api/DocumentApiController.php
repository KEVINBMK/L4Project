<?php

declare(strict_types=1);

namespace App\Module\Document\Presentation\Api;

use App\Module\Document\Application\Handler\EnregistrerDocumentHandler;
use App\Module\Document\Application\Handler\ModifierDocumentHandler;
use App\Module\Document\Domain\Entity\Document;
use App\Module\Document\Domain\Entity\TypeDocument;
use App\Module\Document\Infrastructure\Persistence\Doctrine\DocumentRepository;
use App\Module\Document\Infrastructure\Persistence\Doctrine\TypeDocumentRepository;
use App\Module\Document\Presentation\Api\Dto\DocumentCreateInputDto;
use App\Module\Document\Presentation\Api\Dto\DocumentOutputDto;
use App\Module\Document\Presentation\Api\Dto\DocumentUpdateInputDto;
use App\Module\Organisation\Domain\Entity\Bureau;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\BureauRepository;
use App\Module\Security\Domain\Service\DocumentVisibilityService;
use App\Module\Security\Domain\Service\RolePolicy;
use App\Module\Security\Infrastructure\Security\DocumentVoter;
use App\Module\Tracabilite\Infrastructure\Persistence\Doctrine\HistoriqueActionRepository;
use App\Shared\Domain\Enum\ConfidentialityLevel;
use App\Shared\Domain\Exception\BusinessRuleViolation;
use DateTimeImmutable;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/v1/documents')]
final class DocumentApiController extends AbstractController
{
    public function __construct(
        private readonly RolePolicy $rolePolicy,
        private readonly DocumentVisibilityService $visibility,
        private readonly SerializerInterface $serializer,
        private readonly ValidatorInterface $validator,
    ) {
    }

    #[Route('', name: 'api_v1_documents_index', methods: ['GET'])]
    public function index(Request $request, DocumentRepository $documents): JsonResponse
    {
        if ($denied = $this->businessAccessDeniedResponse()) {
            return $denied;
        }
        /** @var User $user */
        $user = $this->getUser();

        $items = array_map(
            fn (Document $document): array => DocumentOutputDto::fromDocument($document, $user, $this->visibility),
            $documents->searchVisible(
                $user,
                $request->query->getString('q') ?: null,
                $request->query->getString('statut') ?: null,
                $request->query->getString('bureau') ?: null,
                100,
            ),
        );

        return new JsonResponse(['data' => $items, 'meta' => ['count' => count($items), 'apiVersion' => 'v1']]);
    }

    #[Route('', name: 'api_v1_documents_create', methods: ['POST'])]
    public function create(
        Request $request,
        EnregistrerDocumentHandler $enregistrer,
        TypeDocumentRepository $types,
        BureauRepository $bureaux,
    ): JsonResponse {
        if ($denied = $this->businessAccessDeniedResponse()) {
            return $denied;
        }
        $this->denyAccessUnlessGranted(DocumentVoter::CREATE);
        /** @var User $user */
        $user = $this->getUser();

        try {
            /** @var DocumentCreateInputDto $input */
            $input = $this->serializer->deserialize($request->getContent() ?: '{}', DocumentCreateInputDto::class, 'json');
        } catch (\Throwable) {
            return $this->jsonError('INVALID_JSON', 'Corps JSON invalide.', 400);
        }

        $errors = $this->validator->validate($input);
        if (count($errors) > 0) {
            return $this->validationErrorResponse($errors);
        }

        $type = $types->findOneBy(['code' => strtoupper($input->typeCode), 'actif' => true]);
        $bureau = $bureaux->findOneByPublicId($input->bureauCourantId) ?? $bureaux->findOneBy(['code' => strtoupper($input->bureauCourantId)]);
        if (!$type instanceof TypeDocument || !$bureau instanceof Bureau) {
            return $this->jsonError('INVALID_REFERENCE', 'Type de document ou bureau invalide.', 400);
        }

        $document = (new Document())
            ->setDesignation($input->objet)
            ->setProvenance($input->provenance)
            ->setDestination($input->destination)
            ->setDateReception(new DateTimeImmutable($input->dateReception))
            ->setTypeDocument($type)
            ->setBureauCourant($bureau)
            ->setNiveauConfidentialite(ConfidentialityLevel::from($input->niveauConfidentialite))
            ->setObservation($input->observation);
        if ($input->bureauOrigineId) {
            $origine = $bureaux->findOneByPublicId($input->bureauOrigineId) ?? $bureaux->findOneBy(['code' => strtoupper($input->bureauOrigineId)]);
            if ($origine instanceof Bureau) {
                $document->setBureauOrigine($origine);
            }
        }

        try {
            $enregistrer($document, $user);
        } catch (BusinessRuleViolation $exception) {
            return $this->jsonError('BUSINESS_RULE', $exception->getMessage(), 403);
        }

        return new JsonResponse([
            'data' => DocumentOutputDto::fromDocument($document, $user, $this->visibility),
            'meta' => ['apiVersion' => 'v1'],
        ], 201);
    }

    #[Route('/{publicId}', name: 'api_v1_documents_show', methods: ['GET'])]
    public function show(string $publicId, DocumentRepository $documents): JsonResponse
    {
        if ($denied = $this->businessAccessDeniedResponse()) {
            return $denied;
        }
        /** @var User $user */
        $user = $this->getUser();

        $document = $documents->findOneByPublicId($publicId);
        if (!$document) {
            return $this->jsonError('DOCUMENT_NOT_FOUND', 'Document introuvable.', 404);
        }
        if (!$this->visibility->canViewDocument($user, $document)) {
            return $this->jsonError('DOCUMENT_FORBIDDEN', 'Accès refusé à ce dossier.', 403);
        }

        return new JsonResponse(['data' => DocumentOutputDto::fromDocument($document, $user, $this->visibility)]);
    }

    #[Route('/{publicId}', name: 'api_v1_documents_update', methods: ['PATCH'])]
    public function update(
        string $publicId,
        Request $request,
        DocumentRepository $documents,
        ModifierDocumentHandler $modifier,
        TypeDocumentRepository $types,
        BureauRepository $bureaux,
    ): JsonResponse {
        if ($denied = $this->businessAccessDeniedResponse()) {
            return $denied;
        }
        /** @var User $user */
        $user = $this->getUser();

        $document = $documents->findOneByPublicId($publicId);
        if (!$document) {
            return $this->jsonError('DOCUMENT_NOT_FOUND', 'Document introuvable.', 404);
        }
        $this->denyAccessUnlessGranted(DocumentVoter::EDIT, $document);

        try {
            /** @var DocumentUpdateInputDto $input */
            $input = $this->serializer->deserialize($request->getContent() ?: '{}', DocumentUpdateInputDto::class, 'json');
        } catch (\Throwable) {
            return $this->jsonError('INVALID_JSON', 'Corps JSON invalide.', 400);
        }

        $errors = $this->validator->validate($input);
        if (count($errors) > 0) {
            return $this->validationErrorResponse($errors);
        }

        if ($input->objet !== null) {
            $document->setDesignation($input->objet);
        }
        if ($input->provenance !== null) {
            $document->setProvenance($input->provenance);
        }
        if ($input->destination !== null) {
            $document->setDestination($input->destination);
        }
        if ($input->dateReception !== null) {
            $document->setDateReception(new DateTimeImmutable($input->dateReception));
        }
        if ($input->typeCode !== null) {
            $type = $types->findOneBy(['code' => strtoupper($input->typeCode), 'actif' => true]);
            if (!$type instanceof TypeDocument) {
                return $this->jsonError('INVALID_REFERENCE', 'Type de document invalide.', 400);
            }
            $document->setTypeDocument($type);
        }
        if ($input->bureauCourantId !== null) {
            $bureau = $bureaux->findOneByPublicId($input->bureauCourantId) ?? $bureaux->findOneBy(['code' => strtoupper($input->bureauCourantId)]);
            if (!$bureau instanceof Bureau) {
                return $this->jsonError('INVALID_REFERENCE', 'Bureau invalide.', 400);
            }
            $document->setBureauCourant($bureau);
        }
        if ($input->bureauOrigineId !== null) {
            $origine = $bureaux->findOneByPublicId($input->bureauOrigineId) ?? $bureaux->findOneBy(['code' => strtoupper($input->bureauOrigineId)]);
            if ($origine instanceof Bureau) {
                $document->setBureauOrigine($origine);
            }
        }
        if ($input->niveauConfidentialite !== null) {
            $document->setNiveauConfidentialite(ConfidentialityLevel::from($input->niveauConfidentialite));
        }
        if ($input->observation !== null) {
            $document->setObservation($input->observation);
        }

        try {
            $modifier($document, $user);
        } catch (BusinessRuleViolation $exception) {
            return $this->jsonError('BUSINESS_RULE', $exception->getMessage(), 403);
        }

        return new JsonResponse([
            'data' => DocumentOutputDto::fromDocument($document, $user, $this->visibility),
            'meta' => ['apiVersion' => 'v1'],
        ]);
    }

    #[Route('/{publicId}/historique', name: 'api_v1_documents_history', methods: ['GET'])]
    public function history(string $publicId, DocumentRepository $documents, HistoriqueActionRepository $history): JsonResponse
    {
        if ($denied = $this->businessAccessDeniedResponse()) {
            return $denied;
        }
        /** @var User $user */
        $user = $this->getUser();

        $document = $documents->findOneByPublicId($publicId);
        if (!$document) {
            return $this->jsonError('DOCUMENT_NOT_FOUND', 'Document introuvable.', 404);
        }
        if (!$this->visibility->canViewDocument($user, $document)) {
            return $this->jsonError('DOCUMENT_FORBIDDEN', 'Accès refusé à ce dossier.', 403);
        }

        $canConfidential = $this->visibility->canViewConfidential($user, $document);
        $items = array_map(static function ($event) use ($canConfidential): array {
            return [
                'id' => $event->getPublicId(),
                'type' => $event->getTypeEvenement()->value,
                'action' => $event->getAction(),
                'ancienStatut' => $event->getAncienStatut(),
                'nouveauStatut' => $event->getNouveauStatut(),
                'motif' => $canConfidential ? $event->getMotif() : null,
                'observation' => $canConfidential ? $event->getObservation() : null,
                'acteur' => $event->getActeur()?->getNomComplet(),
                'date' => $event->getCreatedAt()->format(DATE_ATOM),
            ];
        }, $history->findByDocumentPublicId($publicId));

        return new JsonResponse(['data' => $items, 'meta' => ['count' => count($items)]]);
    }

    private function businessAccessDeniedResponse(): ?JsonResponse
    {
        $user = $this->getUser();
        if ($user instanceof User && $this->rolePolicy->canAccessBusiness($user) && !$user->hasRoleCode('ROLE_ADMIN')) {
            return null;
        }

        return $this->jsonError('BUSINESS_ACCESS_FORBIDDEN', 'Ce compte ne peut pas accéder aux dossiers métier.', 403);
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
