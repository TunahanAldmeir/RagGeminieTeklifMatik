<?php

namespace App\Pipes\DocumentProcessing;

use App\DTOs\DocumentProcessingState;
use App\Services\EmbeddingService;
use Closure;
use Illuminate\Support\Facades\Log;

class GenerateEmbeddings
{
    public function __construct(
        protected EmbeddingService $embeddingService
    ) {}

    public function handle(DocumentProcessingState $state, Closure $next)
    {
        Log::info('GenerateEmbeddings: Starting embedding generation', [
            'document_id' => $state->document->id,
            'chunk_count' => count($state->chunks),
        ]);

        foreach ($state->chunks as $chunkData) {
            // Skip empty chunks
            if (empty(trim($chunkData['content']))) {
                continue;
            }

            // Generate embedding
            $vector = $this->embeddingService->embed($chunkData['content']);

            // Save chunk with metadata
            $state->document->chunks()->create([
                'content' => $chunkData['content'],
                'embedding' => $vector,
                'chunk_index' => $chunkData['metadata']['chunk_index'] ?? 0,
                'metadata' => json_encode($chunkData['metadata']),
            ]);

            // Rate limiting protection
            usleep(200000); // 0.2s delay
        }

        Log::info('GenerateEmbeddings: Completed', ['document_id' => $state->document->id]);

        return $next($state);
    }
}
