<?php

declare(strict_types=1);

namespace App\Module\Organisation\Presentation\Web;

use App\Module\Organisation\Domain\Entity\User;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\UserRepository;
use App\Module\Organisation\Presentation\Web\Form\ChangePasswordType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

final class ProfileController extends AbstractController
{
    #[Route('/mon-compte/mot-de-passe', name: 'app_profile_password', methods: ['GET', 'POST'])]
    public function changePassword(
        Request $request,
        UserPasswordHasherInterface $hasher,
        UserRepository $users,
        EntityManagerInterface $entityManager,
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_USER');
        /** @var User $user */
        $user = $this->getUser();
        $form = $this->createForm(ChangePasswordType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $current = (string) $form->get('currentPassword')->getData();
            if (!$hasher->isPasswordValid($user, $current)) {
                $this->addFlash('danger', 'Le mot de passe actuel est incorrect.');

                return $this->render('profile/password.html.twig', ['form' => $form]);
            }

            $users->hashPassword($user, (string) $form->get('newPassword')->getData());
            $entityManager->flush();
            $this->addFlash('success', 'Mot de passe mis à jour.');

            return $this->redirectToRoute('app_dashboard');
        }

        return $this->render('profile/password.html.twig', ['form' => $form]);
    }
}
