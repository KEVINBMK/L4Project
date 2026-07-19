<?php

declare(strict_types=1);

namespace App\Module\Administration\Presentation\Web;

use App\Module\Administration\Application\Dto\ReportCriteria;
use App\Module\Administration\Application\Service\ReportBuilderService;
use App\Module\Administration\Infrastructure\Export\CsvSanitizer;
use App\Module\Administration\Infrastructure\Export\SimplePdfExporter;
use App\Module\Document\Infrastructure\Persistence\Doctrine\TypeDocumentRepository;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\BureauRepository;
use App\Module\Security\Domain\Service\DocumentVisibilityService;
use App\Module\Security\Domain\Service\RolePolicy;
use App\Shared\Domain\Enum\DocumentStatus;
use App\Shared\Domain\Enum\Priority;
use App\Shared\Domain\Exception\BusinessRuleViolation;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ReportController extends AbstractController
{
    public function __construct(
        private readonly RolePolicy $rolePolicy,
        private readonly DocumentVisibilityService $visibility,
        private readonly ReportBuilderService $reportBuilder,
        private readonly SimplePdfExporter $pdfExporter,
    ) {
    }

    #[Route('/rapports', name: 'app_rapport_index', methods: ['GET'])]
    public function index(
        Request $request,
        BureauRepository $bureaux,
        TypeDocumentRepository $types,
    ): Response {
        $user = $this->requireReportUser();
        $criteria = ReportCriteria::fromRequest($request);
        $report = $this->reportBuilder->build($user, $criteria);

        return $this->render('report/index.html.twig', [
            'report' => $report,
            'criteria' => $criteria,
            'bureaux' => $bureaux->findBy(['actif' => true], ['nom' => 'ASC']),
            'types' => $types->findBy(['actif' => true], ['libelle' => 'ASC']),
            'statuses' => DocumentStatus::cases(),
            'priorities' => Priority::cases(),
        ]);
    }

    #[Route('/rapports/apercu', name: 'app_rapport_preview', methods: ['GET'])]
    public function preview(Request $request): Response
    {
        $user = $this->requireReportUser();
        $criteria = ReportCriteria::fromRequest($request);
        $report = $this->reportBuilder->build($user, $criteria);

        return $this->render('report/preview.html.twig', [
            'report' => $report,
            'criteria' => $criteria,
        ]);
    }

    #[Route('/rapports/export/csv', name: 'app_rapport_export_csv', methods: ['GET'])]
    #[Route('/rapports/export.csv', name: 'app_rapport_export_csv_legacy', methods: ['GET'])]
    public function exportCsv(Request $request): Response
    {
        $user = $this->requireReportUser();
        $criteria = ReportCriteria::fromRequest($request);
        $report = $this->reportBuilder->build($user, $criteria);

        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, CsvSanitizer::row($report['document_headers']), ';', '"', '\\');
        foreach ($report['document_rows'] as $row) {
            fputcsv($handle, CsvSanitizer::row($row), ';', '"', '\\');
        }
        rewind($handle);
        $content = stream_get_contents($handle) ?: '';
        fclose($handle);

        $filename = sprintf('rapport-systra-%s-%s.csv', $report['filename_slug'], (new \DateTimeImmutable())->format('Y-m-d'));

        return new Response("\xEF\xBB\xBF".$content, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    #[Route('/rapports/export/pdf', name: 'app_rapport_export_pdf', methods: ['GET'])]
    #[Route('/rapports/export.pdf', name: 'app_rapport_export_pdf_legacy', methods: ['GET'])]
    public function exportPdf(Request $request): Response
    {
        $user = $this->requireReportUser();
        $criteria = ReportCriteria::fromRequest($request);
        $report = $this->reportBuilder->build($user, $criteria);

        $title = sprintf(
            'SYSTRA — %s | %s | %s → %s | Généré par %s',
            $report['title'],
            $report['scope_label'],
            $criteria->du->format('d/m/Y'),
            $criteria->au->format('d/m/Y'),
            $report['generated_by'],
        );
        $pdf = $this->pdfExporter->export($title, $report['document_headers'], $report['document_rows']);
        $filename = sprintf('rapport-systra-%s-%s.pdf', $report['filename_slug'], (new \DateTimeImmutable())->format('Y-m-d'));

        return new Response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    #[Route('/rapports/documents.csv', name: 'app_reports_documents_csv', methods: ['GET'])]
    public function legacyCsvRedirect(): Response
    {
        return $this->redirectToRoute('app_rapport_index', status: 302);
    }

    private function requireReportUser(): User
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }
        if ($this->visibility->primaryDashboardRole($user) === 'administrateur') {
            return $user;
        }
        try {
            $this->rolePolicy->assertCanAccessBusiness($user);
        } catch (BusinessRuleViolation $exception) {
            throw $this->createAccessDeniedException($exception->getMessage());
        }

        return $user;
    }
}
