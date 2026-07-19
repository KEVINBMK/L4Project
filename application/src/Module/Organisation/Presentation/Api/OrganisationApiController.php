<?php

declare(strict_types=1);

namespace App\Module\Organisation\Presentation\Api;

use App\Module\Organisation\Domain\Entity\User;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\BureauRepository;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\UserRepository;
use App\Module\Organisation\Presentation\Api\Dto\BureauDto;
use App\Module\Organisation\Presentation\Api\Dto\CurrentUserDto;
use App\Module\Organisation\Presentation\Api\Dto\UserListItemDto;
use App\Module\Security\Infrastructure\Security\OrganisationVoter;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1')]
final class OrganisationApiController extends AbstractController
{
    #[Route('/me', name: 'api_v1_me', methods: ['GET'])]
    public function me(): JsonResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return new JsonResponse([
                'error' => [
                    'code' => 'AUTHENTICATION_REQUIRED',
                    'message' => 'Une authentification est requise pour accéder à cette ressource.',
                ],
            ], 401);
        }

        return new JsonResponse([
            'data' => CurrentUserDto::fromUser($user)->toArray(),
            'meta' => ['apiVersion' => 'v1'],
        ]);
    }

    #[Route('/bureaux', name: 'api_v1_bureaux_index', methods: ['GET'])]
    public function bureaux(BureauRepository $bureaux): JsonResponse
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        $items = array_map(
            static fn ($bureau): array => BureauDto::fromBureau($bureau)->toArray(),
            $bureaux->findBy(['actif' => true], ['nom' => 'ASC']),
        );

        return new JsonResponse([
            'data' => $items,
            'meta' => ['count' => count($items), 'apiVersion' => 'v1'],
        ]);
    }

    #[Route('/utilisateurs', name: 'api_v1_utilisateurs_index', methods: ['GET'])]
    public function utilisateurs(UserRepository $users): JsonResponse
    {
        $this->denyAccessUnlessGranted(OrganisationVoter::MANAGE);
        $items = array_map(
            static fn (User $user): array => UserListItemDto::fromUser($user)->toArray(),
            $users->findBy([], ['nom' => 'ASC', 'prenom' => 'ASC']),
        );

        return new JsonResponse([
            'data' => $items,
            'meta' => ['count' => count($items), 'apiVersion' => 'v1'],
        ]);
    }
}
