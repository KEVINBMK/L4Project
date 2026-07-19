<?php

declare(strict_types=1);

namespace App\Module\Notification\Presentation\Web;

use App\Module\Notification\Infrastructure\Persistence\Doctrine\NotificationRepository;
use App\Module\Organisation\Domain\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/notifications')]
final class NotificationController extends AbstractController
{
    #[Route('', name: 'app_notifications_index', methods: ['GET'])]
    public function index(NotificationRepository $repository): Response
    {
        $user = $this->getUser();
        if (!$user instanceof User || $user->getId() === null) {
            throw $this->createAccessDeniedException();
        }
        return $this->render('notification/index.html.twig', ['notifications' => $repository->findForUser($user->getId())]);
    }

    #[Route('/{publicId}/lire', name: 'app_notifications_read', methods: ['POST'])]
    public function read(string $publicId, Request $request, NotificationRepository $repository, EntityManagerInterface $entityManager): RedirectResponse
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }
        $notification = $repository->findOneBy(['publicId' => $publicId, 'destinataire' => $user]) ?? throw $this->createNotFoundException();
        if ($this->isCsrfTokenValid('read_notification_'.$publicId, $request->request->getString('_token'))) {
            $notification->marquerCommeLue();
            $entityManager->flush();
        }
        return $this->redirectToRoute('app_notifications_index');
    }
}
