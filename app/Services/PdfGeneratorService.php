<?php

namespace App\Services;

class PdfGeneratorService
{
    /**
     * Build a genuine multi-page PDF 1.4 binary string from title and body text.
     */
    public function fromText(string $title, string $body): string
    {
        $rawLines = preg_split('/\r\n|\r|\n/', trim($body)) ?: [];
        $wrappedLines = [];

        foreach ($rawLines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '') {
                $wrappedLines[] = '';

                continue;
            }

            $chunks = explode("\n", wordwrap($trimmed, 86, "\n", true));
            foreach ($chunks as $chunk) {
                $wrappedLines[] = $chunk;
            }
        }

        $pages = array_chunk($wrappedLines, 42);
        if ($pages === []) {
            $pages = [['']];
        }

        $objects = [];
        $pageObjectNumbers = [];

        // Object 1: Catalog, Object 2: Pages, Object 3: Font Regular, Object 4: Font Bold
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objects[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';

        $nextObj = 5;
        $totalPages = count($pages);

        foreach ($pages as $pageIndex => $lines) {
            $stream = "BT\n";
            $stream .= "/F2 13 Tf\n50 755 Td\n(".$this->encodePdfText($title).") Tj\n";
            $stream .= "/F1 9 Tf\n0 -16 Td\n(".$this->encodePdfText('URBIX REAL ESTATE  |  Página '.($pageIndex + 1).' de '.$totalPages).") Tj\n";
            $stream .= "/F1 10 Tf\n0 -24 Td\n";

            foreach ($lines as $line) {
                $stream .= '('.$this->encodePdfText($line).") Tj\n0 -15 Td\n";
            }
            $stream .= "ET\n";

            $contentObj = $nextObj++;
            $pageObj = $nextObj++;

            $objects[$contentObj] = '<< /Length '.strlen($stream)." >>\nstream\n{$stream}endstream";
            $objects[$pageObj] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents {$contentObj} 0 R >>";
            $pageObjectNumbers[] = $pageObj;
        }

        $kids = implode(' ', array_map(fn (int $num): string => "{$num} 0 R", $pageObjectNumbers));
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[2] = "<< /Type /Pages /Kids [{$kids}] /Count {$totalPages} >>";

        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $num => $content) {
            $offsets[$num] = strlen($pdf);
            $pdf .= "{$num} 0 obj\n{$content}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $totalObjects = count($objects) + 1;
        $pdf .= "xref\n0 {$totalObjects}\n0000000000 65535 f \n";

        for ($i = 1; $i < $totalObjects; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i] ?? 0);
        }

        $pdf .= "trailer\n<< /Size {$totalObjects} /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }

    private function encodePdfText(string $text): string
    {
        $converted = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $text);
        $safe = $converted !== false ? $converted : $text;

        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $safe);
    }
}
