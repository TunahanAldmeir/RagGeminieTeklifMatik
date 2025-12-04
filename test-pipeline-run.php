<?php

use App\Jobs\ProcessDocumentJob;
use App\Models\KnowledgeDocument;
use App\Services\DocumentParserService;
use App\Services\EmbeddingService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Starting Pipeline Verification...\n";

// Mock Services
$mockParser = new class extends DocumentParserService {
    public function parse(string $filePath, string $mimeType = 'application/pdf'): array {
        echo "  [Mock] Parsing document...\n";
        return [
            'text' => 'This is a test document content.',
            'metadata' => ['parser' => 'mock', 'pages' => 1],
            'pages' => [['content' => 'This is a test document content.', 'page' => 1]]
        ];
    }
};

$mockEmbedding = new class extends EmbeddingService {
    public function embed(string $text): \Pgvector\Laravel\Vector {
        echo "  [Mock] Generating embedding...\n";
        return new \Pgvector\Laravel\Vector([0.1, 0.2, 0.3]); // Dummy vector
    }
};

// Bind mocks
$app->instance(DocumentParserService::class, $mockParser);
$app->instance(EmbeddingService::class, $mockEmbedding);

// Run in transaction to rollback changes
DB::beginTransaction();

try {
    echo "Creating test document...\n";
    $document = KnowledgeDocument::create([
        'title' => 'Pipeline Test Doc',
        'file_path' => 'test/path/doc.pdf',
        'status' => 'pending',
        'user_id' => 1, // Assuming user 1 exists, or we might need to create one or make nullable
    ]);

    echo "Dispatching Job...\n";
    $job = new ProcessDocumentJob($document);
    $job->handle();

    echo "Verifying results...\n";
    $document->refresh();

    if ($document->status === 'completed') {
        echo "  [PASS] Document status is 'completed'.\n";
    } else {
        echo "  [FAIL] Document status is '{$document->status}'.\n";
    }

    $chunkCount = $document->chunks()->count();
    if ($chunkCount > 0) {
        echo "  [PASS] Created {$chunkCount} chunks.\n";
    } else {
        echo "  [FAIL] No chunks created.\n";
    }

} catch (\Exception $e) {
    echo "  [ERROR] " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
} finally {
    echo "Rolling back database changes...\n";
    DB::rollBack();
}
