<?php

namespace App\Jobs;

use App\Models\KnowledgeDocument;
use App\Services\DocumentParserService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessDocumentJob implements ShouldQueue
{
    use Queueable;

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
            $filePath = storage_path('app/public/' . $this->document->file_path);
            $text = $parser->parse($filePath, 'application/pdf'); // TODO: Dynamic mime type

            // Simple chunking strategy: 1000 characters with 100 character overlap
            $chunkSize = 1000;
            $overlap = 100;
            $length = strlen($text);
            $chunks = [];

            for ($i = 0; $i < $length; $i += ($chunkSize - $overlap)) {
                $chunks[] = substr($text, $i, $chunkSize);
            }

            foreach ($chunks as $index => $chunkContent) {
                // Skip empty chunks
                if (empty(trim($chunkContent))) {
                    continue;
                }

                $vector = $embeddingService->embed($chunkContent);

                $this->document->chunks()->create([
                    'content' => $chunkContent,
                    'embedding' => $vector,
                    'chunk_index' => $index,
                ]);
                
                // Rate limiting protection (optional but good practice)
                usleep(200000); // 0.2s delay
            }

            $this->document->update(['status' => 'completed']);
        } catch (\Exception $e) {
            $this->document->update(['status' => 'failed']);
            throw $e;
        }
    }
}
