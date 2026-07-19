<?php

declare(strict_types=1);

namespace App\Tests\Unit\Workflow;

use App\Module\Document\Domain\Entity\Document;
use App\Module\Document\Domain\Workflow\WorkflowStatusCorrespondence;
use App\Shared\Domain\Enum\DocumentStatus;
use App\Shared\Domain\Enum\TaskStatus;
use App\Shared\Domain\Enum\TransitionAction;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Workflow\WorkflowInterface;

final class DocumentWorkflowTest extends KernelTestCase
{
    public function testCoreDocumentWorkflowTransitions(): void
    {
        self::bootKernel();
        /** @var WorkflowInterface $workflow */
        $workflow = self::getContainer()->get('state_machine.document_lifecycle');
        $document = new Document();

        self::assertSame(DocumentStatus::ENREGISTRE, $document->getStatutCourant());
        self::assertTrue($workflow->can($document, 'mettre_en_action'));
        $workflow->apply($document, 'mettre_en_action');
        self::assertSame(DocumentStatus::MIS_EN_ACTION, $document->getStatutCourant());
        $workflow->apply($document, 'affecter');
        $workflow->apply($document, 'demarrer_traitement');
        self::assertSame(DocumentStatus::EN_TRAITEMENT, $document->getStatutCourant());
    }

    public function testHierarchicalValidationPath(): void
    {
        self::bootKernel();
        /** @var WorkflowInterface $workflow */
        $workflow = self::getContainer()->get('state_machine.document_lifecycle');
        $document = new Document();

        $workflow->apply($document, 'mettre_en_action');
        $workflow->apply($document, 'affecter');
        $workflow->apply($document, 'demarrer_traitement');
        $workflow->apply($document, 'transmettre');
        self::assertSame(DocumentStatus::TRANSMIS, $document->getStatutCourant());

        self::assertTrue($workflow->can($document, 'soumettre_validation_bureau'));
        $workflow->apply($document, 'soumettre_validation_bureau');
        self::assertSame(DocumentStatus::EN_ATTENTE_VALIDATION_BUREAU, $document->getStatutCourant());

        $workflow->apply($document, 'valider_bureau');
        self::assertSame(DocumentStatus::EN_ATTENTE_VALIDATION_DIVISION, $document->getStatutCourant());

        $workflow->apply($document, 'valider_division');
        self::assertSame(DocumentStatus::EN_ATTENTE_DECISION_DIRECTION, $document->getStatutCourant());

        $workflow->apply($document, 'valider_direction');
        self::assertSame(DocumentStatus::VALIDE, $document->getStatutCourant());

        self::assertTrue($workflow->can($document, 'cloturer'));
        self::assertFalse($workflow->can($document, 'archiver'));
    }

    public function testCannotSkipBureauValidation(): void
    {
        self::bootKernel();
        /** @var WorkflowInterface $workflow */
        $workflow = self::getContainer()->get('state_machine.document_lifecycle');
        $document = new Document();
        $workflow->apply($document, 'mettre_en_action');
        $workflow->apply($document, 'affecter');
        $workflow->apply($document, 'demarrer_traitement');
        $workflow->apply($document, 'transmettre');
        $workflow->apply($document, 'soumettre_validation_bureau');

        self::assertFalse($workflow->can($document, 'valider_division'));
        self::assertFalse($workflow->can($document, 'valider_direction'));
        self::assertTrue($workflow->can($document, 'valider_bureau'));
    }

    public function testRejectedDocumentCannotBeClosed(): void
    {
        self::bootKernel();
        /** @var WorkflowInterface $workflow */
        $workflow = self::getContainer()->get('state_machine.document_lifecycle');
        $document = new Document();
        $workflow->apply($document, 'mettre_en_action');
        $workflow->apply($document, 'affecter');
        $workflow->apply($document, 'demarrer_traitement');
        $workflow->apply($document, 'transmettre');
        $workflow->apply($document, 'soumettre_validation_bureau');
        $workflow->apply($document, 'rejeter_bureau');

        self::assertSame(DocumentStatus::REJETE, $document->getStatutCourant());
        self::assertFalse($workflow->can($document, 'cloturer'));
    }

    public function testStatusCorrespondenceDocumentToTask(): void
    {
        $map = new WorkflowStatusCorrespondence();
        self::assertSame(TaskStatus::EN_VALIDATION_BUREAU, $map->expectedTaskStatus(DocumentStatus::EN_ATTENTE_VALIDATION_BUREAU));
        self::assertSame(TaskStatus::EN_VALIDATION_DIVISION, $map->expectedTaskStatus(DocumentStatus::EN_ATTENTE_VALIDATION_DIVISION));
        self::assertSame(TaskStatus::EN_DECISION_DIRECTION, $map->expectedTaskStatus(DocumentStatus::EN_ATTENTE_DECISION_DIRECTION));
        self::assertSame(TaskStatus::TERMINEE, $map->expectedTaskStatus(DocumentStatus::VALIDE));
        self::assertSame(TransitionAction::VALIDER_BUREAU, $map->resolveValidateAction(DocumentStatus::EN_ATTENTE_VALIDATION_BUREAU));
        self::assertSame(TransitionAction::VALIDER_DIRECTION, $map->resolveValidateAction(DocumentStatus::EN_ATTENTE_DECISION_DIRECTION));
    }
}
