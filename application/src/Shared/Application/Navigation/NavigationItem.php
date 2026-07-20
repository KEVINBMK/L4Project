<?php

declare(strict_types=1);

namespace App\Shared\Application\Navigation;

final readonly class NavigationItem
{
    public function __construct(
        public string $label,
        public string $route,
        /** @var array<string, mixed> */
        public array $routeParams = [],
        public bool $active = false,
        public bool $primary = true,
    ) {
    }
}
