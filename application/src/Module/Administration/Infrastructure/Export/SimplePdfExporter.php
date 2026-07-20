<?php

declare(strict_types=1);

namespace App\Module\Administration\Infrastructure\Export;

/**
 * Export PDF minimal sans dépendance externe (texte tabulaire).
 */
final class SimplePdfExporter
{
    /**
     * @param list<string>            $headers
     * @param list<list<string|null>> $rows
     */
    public function export(string $title, array $headers, array $rows): string
    {
        $lines = [$title, '', implode(' | ', $headers), str_repeat('-', 80)];
        foreach ($rows as $row) {
            $lines[] = implode(' | ', array_map(
                static fn (?string $value): string => self::sanitize((string) ($value ?? 'Non renseigné')),
                $row,
            ));
        }
        if ($rows === []) {
            $lines[] = 'Aucun résultat pour les filtres sélectionnés.';
        }

        $content = '';
        $y = 800;
        foreach ($lines as $line) {
            if ($y < 50) {
                break;
            }
            $escaped = self::escapePdfText(mb_substr($line, 0, 110));
            $content .= sprintf("BT /F1 9 Tf 40 %d Td (%s) Tj ET\n", $y, $escaped);
            $y -= 14;
        }

        $objects = [];
        $objects[] = "1 0 obj<< /Type /Catalog /Pages 2 0 R >>endobj\n";
        $objects[] = "2 0 obj<< /Type /Pages /Kids [3 0 R] /Count 1 >>endobj\n";
        $objects[] = "3 0 obj<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources<< /Font<< /F1 5 0 R >> >> >>endobj\n";
        $objects[] = sprintf("4 0 obj<< /Length %d >>stream\n%s\nendstream\nendobj\n", strlen($content), $content);
        $objects[] = "5 0 obj<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>endobj\n";

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $object) {
            $offsets[] = strlen($pdf);
            $pdf .= $object;
        }
        $xref = strlen($pdf);
        $pdf .= sprintf("xref\n0 %d\n", count($offsets));
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i < count($offsets); ++$i) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= sprintf("trailer<< /Size %d /Root 1 0 R >>\nstartxref\n%d\n%%%%EOF", count($offsets), $xref);

        return $pdf;
    }

    private static function sanitize(string $value): string
    {
        $value = preg_replace('/\s+/u', ' ', $value) ?? $value;

        return trim($value);
    }

    private static function escapePdfText(string $value): string
    {
        $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
        if ($ascii === false) {
            $ascii = $value;
        }

        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $ascii);
    }
}
