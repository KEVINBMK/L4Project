<?php

declare(strict_types=1);

namespace App\Module\Document\Presentation\Web;

use App\Module\Document\Application\Dto\DocumentSearchCriteria;
use App\Module\Document\Application\Handler\EnregistrerDocumentHandler;
use App\Module\Document\Application\Handler\ModifierDocumentHandler;
use App\Module\Document\Application\Service\DocumentPageViewModelFactory;
use App\Module\Document\Domain\Entity\Document;
use App\Module\Document\Infrastructure\Persistence\Doctrine\DocumentRepository;
use App\Module\Document\Infrastructure\Persistence\Doctrine\TypeDocumentRepository;
use App\Module\Document\Presentation\Web\Form\DocumentType;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\BureauRepository;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\UserRepository;
use App\Module\Security\Domain\Service\RolePolicy;
use App\Module\Security\Infrastructure\Security\DocumentVoter;
use App\Module\Tache\Infrastructure\Persistence\Doctrine\TacheRepository;
use App\Module\Tracabilite\Infrastructure\Persistence\Doctrine\HistoriqueActionRepository;
use App\Module\Validation\Infrastructure\Persistence\Doctrine\ValidationRepository;
use App\Shared\Domain\Enum\DocumentStatus;
use App\Shared\Domain\Enum\ConfidentialityLevel;
use App\Shared\Domain\Exception\BusinessRuleViolation;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/documents')]
final class DocumentController extends AbstractController
{
    #[Route('', name: 'app_documents_index', methods: ['GET'])]
    public function index(
        Request $request,
        DocumentRepository $documents,
        BureauRepository $bureaux,
        TypeDocumentRepository $types,
        UserRepository $users,
        RolePolicy $rolePolicy,
    ): Response
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }
        try {
            $rolePolicy->assertCanAccessBusiness($user);
        } catch (BusinessRuleViolation $exception) {
            throw $this->createAccessDeniedException($exception->getMessage());
        }
        $criteria = DocumentSearchCriteria::fromRequest($request);
        $result = $documents->searchAdvanced($user, $criteria);

        return $this->render('document/index.html.twig', [
            'documents' => $result['items'],
            'statuses' => DocumentStatus::cases(),
            'confidentialities' => ConfidentialityLevel::cases(),
            'bureaux' => $bureaux->findBy(['actif' => true], ['nom' => 'ASC']),
            'types' => $types->findBy(['actif' => true], ['ordreAffichage' => 'ASC', 'libelle' => 'ASC']),
            'users' => $users->findActiveUsers(),
            'criteria' => $criteria,
            'pagination' => $result,
        ]);
    }

    #[Route('/nouveau', name: 'app_documents_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EnregistrerDocumentHandler $enregistrer): Response
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }
        $this->denyAccessUnlessGranted(DocumentVoter::CREATE);

        $document = new Document();
        $form = $this->createForm(DocumentType::class, $document);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $enregistrer($document, $user);
                $this->addFlash('success', 'Le document a été enregistré avec la référence '.$document->getReference().'.');

                return $this->redirectToRoute('app_documents_show', ['publicId' => $document->getPublicId()]);
            } catch (BusinessRuleViolation $exception) {
                $this->addFlash('danger', $exception->getMessage());
            }
        }

        return $this->render('document/new.html.twig', ['form' => $form]);
    }

    #[Route('/{publicId}', name: 'app_documents_show', methods: ['GET'])]
    public function show(
        string $publicId,
        DocumentRepository $documents,
        TacheRepository $tasks,
        HistoriqueActionRepository $history,
        ValidationRepository $validations,
        DocumentPageViewModelFactory $pageFactory,
    ): Response {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        $document = $documents->findOneByPublicId($publicId) ?? throw $this->createNotFoundException('Document introuvable.');
        $this->denyAccessUnlessGranted(DocumentVoter::VIEW, $document);
        $task = $tasks->findOneBy(['document' => $document]);
        $canViewConfidential = $this->isGranted(DocumentVoter::VIEW_CONFIDENTIAL, $document);
        $historyItems = $history->findByDocumentPublicId($publicId);

        return $this->render('document/show.html.twig', [
            'document' => $document,
            'task' => $task,
            'history' => array_slice($historyItems, 0, 5),
            'history_total' => count($historyItems),
            'history_all' => $historyItems,
            'validations' => $validations->findBy(['document' => $document], ['createdAt' => 'DESC']),
            'can_view_confidential' => $canViewConfidential,
            'page' => $pageFactory->create($document, $task, $user, $canViewConfidential),
        ]);
    }

    #[Route('/{publicId}/modifier', name: 'app_documents_edit', methods: ['GET', 'POST'])]
    public function edit(
        string $publicId,
        Request $request,
        DocumentRepository $documents,
        ModifierDocumentHandler $modifier,
    ): Response {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }
        $document = $documents->findOneByPublicId($publicId) ?? throw $this->createNotFoundException('Document introuvable.');
        $this->denyAccessUnlessGranted(DocumentVoter::EDIT, $document);

        $form = $this->createForm(DocumentType::class, $document);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $modifier($document, $user);
                $this->addFlash('success', 'Métadonnées mises à jour.');

                return $this->redirectToRoute('app_documents_show', ['publicId' => $document->getPublicId()]);
            } catch (BusinessRuleViolation $exception) {
                $this->addFlash('danger', $exception->getMessage());
            }
        }

        return $this->render('document/edit.html.twig', ['form' => $form, 'document' => $document]);
    }
}
