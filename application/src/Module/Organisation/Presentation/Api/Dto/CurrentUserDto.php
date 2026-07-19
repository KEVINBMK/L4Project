<?php

declare(strict_types=1);

namespace App\Module\Organisation\Presentation\Api\Dto;

use App\Module\Organisation\Domain\Entity\User;

final readonly class CurrentUserDto
{
    /**
     * @param list<string> $roles
     */
    public function __construct(
        public string $publicId,
        public string $email,
        public string $prenom,
        public ?string $postnom,
        public string $nom,
        public string $nomComplet,
        public ?string $matricule,
        public ?string $fonction,
        public bool $actif,
        public ?string $bureauCode,
        public ?string $bureauNom,
        public array $roles,
        public ?string $derniereConnexion,
        public string $createdAt,
    ) {
    }

    public static function fromUser(User $user): self
    {
        $bureau = $user->getBureau();

        return new self(
            publicId: $user->getPublicId(),
            email: $user->getEmail(),
            prenom: $user->getPrenom(),
            postnom: $user->getPostnom(),
            nom: $user->getNom(),
            nomComplet: $user->getNomComplet(),
            matricule: $user->getMatricule(),
            fonction: $user->getFonction(),
            actif: $user->isActif(),
            bureauCode: $bureau?->getCode(),
            bureauNom: $bureau?->getNom(),
            roles: array_values(array_filter($user->getRoles(), static fn (string $role): bool => $role !== 'ROLE_USER')),
            derniereConnexion: $user->getDerniereConnexion()?->format(\DateTimeInterface::ATOM),
            createdAt: $user->getCreatedAt()->format(\DateTimeInterface::ATOM),
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'publicId' => $this->publicId,
            'email' => $this->email,
            'prenom' => $this->prenom,
            'postnom' => $this->postnom,
            'nom' => $this->nom,
            'nomComplet' => $this->nomComplet,
            'matricule' => $this->matricule,
            'fonction' => $this->fonction,
            'actif' => $this->actif,
            'bureau' => $this->bureauCode === null ? null : [
                'code' => $this->bureauCode,
                'nom' => $this->bureauNom,
            ],
            'roles' => $this->roles,
            'derniereConnexion' => $this->derniereConnexion,
            'createdAt' => $this->createdAt,
        ];
    }
}
