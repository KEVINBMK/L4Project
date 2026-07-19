<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Doctrine\Traits;

use Doctrine\ORM\Mapping as ORM;

trait EntityIdentityTrait
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 36)]
    private string $publicId;

    public function initializePublicId(): void
    {
        if (!isset($this->publicId)) {
            $this->publicId = \App\Shared\Infrastructure\Identity\UlidGenerator::generate();
        }
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPublicId(): string
    {
        return $this->publicId;
    }
}
