<?php

declare(strict_types=1);

namespace App\Module\Validation\Presentation\Web;

use App\Module\Document\Infrastructure\Persistence\Doctrine\DocumentRepository;
use App\Module\Organisation\Domain\Entity\User;
use App\Shared\Domain\Enum\DocumentStatus;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ValidationController extends AbstractController
{
    #[Route('/validations', name: 'app_validations_index', methods: ['GET'])]
    public function __invoke(DocumentRepository $documents): Response
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        $level = $user->hasRoleCode('ROLE_DIRECTRICE') ? 3 : ($user->hasRoleCode('ROLE_CHEF_DIVISION') ? 2 : ($user->hasRoleCode('ROLE_CHEF_BUREAU') ? 1 : 0));
        $items = $level > 0
            ? $documents->searchVisible($user, null, DocumentStatus::EN_ATTENTE_VALIDATION->value, null, 100)
            : [];
        $items = array_values(array_filter($items, static fn ($document): bool => $document->getNiveauValidation() + 1 === $level));

        return $this->render('validation/index.html.twig', ['documents' => $items, 'level' => $level]);
    }
}
