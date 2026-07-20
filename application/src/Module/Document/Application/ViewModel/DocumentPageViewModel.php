<?php

declare(strict_types=1);

namespace App\Module\Document\Application\ViewModel;

final readonly class DocumentPageViewModel
{
    /**
     * @param list<UiAction> $secondaryActions
     * @param list<UiAction> $destructiveActions
     * @param list<string>   $progressSteps
     */
    public function __construct(
        public ?UiAction $primaryAction,
        public array $secondaryActions,
        public array $destructiveActions,
        public string $currentStep,
        public string $nextStep,
        public string $progressLabel,
        public array $progressSteps,
        public int $progressIndex,
        public bool $canViewConfidential,
        public ?string $concernedPerson,
        public string $consultationNotice,
    ) {
    }
}
