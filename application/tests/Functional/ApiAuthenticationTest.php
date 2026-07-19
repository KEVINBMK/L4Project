<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ApiAuthenticationTest extends WebTestCase
{
    public function testProtectedApiReturnsJsonUnauthorizedResponse(): void
    {
        $client = self::createClient();
        $client->request('GET', '/api/v1/documents');

        self::assertResponseStatusCodeSame(401);
        self::assertResponseHeaderSame('content-type', 'application/json');
        self::assertSame(
            [
                'error' => [
                    'code' => 'AUTHENTICATION_REQUIRED',
                    'message' => 'Une authentification est requise pour accéder à cette ressource.',
                ],
            ],
            json_decode((string) $client->getResponse()->getContent(), true, 512, JSON_THROW_ON_ERROR),
        );
    }
}
