<?php

declare(strict_types=1);

namespace App\Module\Organisation\Presentation\Web;

use App\Module\Document\Domain\Entity\TypeDocument;
use App\Module\Document\Infrastructure\Persistence\Doctrine\TypeDocumentRepository;
use App\Module\Document\Presentation\Web\Form\TypeDocumentType;
use App\Module\Security\Infrastructure\Security\OrganisationVoter;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/administration/types-documents')]
final class AdminTypeDocumentController extends AbstractController
{
    #[Route('', name: 'app_admin_types_index', methods: ['GET'])]
    public function index(TypeDocumentRepository $types): Response
    {
        $this->denyAccessUnlessGranted(OrganisationVoter::MANAGE);

        return $this->render('admin/types/index.html.twig', [
            'types' => $types->findBy([], ['ordreAffichage' => 'ASC', 'libelle' => 'ASC']),
        ]);
    }

    #[Route('/nouveau', name: 'app_admin_types_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted(OrganisationVoter::MANAGE);
        $type = new TypeDocument();
        $form = $this->createForm(TypeDocumentType::class, $type);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($type);
            $em->flush();
            $this->addFlash('success', 'Type de document créé.');

            return $this->redirectToRoute('app_admin_types_index');
        }

        return $this->render('admin/form.html.twig', [
            'form' => $form,
            'title' => 'Nouveau type de document',
            'cancel_route' => 'app_admin_types_index',
        ]);
    }

    #[Route('/{id}/desactiver', name: 'app_admin_types_deactivate', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function deactivate(TypeDocument $type, Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted(OrganisationVoter::MANAGE);
        if (!$this->isCsrfTokenValid('deactivate_type_'.$type->getId(), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        $type->setActif(false);
        $em->flush();
        $this->addFlash('success', 'Type désactivé (aucune suppression définitive).');

        return $this->redirectToRoute('app_admin_types_index');
    }
}
