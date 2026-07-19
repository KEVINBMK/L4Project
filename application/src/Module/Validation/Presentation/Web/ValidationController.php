<?php

declare(strict_types=1);

namespace App\Module\Validation\Presentation\Web;

use App\Module\Document\Domain\Workflow\WorkflowStatusCorrespondence;
use App\Module\Document\Infrastructure\Persistence\Doctrine\DocumentRepository;
use App\Module\Organisation\Domain\Entity\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ValidationController extends AbstractController
{
    public function __construct(private readonly WorkflowStatusCorrespondence $correspondence)
    {
    }

    #[Route('/validations', name: 'app_validations_index', methods: ['GET'])]
    public function __invoke(DocumentRepository $documents): Response
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        $level = $user->hasRoleCode('ROLE_DIRECTRICE') ? 3 : ($user->hasRoleCode('ROLE_CHEF_DIVISION') ? 2 : ($user->hasRoleCode('ROLE_CHEF_BUREAU') ? 1 : 0));
        $items = [];
        if ($level > 0) {
            foreach ($this->correspondence->awaitingValidationStatuses() as $status) {
                foreach ($documents->searchVisible($user, null, $status->value, null, 100) as $document) {
                    if ($this->correspondence->hierarchicalLevel($document->getStatutCourant(), $document->getNiveauValidation()) === $level) {
                        $items[$document->getPublicId()] = $document;
                    }
                }
            }
        }

        return $this->render('validation/index.html.twig', [
            'documents' => array_values($items),
            'level' => $level,
        ]);
    }
}
