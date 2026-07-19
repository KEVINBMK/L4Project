<?php

declare(strict_types=1);

namespace App\Tests\Support;

use Symfony\Bundle\FrameworkBundle\KernelBrowser;

trait AuthenticatesUsers
{
    protected function loginAs(KernelBrowser $client, string $email, string $password = 'Systra123!'): void
    {
        $crawler = $client->request('GET', '/connexion');
        $form = $crawler->selectButton('Se connecter')->form([
            '_username' => $email,
            '_password' => $password,
        ]);
        $client->submit($form);
        $client->followRedirects(false);
    }
}
