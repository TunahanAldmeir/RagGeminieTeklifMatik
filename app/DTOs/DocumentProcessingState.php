<?php

namespace App\DTOs;

use App\Models\KnowledgeDocument;

class DocumentProcessingState
{
    public function __construct(
        public KnowledgeDocument $document,
        public ?string $filePath = null,
        public array $parsedData = [],
        public array $chunks = [],
    ) {
        $this->filePath = $document->file_path;
    }
}
