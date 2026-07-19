<?php

declare(strict_types=1);

namespace App\Module\Document\Application\Service;

use DateTimeImmutable;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\LockMode;

/**
 * Génère des références DANTIC/{YEAR}/{NNNN} avec protection contre les collisions.
 */
final class ReferenceGenerator
{
    public function __construct(private readonly Connection $connection)
    {
    }

    public function generate(?DateTimeImmutable $now = null): string
    {
        $now ??= new DateTimeImmutable();
        $year = (int) $now->format('Y');

        return $this->connection->transactional(function (Connection $connection) use ($year): string {
            $row = $connection->fetchAssociative(
                'SELECT annee, dernier_numero FROM document_reference_counters WHERE annee = ? FOR UPDATE',
                [$year],
            );

            if ($row === false) {
                $connection->insert('document_reference_counters', [
                    'annee' => $year,
                    'dernier_numero' => 1,
                ]);
                $numero = 1;
            } else {
                $numero = ((int) $row['dernier_numero']) + 1;
                $connection->update(
                    'document_reference_counters',
                    ['dernier_numero' => $numero],
                    ['annee' => $year],
                );
            }

            return sprintf('DANTIC/%d/%04d', $year, $numero);
        });
    }
}
