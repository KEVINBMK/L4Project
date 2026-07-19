<?php

declare(strict_types=1);

namespace App\Module\Tache\Application\Handler;

/**
 * Alias explicite de réaffectation — délègue à AffecterTacheHandler
 * en conservant la trace de l’ancienne affectation.
 */
final class ReaffecterTacheHandler
{
    public function __construct(private readonly AffecterTacheHandler $affecter)
    {
    }

    public function __invoke(
        \App\Module\Document\Domain\Entity\Document $document,
        \App\Module\Tache\Domain\Entity\Tache $task,
        \App\Module\Organisation\Domain\Entity\User $actor,
    ): \App\Module\Tache\Domain\Entity\Tache {
        return ($this->affecter)($document, $task, $actor);
    }
}
