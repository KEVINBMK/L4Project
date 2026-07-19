<?php

declare(strict_types=1);

namespace App\Module\Tracabilite\Application\Service;

use App\Module\Document\Domain\Entity\Document;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Tache\Domain\Entity\Tache;
use App\Module\Tracabilite\Domain\Entity\HistoriqueAction;
use App\Shared\Domain\Enum\EventType;
use Symfony\Component\HttpFoundation\RequestStack;

final class HistoryFactory
{
    public function __construct(private readonly RequestStack $requestStack)
    {
    }

    public function create(
        Document $document,
        User $actor,
        EventType $eventType,
        string $action,
        ?string $oldStatus,
        string $newStatus,
        ?Tache $task = null,
        ?string $motif = null,
        ?string $observation = null,
    ): HistoriqueAction {
        $request = $this->requestStack->getCurrentRequest();

        return (new HistoriqueAction())
            ->setDocument($document)
            ->setTache($task)
            ->setActeur($actor)
            ->setTypeEvenement($eventType)
            ->setAction($action)
            ->setAncienStatut($oldStatus)
            ->setNouveauStatut($newStatus)
            ->setMotif($motif)
            ->setObservation($observation)
            ->setAdresseIp($request?->getClientIp())
            ->setUserAgent($request?->headers->get('User-Agent'));
    }
}
