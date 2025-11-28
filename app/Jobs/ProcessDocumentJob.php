<?php

namespace App\Jobs;

use App\Models\KnowledgeDocument;
use App\Services\ChunkingService;
use App\Services\DocumentParserService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class ProcessDocumentJob implements ShouldQueue
{
    use Queueable;

    /**
     * The number of seconds the job can run before timing out.
     */
    public int $timeout = 300; // 5 minutes for LlamaParse API

    /**
     * Create a new job instance.
     */
    public function __construct(
        public KnowledgeDocument $document,
    ) {}

    /**
     * Execute the job.
     */
    public function handle(DocumentParserService $parser, \App\Services\EmbeddingService $embeddingService): void
    {
        $this->document->update(['status' => 'processing']);

        try {
            // CRITICAL: Normalize file_path because accessors are bypassed in queued jobs
            $filePath = $this->document->file_path;
            
            // Strip absolute path prefix if present (Filament sometimes stores absolute paths)
            $storagePath = storage_path('app/public/');
            if (str_starts_with($filePath, $storagePath)) {
                $filePath = str_replace($storagePath, '', $filePath);
            }
            
            // Also handle Docker path format
            $dockerPath = '/var/www/html/storage/app/public/';
            if (str_starts_with($filePath, $dockerPath)) {
                $filePath = str_replace($dockerPath, '', $filePath);
            }
            
            Log::info('ProcessDocumentJob: Starting', [
                'document_id' => $this->document->id,
                'file_path_raw' => $this->document->file_path,
                'file_path_normalized' => $filePath,
            ]);

            // Parse the document (returns structured data with text, metadata, and optionally pages)
            $result = $parser->parse($filePath, 'application/pdf'); // TODO: Dynamic mime type

            // Initialize chunking service with optimal parameters for RAG
            $chunkingService = new ChunkingService(
                chunkSize: 1000,  // Configurable
                overlap: 100       // Preserves context between chunks
            );

            // Create chunks with metadata
            $baseMetadata = [
                'document_id' => $this->document->id,
                'document_title' => $this->document->title,
                'file_type' => 'pdf',
                'parser' => $result['metadata']['parser'] ?? 'unknown',
                'total_pages' => $result['metadata']['pages'] ?? null,
            ];

            // Chunk the content (handles both plain text and page-based content)
            $content = $result['pages'] ?? $result['text'];
            $chunks = $chunkingService->chunk($content, $baseMetadata);

            Log::info('ProcessDocumentJob: Created chunks', [
                'document_id' => $this->document->id,
                'chunk_count' => count($chunks),
            ]);

            // Generate embeddings and save chunks
            foreach ($chunks as $chunkData) {
                // Skip empty chunks
                if (empty(trim($chunkData['content']))) {
                    continue;
                }

                // Generate embedding
                $vector = $embeddingService->embed($chunkData['content']);

                // Save chunk with metadata
                $this->document->chunks()->create([
                    'content' => $chunkData['content'],
                    'embedding' => $vector,
                    'chunk_index' => $chunkData['metadata']['chunk_index'] ?? 0,
                    'metadata' => json_encode($chunkData['metadata']),
                ]);

                // Rate limiting protection
                usleep(200000); // 0.2s delay
            }

            $this->document->update(['status' => 'completed']);
            
            Log::info('ProcessDocumentJob: Completed successfully', [
                'document_id' => $this->document->id,
            ]);

        } catch (\Exception $e) {
            $this->document->update(['status' => 'failed']);
            
            Log::error('ProcessDocumentJob: Failed', [
                'document_id' => $this->document->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            throw $e;
        }
    }
}
