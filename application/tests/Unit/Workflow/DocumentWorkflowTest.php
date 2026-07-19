<?php

declare(strict_types=1);

namespace App\Tests\Unit\Workflow;

use App\Module\Document\Domain\Entity\Document;
use App\Shared\Domain\Enum\DocumentStatus;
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
}
