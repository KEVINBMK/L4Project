<?php

declare(strict_types=1);

namespace App\Shared\Dto\Output;

final readonly class HealthResponse
{
    public function __construct(
        public string $status = 'UP',
        public string $application = 'SYSTRA',
        public string $apiVersion = 'v1',
    ) {
    }
}
