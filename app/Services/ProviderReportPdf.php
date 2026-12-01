<?php

namespace App\Services;

use Symfony\Component\HttpFoundation\Response;

class ProviderReportPdf
{
    /** @param list<string> $lines */
    public function download(string $filename, array $lines): Response
    {
        return response($this->render($lines), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    /** @param list<string> $lines */
    private function render(array $lines): string
    {
        $lines = array_merge(...array_map(function (string $line): array {
            $bytes = iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $line);
            $bytes = preg_replace('/[\x00-\x08\x0B-\x1F]/', '', $bytes === false ? '' : $bytes);

            return explode("\n", wordwrap($bytes, 88, "\n", true));
        }, $lines));

        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '',
            3 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
        ];
        $pages = [];
        foreach (array_chunk($lines, 48) as $pageLines) {
            $page = count($objects) + 1;
            $content = $page + 1;
            $pages[] = "$page 0 R";
            $objects[$page] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R >> >> /Contents $content 0 R >>";
            $commands = "BT /F1 11 Tf 16 TL 45 790 Td\n";
            foreach ($pageLines as $line) {
                $commands .= '('.strtr($line, ['\\' => '\\\\', '(' => '\\(', ')' => '\\)']).") Tj T*\n";
            }
            $commands .= "ET\n";
            $objects[$content] = '<< /Length '.strlen($commands)." >>\nstream\n".$commands.'endstream';
        }
        $objects[2] = '<< /Type /Pages /Count '.count($pages).' /Kids ['.implode(' ', $pages).'] >>';

        $pdf = "%PDF-1.4\n";
        $offsets = ["0000000000 65535 f \n"];
        foreach ($objects as $id => $object) {
            $offsets[] = sprintf("%010d 00000 n \n", strlen($pdf));
            $pdf .= "$id 0 obj\n$object\nendobj\n";
        }
        $xref = strlen($pdf);
        $count = count($offsets);

        return $pdf."xref\n0 $count\n".implode('', $offsets)."trailer\n<< /Size $count /Root 1 0 R >>\nstartxref\n$xref\n%%EOF\n";
    }
}
