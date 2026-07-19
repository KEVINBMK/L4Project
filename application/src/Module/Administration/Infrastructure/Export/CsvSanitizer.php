<?php

declare(strict_types=1);

namespace App\Module\Administration\Infrastructure\Export;

/**
 * Neutralise l’injection de formules CSV dans Excel/LibreOffice.
 */
final class CsvSanitizer
{
    public static function cell(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        $string = trim((string) $value);
        if ($string === '') {
            return '';
        }

        $first = $string[0];
        if (\in_array($first, ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$string;
        }

        return $string;
    }

    /**
     * @param list<mixed> $row
     *
     * @return list<string>
     */
    public static function row(array $row): array
    {
        return array_map(self::cell(...), $row);
    }
}
