<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Storage;
use Smalot\PdfParser\Parser;

class DocumentParserService
{
    public function parse(string $filePath, string $mimeType): string
    {
        $fullPath = Storage::disk('public')->path($filePath);

        if (!file_exists($fullPath)) {
            throw new Exception("File not found: {$fullPath}");
        }

        return match ($mimeType) {
            'application/pdf' => $this->parsePdf($fullPath),
            default => throw new Exception("Unsupported file type: {$mimeType}"),
        };
    }

    protected function parsePdf(string $path): string
    {
        $parser = new Parser();
        $pdf = $parser->parseFile($path);
        return $pdf->getText();
    }
}
