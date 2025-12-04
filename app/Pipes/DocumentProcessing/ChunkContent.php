<?php

namespace App\Pipes\DocumentProcessing;

use App\DTOs\DocumentProcessingState;
use App\Services\ChunkingService;
use Closure;
use Illuminate\Support\Facades\Log;

class ChunkContent
{
    public function handle(DocumentProcessingState $state, Closure $next)
    {
        // Initialize chunking service with optimal parameters for RAG
        $chunkingService = new ChunkingService(
            chunkSize: 1000,  // Configurable
            overlap: 100       // Preserves context between chunks
        );

        // Create chunks with metadata
        $baseMetadata = [
            'document_id' => $state->document->id,
            'document_title' => $state->document->title,
            'file_type' => 'pdf',
            'parser' => $state->parsedData['metadata']['parser'] ?? 'unknown',
            'total_pages' => $state->parsedData['metadata']['pages'] ?? null,
        ];

        // Chunk the content (handles both plain text and page-based content)
        $content = $state->parsedData['pages'] ?? $state->parsedData['text'];
        $chunks = $chunkingService->chunk($content, $baseMetadata);

        $state->chunks = $chunks;

        Log::info('ChunkContent: Created chunks', [
            'document_id' => $state->document->id,
            'chunk_count' => count($chunks),
        ]);

        return $next($state);
    }
}
