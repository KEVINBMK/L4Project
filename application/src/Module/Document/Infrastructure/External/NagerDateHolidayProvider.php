<?php

declare(strict_types=1);

namespace App\Module\Document\Infrastructure\External;

use App\Module\Document\Application\Service\HolidayProviderInterface;
use DateTimeImmutable;

final class NagerDateHolidayProvider implements HolidayProviderInterface
{
    /** @var array<int, list<string>> */
    private array $cache = [];

    public function __construct(private readonly string $cacheDir)
    {
    }

    public function isHoliday(DateTimeImmutable $date): bool
    {
        $year = (int) $date->format('Y');
        $days = $this->cache[$year] ??= $this->load($year);
        return \in_array($date->format('Y-m-d'), $days, true);
    }

    /** @return list<string> */
    private function load(int $year): array
    {
        $file = rtrim($this->cacheDir, '/').'/systra-holidays-'.$year.'.json';
        if (is_file($file)) {
            $decoded = json_decode((string) file_get_contents($file), true);
            if (is_array($decoded)) {
                return array_values(array_filter($decoded, 'is_string'));
            }
        }

        $context = stream_context_create(['http' => ['timeout' => 3, 'ignore_errors' => true]]);
        $payload = @file_get_contents('https://date.nager.at/api/v3/PublicHolidays/'.$year.'/CD', false, $context);
        if ($payload !== false) {
            $decoded = json_decode($payload, true);
            if (is_array($decoded)) {
                $days = array_values(array_filter(array_map(static fn (array $row): ?string => $row['date'] ?? null, $decoded)));
                @file_put_contents($file, json_encode($days, JSON_PRETTY_PRINT));
                return $days;
            }
        }

        return [];
    }
}
