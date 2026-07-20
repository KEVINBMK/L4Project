<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Twig;

use App\Module\Organisation\Domain\Entity\User;
use App\Shared\Application\Navigation\NavigationBuilder;
use App\Shared\Application\Navigation\NavigationMenu;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\RequestStack;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

final class UiTwigExtension extends AbstractExtension
{
    public function __construct(
        private readonly Security $security,
        private readonly RequestStack $requestStack,
        private readonly NavigationBuilder $navigationBuilder,
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('systra_navigation', $this->navigation(...)),
        ];
    }

    public function navigation(): ?NavigationMenu
    {
        $user = $this->security->getUser();
        if (!$user instanceof User) {
            return null;
        }

        $route = $this->requestStack->getCurrentRequest()?->attributes->get('_route') ?? '';

        return $this->navigationBuilder->build($user, (string) $route);
    }
}
