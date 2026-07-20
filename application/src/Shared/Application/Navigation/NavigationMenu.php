<?php

declare(strict_types=1);

namespace App\Shared\Application\Navigation;

final readonly class NavigationMenu
{
    /**
     * @param list<NavigationItem> $primary
     * @param list<NavigationItem> $more
     */
    public function __construct(
        public string $roleKey,
        public array $primary,
        public array $more,
        public string $userDisplayName,
        public string $userFunctionLabel,
        public string $bureauLabel,
    ) {
    }

    public function primaryCount(): int
    {
        return count($this->primary);
    }
}
