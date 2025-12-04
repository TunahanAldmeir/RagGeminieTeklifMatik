<?php

namespace App\Pipes\DocumentProcessing;

use App\DTOs\DocumentProcessingState;
use App\Services\DocumentParserService;
use Closure;
use Illuminate\Support\Facades\Log;

class ParseDocument
{
    public function __construct(
        protected DocumentParserService $parser
    ) {}

    public function handle(DocumentProcessingState $state, Closure $next)
    {
        Log::info('ParseDocument: Starting parse', ['document_id' => $state->document->id]);

        // Parse the document (returns structured data with text, metadata, and optionally pages)
        $result = $this->parser->parse($state->filePath, 'application/pdf'); // TODO: Dynamic mime type

        $state->parsedData = $result;

        Log::info('ParseDocument: Parse complete', ['document_id' => $state->document->id]);

        return $next($state);
    }
}
