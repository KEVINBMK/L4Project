<?php

declare(strict_types=1);

namespace App\Module\Tracabilite\Infrastructure\Doctrine;

use App\Module\Tracabilite\Domain\Entity\HistoriqueAction;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\Event\OnFlushEventArgs;
use Doctrine\ORM\Events;
use LogicException;

#[AsDoctrineListener(event: Events::onFlush)]
final class HistoriqueActionImmutableListener
{
    public function onFlush(OnFlushEventArgs $args): void
    {
        $unitOfWork = $args->getObjectManager()->getUnitOfWork();

        foreach ($unitOfWork->getScheduledEntityUpdates() as $entity) {
            if ($entity instanceof HistoriqueAction) {
                throw new LogicException('Une trace d’historique ne peut pas être modifiée.');
            }
        }
        foreach ($unitOfWork->getScheduledEntityDeletions() as $entity) {
            if ($entity instanceof HistoriqueAction) {
                throw new LogicException('Une trace d’historique ne peut pas être supprimée.');
            }
        }
    }
}
