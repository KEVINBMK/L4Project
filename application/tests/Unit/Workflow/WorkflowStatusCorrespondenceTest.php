<?php

declare(strict_types=1);

namespace App\Tests\Unit\Workflow;

use App\Module\Document\Domain\Workflow\WorkflowStatusCorrespondence;
use App\Shared\Domain\Enum\DocumentStatus;
use App\Shared\Domain\Enum\TransitionAction;
use PHPUnit\Framework\TestCase;

final class WorkflowStatusCorrespondenceTest extends TestCase
{
    private WorkflowStatusCorrespondence $map;

    protected function setUp(): void
    {
        $this->map = new WorkflowStatusCorrespondence();
    }

    public function testLegacyEnAttenteValidationResolvesByNiveau(): void
    {
        self::assertSame(1, $this->map->hierarchicalLevel(DocumentStatus::EN_ATTENTE_VALIDATION, 0));
        self::assertSame(2, $this->map->hierarchicalLevel(DocumentStatus::EN_ATTENTE_VALIDATION, 1));
        self::assertSame(3, $this->map->hierarchicalLevel(DocumentStatus::EN_ATTENTE_VALIDATION, 2));
        self::assertSame(
            TransitionAction::VALIDER_DIVISION,
            $this->map->resolveValidateAction(DocumentStatus::EN_ATTENTE_VALIDATION, 1),
        );
    }

    public function testReturnAndRejectActionsByPlace(): void
    {
        self::assertSame(
            TransitionAction::RETOURNER_DIVISION,
            $this->map->resolveReturnAction(DocumentStatus::EN_ATTENTE_VALIDATION_DIVISION),
        );
        self::assertSame(
            TransitionAction::REJETER_DIRECTION,
            $this->map->resolveRejectAction(DocumentStatus::EN_ATTENTE_DECISION_DIRECTION),
        );
    }
}
