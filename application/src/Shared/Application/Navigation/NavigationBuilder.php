<?php

declare(strict_types=1);

namespace App\Shared\Application\Navigation;

use App\Module\Organisation\Domain\Entity\User;
use App\Module\Security\Domain\Service\DocumentVisibilityService;

/**
 * Construit la navigation principale (max 5 destinations) + menu « Plus ».
 * Desktop et mobile partagent le même modèle.
 */
final class NavigationBuilder
{
    public function __construct(
        private readonly DocumentVisibilityService $visibility,
    ) {
    }

    public function build(User $user, string $currentRoute): NavigationMenu
    {
        $role = $this->visibility->primaryDashboardRole($user);
        [$primaryDefs, $moreDefs] = $this->definitionsFor($role);

        return new NavigationMenu(
            roleKey: $role,
            primary: $this->mapItems($primaryDefs, $currentRoute, true),
            more: $this->mapItems($moreDefs, $currentRoute, false),
            userDisplayName: $user->getNomComplet(),
            userFunctionLabel: $user->getFonction() ?: $this->fallbackFunction($role),
            bureauLabel: $user->getBureau()?->getNom() ?: 'Direction',
        );
    }

    /**
     * @return array{0: list<array{0: string, 1: string, 2?: array<string, mixed>}>, 1: list<array{0: string, 1: string, 2?: array<string, mixed>}>}
     */
    private function definitionsFor(string $role): array
    {
        return match ($role) {
            'administrateur' => [
                [
                    ['Accueil technique', 'app_admin_index'],
                    ['Utilisateurs', 'app_admin_users_index'],
                    ['Bureaux', 'app_admin_bureaux_index'],
                    ['Paramètres', 'app_admin_roles_index'],
                ],
                [
                    ['Types de documents', 'app_admin_types_index'],
                    ['Mon profil', 'app_profile_password'],
                    ['État du système', 'api_v1_health'],
                ],
            ],
            'secretariat' => [
                [
                    ['Accueil', 'app_dashboard'],
                    ['Documents', 'app_documents_index'],
                    ['Nouvelle réception', 'app_documents_new'],
                    ['Suivi', 'app_history_index'],
                ],
                [
                    ['Rapports', 'app_rapport_index'],
                    ['Notifications', 'app_notifications_index'],
                    ['Archives', 'app_documents_index', ['filtre' => 'archives']],
                    ['Mon profil', 'app_profile_password'],
                ],
            ],
            'chef_bureau' => [
                [
                    ['Accueil', 'app_dashboard'],
                    ['À valider', 'app_validations_index'],
                    ['Dossiers du bureau', 'app_documents_index'],
                    ['Tâches', 'app_tasks_index'],
                ],
                [
                    ['Rapports', 'app_rapport_index'],
                    ['Notifications', 'app_notifications_index'],
                    ['Historique', 'app_history_index'],
                    ['Mon profil', 'app_profile_password'],
                ],
            ],
            'chef_division' => [
                [
                    ['Accueil', 'app_dashboard'],
                    ['À valider', 'app_validations_index'],
                    ['Dossiers', 'app_documents_index'],
                    ['Blocages', 'app_history_index'],
                ],
                [
                    ['Rapports', 'app_rapport_index'],
                    ['Notifications', 'app_notifications_index'],
                    ['Tâches', 'app_tasks_index'],
                    ['Mon profil', 'app_profile_password'],
                ],
            ],
            'directrice' => [
                [
                    ['Accueil', 'app_dashboard'],
                    ['Décisions', 'app_validations_index'],
                    ['Dossiers', 'app_documents_index'],
                    ['Rapports', 'app_rapport_index'],
                ],
                [
                    ['Notifications', 'app_notifications_index'],
                    ['Historique', 'app_history_index'],
                    ['Tâches', 'app_tasks_index'],
                    ['Mon profil', 'app_profile_password'],
                ],
            ],
            default => [ // agent
                [
                    ['Accueil', 'app_dashboard'],
                    ['Mes tâches', 'app_tasks_index'],
                    ['Mes dossiers', 'app_documents_index'],
                    ['Notifications', 'app_notifications_index'],
                ],
                [
                    ['Historique', 'app_history_index'],
                    ['Rapports', 'app_rapport_index'],
                    ['Mon profil', 'app_profile_password'],
                ],
            ],
        };
    }

    /**
     * @param list<array{0: string, 1: string, 2?: array<string, mixed>}> $defs
     *
     * @return list<NavigationItem>
     */
    private function mapItems(array $defs, string $currentRoute, bool $primary): array
    {
        $items = [];
        foreach ($defs as $def) {
            $route = $def[1];
            $params = $def[2] ?? [];
            $items[] = new NavigationItem(
                label: $def[0],
                route: $route,
                routeParams: $params,
                active: $this->isActive($currentRoute, $route),
                primary: $primary,
            );
        }

        return $items;
    }

    private function isActive(string $currentRoute, string $itemRoute): bool
    {
        if ($currentRoute === $itemRoute) {
            return true;
        }

        $prefixes = [
            'app_documents_index' => 'app_documents',
            'app_tasks_index' => 'app_tasks',
            'app_validations_index' => 'app_validations',
            'app_notifications_index' => 'app_notifications',
            'app_rapport_index' => 'app_rapport',
            'app_history_index' => 'app_history',
            'app_admin_index' => 'app_admin',
            'app_admin_users_index' => 'app_admin_users',
            'app_admin_bureaux_index' => 'app_admin_bureaux',
            'app_admin_roles_index' => 'app_admin_roles',
            'app_admin_types_index' => 'app_admin_types',
        ];

        $prefix = $prefixes[$itemRoute] ?? null;

        return $prefix !== null && str_starts_with($currentRoute, $prefix);
    }

    private function fallbackFunction(string $role): string
    {
        return match ($role) {
            'administrateur' => 'Administration',
            'secretariat' => 'Secrétariat',
            'chef_bureau' => 'Chef de bureau',
            'chef_division' => 'Chef de division',
            'directrice' => 'Direction',
            default => 'Agent',
        };
    }
}
