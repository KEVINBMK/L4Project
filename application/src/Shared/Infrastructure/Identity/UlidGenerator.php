<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Identity;

/**
 * Générateur ULID Crockford (26 caractères) sans dépendance externe.
 */
final class UlidGenerator
{
    private const ALPHABET = '0123456789ABCDEFGHJKMNPQRSTVWXYZ';

    public static function generate(): string
    {
        $time = (int) floor(microtime(true) * 1000);
        $chars = [];
        for ($i = 0; $i < 10; ++$i) {
            $chars[9 - $i] = self::ALPHABET[$time & 31];
            $time >>= 5;
        }
        for ($i = 0; $i < 16; ++$i) {
            $chars[10 + $i] = self::ALPHABET[random_int(0, 31)];
        }

        return implode('', $chars);
    }
}
