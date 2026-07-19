<?php

declare(strict_types=1);

namespace App\Module\Organisation\Presentation\Api\Dto;

use App\Module\Organisation\Domain\Entity\User;

final readonly class UserListItemDto
{
    /**
     * @param list<string> $roles
     */
    public function __construct(
        public string $publicId,
        public int $id,
        public string $email,
        public string $nomComplet,
        public ?string $matricule,
        public ?string $fonction,
        public bool $actif,
        public ?string $bureauNom,
        public array $roles,
    ) {
    }

    public static function fromUser(User $user): self
    {
        return new self(
            publicId: $user->getPublicId(),
            id: (int) $user->getId(),
            email: $user->getEmail(),
            nomComplet: $user->getNomComplet(),
            matricule: $user->getMatricule(),
            fonction: $user->getFonction(),
            actif: $user->isActif(),
            bureauNom: $user->getBureau()?->getNom(),
            roles: array_values(array_filter($user->getRoles(), static fn (string $role): bool => $role !== 'ROLE_USER')),
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'publicId' => $this->publicId,
            'email' => $this->email,
            'nomComplet' => $this->nomComplet,
            'matricule' => $this->matricule,
            'fonction' => $this->fonction,
            'actif' => $this->actif,
            'bureauNom' => $this->bureauNom,
            'roles' => $this->roles,
        ];
    }
}
