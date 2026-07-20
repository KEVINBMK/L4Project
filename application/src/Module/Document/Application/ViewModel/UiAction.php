<?php

declare(strict_types=1);

namespace App\Module\Document\Application\ViewModel;

final readonly class UiAction
{
    public function __construct(
        public string $label,
        public string $url,
        public string $variant = 'secondary',
        public bool $destructive = false,
    ) {
    }
}
