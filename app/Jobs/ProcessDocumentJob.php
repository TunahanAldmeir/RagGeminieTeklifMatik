<?php

namespace App\Jobs;

use App\DTOs\DocumentProcessingState;
use App\Pipes\DocumentProcessing\ChunkContent;
use App\Pipes\DocumentProcessing\GenerateEmbeddings;
use App\Pipes\DocumentProcessing\NormalizeFilePath;
use App\Pipes\DocumentProcessing\ParseDocument;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Pipeline;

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
        public \App\Models\KnowledgeDocument $document,
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->document->update(['status' => 'processing']);

        try {
            $state = new DocumentProcessingState($this->document);

            Pipeline::send($state)
                ->through([
                    NormalizeFilePath::class,
                    ParseDocument::class,
                    ChunkContent::class,
                    GenerateEmbeddings::class,
                ])
                ->thenReturn();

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
