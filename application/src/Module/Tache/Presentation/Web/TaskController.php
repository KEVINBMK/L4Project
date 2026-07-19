<?php

declare(strict_types=1);

namespace App\Module\Tache\Presentation\Web;

use App\Module\Document\Infrastructure\Persistence\Doctrine\DocumentRepository;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\BureauRepository;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\UserRepository;
use App\Module\Security\Infrastructure\Security\DocumentVoter;
use App\Module\Security\Infrastructure\Security\TaskVoter;
use App\Module\Tache\Application\Dto\TaskSearchCriteria;
use App\Module\Tache\Application\Handler\AffecterTacheHandler;
use App\Module\Tache\Application\Handler\DemarrerTraitementHandler;
use App\Module\Tache\Application\Handler\TransmettreTacheHandler;
use App\Module\Tache\Domain\Entity\Tache;
use App\Module\Tache\Infrastructure\Persistence\Doctrine\TacheRepository;
use App\Module\Tache\Presentation\Web\Form\TaskAssignmentType;
use App\Shared\Domain\Enum\Priority;
use App\Shared\Domain\Enum\TaskStatus;
use App\Shared\Domain\Exception\BusinessRuleViolation;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/taches')]
final class TaskController extends AbstractController
{
    #[Route('', name: 'app_tasks_index', methods: ['GET'])]
    public function index(
        Request $request,
        TacheRepository $tasks,
        BureauRepository $bureaux,
        UserRepository $users,
    ): Response
    {
        $user = $this->getUser();
        if (!$user instanceof User || $user->getId() === null) {
            throw $this->createAccessDeniedException();
        }

        $criteria = TaskSearchCriteria::fromRequest($request);
        $result = $tasks->searchAdvanced($user, $criteria);

        return $this->render('task/index.html.twig', [
            'tasks' => $result['items'],
            'statuses' => TaskStatus::cases(),
            'priorities' => Priority::cases(),
            'bureaux' => $bureaux->findBy(['actif' => true], ['nom' => 'ASC']),
            'users' => $users->findActiveUsers(),
            'criteria' => $criteria,
            'pagination' => $result,
        ]);
    }

    #[Route('/{publicId}', name: 'app_tasks_show', methods: ['GET'], priority: -10)]
    public function show(string $publicId, TacheRepository $tasks): Response
    {
        $task = $tasks->findOneByPublicId($publicId) ?? throw $this->createNotFoundException();
        $document = $task->getDocument() ?? throw $this->createNotFoundException();
        $this->denyAccessUnlessGranted(TaskVoter::VIEW, $task);

        return $this->render('task/show.html.twig', ['task' => $task, 'document' => $document]);
    }

    #[Route('/affecter/{documentPublicId}', name: 'app_tasks_assign', methods: ['GET', 'POST'])]
    public function assign(
        string $documentPublicId,
        Request $request,
        DocumentRepository $documents,
        TacheRepository $tasks,
        AffecterTacheHandler $affecter,
    ): Response {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }
        $document = $documents->findOneByPublicId($documentPublicId) ?? throw $this->createNotFoundException();
        $this->denyAccessUnlessGranted(DocumentVoter::ASSIGN, $document);
        $task = $tasks->findOneBy(['document' => $document]) ?? new Tache();
        if ($task->getTitre() === '') {
            $task->setTitre('Traitement — '.$document->getReference());
        }
        $form = $this->createForm(TaskAssignmentType::class, $task);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $affecter($document, $task, $user);
                $this->addFlash('success', 'La tâche a été affectée.');

                return $this->redirectToRoute('app_documents_show', ['publicId' => $document->getPublicId()]);
            } catch (BusinessRuleViolation $exception) {
                $this->addFlash('danger', $exception->getMessage());
            }
        }

        return $this->render('task/assign.html.twig', ['document' => $document, 'form' => $form]);
    }

    #[Route('/{publicId}/commencer', name: 'app_tasks_start', methods: ['POST'])]
    public function start(string $publicId, Request $request, TacheRepository $tasks, DemarrerTraitementHandler $demarrer): Response
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }
        $task = $tasks->findOneByPublicId($publicId) ?? throw $this->createNotFoundException();
        $document = $task->getDocument() ?? throw $this->createNotFoundException();
        $this->denyAccessUnlessGranted(TaskVoter::START, $task);
        if (!$this->isCsrfTokenValid('task_start_'.$task->getPublicId(), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }
        try {
            $demarrer($document, $user);
            $this->addFlash('success', 'Traitement démarré.');
        } catch (BusinessRuleViolation $exception) {
            $this->addFlash('danger', $exception->getMessage());
        }

        return $this->redirectToRoute('app_tasks_show', ['publicId' => $task->getPublicId()]);
    }

    #[Route('/{publicId}/transmettre', name: 'app_tasks_transmit', methods: ['POST'])]
    public function transmit(string $publicId, Request $request, TacheRepository $tasks, TransmettreTacheHandler $transmettre): Response
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }
        $task = $tasks->findOneByPublicId($publicId) ?? throw $this->createNotFoundException();
        $document = $task->getDocument() ?? throw $this->createNotFoundException();
        $this->denyAccessUnlessGranted(TaskVoter::TRANSMIT, $task);
        if (!$this->isCsrfTokenValid('task_transmit_'.$task->getPublicId(), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }
        try {
            $transmettre($document, $user, $request->request->getString('observation') ?: null);
            $this->addFlash('success', 'Tâche transmise.');
        } catch (BusinessRuleViolation $exception) {
            $this->addFlash('danger', $exception->getMessage());
        }

        return $this->redirectToRoute('app_tasks_show', ['publicId' => $task->getPublicId()]);
    }
}
