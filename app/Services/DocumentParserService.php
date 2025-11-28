<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Smalot\PdfParser\Parser;

class DocumentParserService
{
    private ?LlamaParseService $llamaParse = null;

    public function __construct()
    {
        try {
            $this->llamaParse = new LlamaParseService();
        } catch (Exception $e) {
            Log::warning('LlamaParse not configured, will use fallback parser', [
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Parse a document file using the best available parser
     *
     * @param string $filePath Relative path from public disk
     * @param string $mimeType MIME type of the file
     * @return array Array with 'text', 'metadata', and optionally 'pages'
     */
    public function parse(string $filePath, string $mimeType): array
    {
        // Check if path is already absolute
        $fullPath = str_starts_with($filePath, '/') 
            ? $filePath 
            : Storage::disk('public')->path($filePath);

        if (!file_exists($fullPath)) {
            throw new Exception("File not found: {$fullPath}");
        }

        Log::info('DocumentParser: Starting parsing', [
            'file' => $filePath,
            'full_path' => $fullPath,
            'mime' => $mimeType,
            'size' => filesize($fullPath)
        ]);

        return match ($mimeType) {
            'application/pdf' => $this->parsePdf($filePath, $fullPath),
            default => throw new Exception("Unsupported file type: {$mimeType}"),
        };
    }

    /**
     * Parse PDF using LlamaParse (premium) or fallback
     */
    /**
     * Parse PDF using LlamaParse (premium) or fallback
     */
    private function parsePdf(string $filePath, string $fullPath): array
    {
        // Try LlamaParse first (if configured)
        if ($this->llamaParse !== null) {
            Log::info('DocumentParser: Using LlamaParse');
            return $this->llamaParse->parsePdf($filePath, $fullPath);
        }

        // Fallback to smalot/pdfparser
        Log::info('DocumentParser: Using smalot/pdfparser (fallback)');
        return $this->parsePdfWithSmalot($fullPath);
    }

    /**
     * Fallback PDF parser using smalot/pdfparser
     */
    private function parsePdfWithSmalot(string $fullPath): array
    {
        $parser = new Parser();
        $pdf = $parser->parseFile($fullPath);
        $text = $pdf->getText();

        return [
            'text' => $text,
            'metadata' => [
                'parser' => 'smalot/pdfparser',
                'pages' => count($pdf->getPages()),
            ],
        ];
    }
}
