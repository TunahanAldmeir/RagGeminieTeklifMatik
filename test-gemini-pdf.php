<?php

use Gemini\Laravel\Facades\Gemini;
use Gemini\Data\Blob;
use Gemini\Enums\MimeType;

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    // Create a dummy PDF if not exists
    $pdfPath = storage_path('app/public/test.pdf');
    if (!file_exists($pdfPath)) {
        echo "Please place a test.pdf in storage/app/public/ for testing.\n";
        exit(1);
    }

    echo "Uploading file...\n";
    // Try using File API first (best for large files)
    // Note: The specific syntax depends on the library version. 
    // Assuming gemini-php/client structure.
    
    // Method 1: Inline Data (good for small files, < 20MB)
    $content = file_get_contents($pdfPath);
    $base64 = base64_encode($content);
    
    $result = Gemini::generativeModel('gemini-2.0-flash')->generateContent([
        new Blob(
            mimeType: MimeType::APPLICATION_PDF,
            data: $base64
        ),
        "Extract all text from this document verbatim. Do not summarize. Just return the text."
    ]);

    echo "Parsed Text:\n";
    echo substr($result->text(), 0, 500) . "...\n";

} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
