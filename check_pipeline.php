<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$doc = \App\Models\KnowledgeDocument::latest()->first();

if (!$doc) {
    echo "No documents found.\n";
    exit;
}

echo "Latest Document ID: " . $doc->id . "\n";
echo "Title: " . $doc->title . "\n";
echo "Status: " . $doc->status . "\n";
echo "Chunks Count: " . $doc->chunks()->count() . "\n";

if ($doc->status === 'completed' && $doc->chunks()->count() > 0) {
    echo "VERIFICATION PASSED: Pipeline seems to be working.\n";
} else {
    echo "VERIFICATION PENDING: Document is not completed or has no chunks.\n";
}
