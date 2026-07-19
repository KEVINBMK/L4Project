<?php

declare(strict_types=1);

namespace App\Module\Document\Presentation\Web;

use App\Module\Document\Application\Service\DocumentTransitionService;
use App\Module\Document\Domain\Entity\Document;
use App\Module\Document\Domain\Workflow\WorkflowStatusCorrespondence;
use App\Module\Document\Infrastructure\Persistence\Doctrine\DocumentRepository;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Security\Infrastructure\Security\DocumentVoter;
use App\Module\Tache\Infrastructure\Persistence\Doctrine\TacheRepository;
use App\Module\Validation\Presentation\Web\Form\DecisionType;
use App\Shared\Domain\Enum\DocumentStatus;
use App\Shared\Domain\Enum\TransitionAction;
use App\Shared\Domain\Exception\BusinessRuleViolation;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/documents/{publicId}/transition')]
final class TransitionController extends AbstractController
{
    public function __construct(private readonly WorkflowStatusCorrespondence $correspondence)
    {
    }

    #[Route('/{action}', name: 'app_documents_transition', methods: ['GET', 'POST'])]
    public function __invoke(
        string $publicId,
        string $action,
        Request $request,
        DocumentRepository $documents,
        TacheRepository $tasks,
        DocumentTransitionService $transitionService,
    ): Response {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }
        $document = $documents->findOneByPublicId($publicId) ?? throw $this->createNotFoundException();
        $this->denyAccessUnlessGranted(DocumentVoter::TRANSITION, $document);
        $task = $tasks->findOneBy(['document' => $document]);
        $transition = $this->resolveAction($action, $document);
        $requiredMotif = $transition->requiresMotif();
        $data = ['motif' => null, 'observation' => null];
        $form = $this->createForm(DecisionType::class, $data, ['motif_required' => $requiredMotif]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $payload = $form->getData();
                $transitionService->apply($document, $transition, $user, $task, $payload['motif'] ?? null, $payload['observation'] ?? null);
                $this->addFlash('success', 'Action enregistrée : '.$this->titleFor($action).'.');

                return $this->redirectToRoute('app_documents_show', ['publicId' => $publicId]);
            } catch (BusinessRuleViolation $exception) {
                $this->addFlash('danger', $exception->getMessage());
            }
        }

        return $this->render('document/transition.html.twig', [
            'document' => $document,
            'action_key' => $action,
            'action_title' => $this->titleFor($action),
            'form' => $form,
        ]);
    }

    private function resolveAction(string $action, Document $document): TransitionAction
    {
        return match ($action) {
            'mettre-en-action' => TransitionAction::METTRE_EN_ACTION,
            'demarrer' => TransitionAction::DEMARRER_TRAITEMENT,
            'transmettre' => TransitionAction::TRANSMETTRE,
            'demander-validation' => TransitionAction::SOUMETTRE_VALIDATION_BUREAU,
            'valider' => $this->correspondence->resolveValidateAction($document->getStatutCourant(), $document->getNiveauValidation()),
            'retourner' => $this->correspondence->resolveReturnAction($document->getStatutCourant(), $document->getNiveauValidation()),
            'corriger' => TransitionAction::CORRIGER,
            'rejeter' => $this->correspondence->resolveRejectAction($document->getStatutCourant(), $document->getNiveauValidation()),
            'bloquer' => TransitionAction::BLOQUER,
            'reprendre' => match ($document->getStatutAvantBlocage()) {
                DocumentStatus::AFFECTE, DocumentStatus::MIS_EN_ACTION => TransitionAction::REPRENDRE_AFFECTATION,
                DocumentStatus::EN_TRAITEMENT, DocumentStatus::RETOURNE_CORRECTION => TransitionAction::REPRENDRE_TRAITEMENT,
                default => TransitionAction::REPRENDRE_VALIDATION,
            },
            'cloturer' => TransitionAction::CLOTURER,
            'archiver' => TransitionAction::ARCHIVER,
            default => throw $this->createNotFoundException('Action inconnue.'),
        };
    }

    private function titleFor(string $action): string
    {
        return match ($action) {
            'mettre-en-action' => 'Mettre en action',
            'demarrer' => 'Démarrer le traitement',
            'transmettre' => 'Transmettre',
            'demander-validation' => 'Soumettre à la validation bureau',
            'valider' => 'Valider',
            'retourner' => 'Retourner pour correction',
            'corriger' => 'Reprendre les corrections',
            'rejeter' => 'Rejeter',
            'bloquer' => 'Déclarer un blocage',
            'reprendre' => 'Reprendre après blocage',
            'cloturer' => 'Clôturer',
            'archiver' => 'Archiver',
            default => 'Action',
        };
    }
}
