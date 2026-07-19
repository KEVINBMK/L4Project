<?php

declare(strict_types=1);

namespace App\Module\Administration\Presentation\Web;

use App\Module\Administration\Infrastructure\Export\SimplePdfExporter;
use App\Module\Document\Infrastructure\Persistence\Doctrine\DocumentRepository;
use App\Module\Document\Infrastructure\Persistence\Doctrine\TypeDocumentRepository;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\BureauRepository;
use App\Module\Security\Domain\Service\RolePolicy;
use App\Shared\Domain\Enum\DocumentStatus;
use App\Shared\Domain\Exception\BusinessRuleViolation;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ReportController extends AbstractController
{
    public function __construct(
        private readonly RolePolicy $rolePolicy,
        private readonly SimplePdfExporter $pdfExporter,
    ) {
    }

    #[Route('/rapports', name: 'app_rapport_index', methods: ['GET'])]
    public function index(
        Request $request,
        DocumentRepository $documents,
        BureauRepository $bureaux,
        TypeDocumentRepository $types,
    ): Response {
        $this->assertBusinessAccess();
        $viewer = $this->requireBusinessUser();
        $filters = $this->extractFilters($request);
        $results = $documents->searchReport(
            $filters['statut'],
            $filters['bureau'],
            $filters['type'],
            $filters['du'],
            $filters['au'],
            100,
            null,
            $viewer,
        );
        $counts = $documents->reportCounts(
            $filters['statut'],
            $filters['bureau'],
            $filters['type'],
            $filters['du'],
            $filters['au'],
            $viewer,
        );

        return $this->render('report/index.html.twig', [
            'filters' => $filters,
            'documents' => $results,
            'counts' => $counts,
            'bureaux' => $bureaux->findBy(['actif' => true], ['nom' => 'ASC']),
            'types' => $types->findBy(['actif' => true], ['libelle' => 'ASC']),
            'statuses' => DocumentStatus::cases(),
            'total' => array_sum($counts),
        ]);
    }

    #[Route('/rapports/export.csv', name: 'app_rapport_export_csv', methods: ['GET'])]
    public function exportCsv(Request $request, DocumentRepository $documents): Response
    {
        $this->assertBusinessAccess();
        $filters = $this->extractFilters($request);
        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, ['Référence', 'Désignation', 'Type', 'Provenance', 'Bureau', 'Statut', 'Date réception'], ';');
        foreach ($documents->searchReport(
            $filters['statut'],
            $filters['bureau'],
            $filters['type'],
            $filters['du'],
            $filters['au'],
            1000,
            null,
            $this->requireBusinessUser(),
        ) as $document) {
            fputcsv($handle, [
                $document->getReference(),
                $document->getDesignation(),
                $document->getTypeDocument()?->getLibelle() ?? '—',
                $document->getProvenance(),
                $document->getBureauCourant()?->getNom(),
                $document->getStatutCourant()->label(),
                $document->getDateReception()->format('d/m/Y'),
            ], ';');
        }
        rewind($handle);
        $content = stream_get_contents($handle) ?: '';
        fclose($handle);

        return new Response("\xEF\xBB\xBF".$content, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="systra-rapports.csv"',
        ]);
    }

    #[Route('/rapports/export.pdf', name: 'app_rapport_export_pdf', methods: ['GET'])]
    public function exportPdf(Request $request, DocumentRepository $documents): Response
    {
        $this->assertBusinessAccess();
        $filters = $this->extractFilters($request);
        $rows = [];
        foreach ($documents->searchReport(
            $filters['statut'],
            $filters['bureau'],
            $filters['type'],
            $filters['du'],
            $filters['au'],
            500,
            null,
            $this->requireBusinessUser(),
        ) as $document) {
            $rows[] = [
                $document->getReference(),
                $document->getDesignation(),
                $document->getBureauCourant()?->getNom() ?? '—',
                $document->getStatutCourant()->label(),
                $document->getDateReception()->format('d/m/Y'),
            ];
        }

        $pdf = $this->pdfExporter->export(
            'SYSTRA — Rapport documents',
            ['Référence', 'Désignation', 'Bureau', 'Statut', 'Date'],
            $rows,
        );

        return new Response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="systra-rapports.pdf"',
        ]);
    }

    /** Ancienne URL d’export direct : redirige vers la page de consultation. */
    #[Route('/rapports/documents.csv', name: 'app_reports_documents_csv', methods: ['GET'])]
    public function legacyCsvRedirect(): Response
    {
        return $this->redirectToRoute('app_rapport_index', status: 302);
    }

    private function assertBusinessAccess(): void
    {
        $this->requireBusinessUser();
    }

    private function requireBusinessUser(): User
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }
        try {
            $this->rolePolicy->assertCanAccessBusiness($user);
        } catch (BusinessRuleViolation $exception) {
            throw $this->createAccessDeniedException($exception->getMessage());
        }

        return $user;
    }

    /** @return array{statut: ?string, bureau: ?string, type: ?string, du: ?\DateTimeImmutable, au: ?\DateTimeImmutable} */
    private function extractFilters(Request $request): array
    {
        $du = $request->query->getString('du');
        $au = $request->query->getString('au');

        return [
            'statut' => $request->query->getString('statut') ?: null,
            'bureau' => $request->query->getString('bureau') ?: null,
            'type' => $request->query->getString('type') ?: null,
            'du' => $du !== '' ? new \DateTimeImmutable($du) : null,
            'au' => $au !== '' ? new \DateTimeImmutable($au) : null,
        ];
    }
}
