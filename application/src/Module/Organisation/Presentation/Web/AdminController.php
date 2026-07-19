<?php

declare(strict_types=1);

namespace App\Module\Organisation\Presentation\Web;

use App\Module\Organisation\Domain\Entity\Bureau;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\BureauRepository;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\RoleRepository;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\UserRepository;
use App\Module\Organisation\Presentation\Web\Form\BureauType;
use App\Module\Organisation\Presentation\Web\Form\UserType;
use App\Module\Security\Infrastructure\Security\OrganisationVoter;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/administration')]
final class AdminController extends AbstractController
{
    #[Route('', name: 'app_admin_index', methods: ['GET'])]
    public function index(): Response
    {
        $this->denyAccessUnlessGranted(OrganisationVoter::MANAGE);

        return $this->render('admin/index.html.twig');
    }

    #[Route('/utilisateurs', name: 'app_admin_users_index', methods: ['GET'])]
    public function usersIndex(UserRepository $users): Response
    {
        $this->denyAccessUnlessGranted(OrganisationVoter::MANAGE);

        return $this->render('admin/users/index.html.twig', [
            'users' => $users->findBy([], ['nom' => 'ASC', 'prenom' => 'ASC']),
        ]);
    }

    #[Route('/utilisateurs/nouveau', name: 'app_admin_user_new', methods: ['GET', 'POST'])]
    public function userNew(Request $request, UserRepository $users, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted(OrganisationVoter::MANAGE);
        $user = new User();
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $users->hashPassword($user, (string) $form->get('plainPassword')->getData());
            $entityManager->persist($user);
            $entityManager->flush();
            $this->addFlash('success', 'Utilisateur créé.');

            return $this->redirectToRoute('app_admin_user_show', ['id' => $user->getId()]);
        }

        return $this->render('admin/form.html.twig', [
            'form' => $form,
            'title' => 'Nouvel utilisateur',
            'cancel_route' => 'app_admin_users_index',
        ]);
    }

    #[Route('/utilisateurs/{id}', name: 'app_admin_user_show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function userShow(User $user): Response
    {
        $this->denyAccessUnlessGranted(OrganisationVoter::MANAGE);

        return $this->render('admin/users/show.html.twig', ['user' => $user]);
    }

    #[Route('/utilisateurs/{id}/modifier', name: 'app_admin_user_edit', methods: ['GET', 'POST'], requirements: ['id' => '\d+'])]
    public function userEdit(User $user, Request $request, UserRepository $users, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted(OrganisationVoter::MANAGE);
        $form = $this->createForm(UserType::class, $user, ['editing' => true]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('plainPassword')->getData();
            if (\is_string($plainPassword) && $plainPassword !== '') {
                $users->hashPassword($user, $plainPassword);
            }
            $entityManager->flush();
            $this->addFlash('success', 'Utilisateur mis à jour.');

            return $this->redirectToRoute('app_admin_user_show', ['id' => $user->getId()]);
        }

        return $this->render('admin/form.html.twig', [
            'form' => $form,
            'title' => 'Modifier l’utilisateur',
            'cancel_route' => 'app_admin_user_show',
            'cancel_params' => ['id' => $user->getId()],
        ]);
    }

    #[Route('/utilisateurs/{id}/desactiver', name: 'app_admin_user_deactivate', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function userDeactivate(User $user, Request $request, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted(OrganisationVoter::MANAGE);
        if (!$this->isCsrfTokenValid('deactivate_user_'.$user->getId(), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }
        $user->setActif(false);
        $entityManager->flush();
        $this->addFlash('success', 'Utilisateur désactivé. Aucune suppression définitive n’a été effectuée.');

        return $this->redirectToRoute('app_admin_user_show', ['id' => $user->getId()]);
    }

    #[Route('/utilisateurs/{id}/activer', name: 'app_admin_user_activate', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function userActivate(User $user, Request $request, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted(OrganisationVoter::MANAGE);
        if (!$this->isCsrfTokenValid('activate_user_'.$user->getId(), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }
        $user->setActif(true);
        $entityManager->flush();
        $this->addFlash('success', 'Utilisateur réactivé.');

        return $this->redirectToRoute('app_admin_user_show', ['id' => $user->getId()]);
    }

    #[Route('/bureaux', name: 'app_admin_bureaux_index', methods: ['GET'])]
    public function bureauxIndex(BureauRepository $bureaux): Response
    {
        $this->denyAccessUnlessGranted(OrganisationVoter::MANAGE);

        return $this->render('admin/bureaux/index.html.twig', [
            'bureaux' => $bureaux->findBy([], ['nom' => 'ASC']),
        ]);
    }

    #[Route('/bureaux/nouveau', name: 'app_admin_bureau_new', methods: ['GET', 'POST'])]
    public function bureauNew(Request $request, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted(OrganisationVoter::MANAGE);
        $bureau = new Bureau();
        $form = $this->createForm(BureauType::class, $bureau);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($bureau);
            $entityManager->flush();
            $this->addFlash('success', 'Bureau créé.');

            return $this->redirectToRoute('app_admin_bureaux_index');
        }

        return $this->render('admin/form.html.twig', [
            'form' => $form,
            'title' => 'Nouveau bureau',
            'cancel_route' => 'app_admin_bureaux_index',
        ]);
    }

    #[Route('/roles', name: 'app_admin_roles_index', methods: ['GET'])]
    public function rolesIndex(RoleRepository $roles): Response
    {
        $this->denyAccessUnlessGranted(OrganisationVoter::VIEW_ROLES);

        return $this->render('admin/roles/index.html.twig', [
            'roles' => $roles->findBy([], ['code' => 'ASC']),
        ]);
    }
}
