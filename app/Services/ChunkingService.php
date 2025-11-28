<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Log;

class ChunkingService
{
    private int $chunkSize;
    private int $overlap;

    public function __construct(int $chunkSize = 1000, int $overlap = 100)
    {
        $this->chunkSize = $chunkSize;
        $this->overlap = $overlap;
    }

    /**
     * Chunk text using recursive strategy:
     * 1. Try paragraph-based splitting
     * 2. Fall back to sentence-based if paragraphs too large
     * 3. Fall back to character-based if sentences too large
     *
     * @param string|array $content Text content or array of pages
     * @param array $metadata Base metadata to attach to chunks
     * @return array Array of chunks with content and metadata
     */
    public function chunk($content, array $metadata = []): array
    {
        // Handle page-based content
        if (is_array($content)) {
            return $this->chunkPages($content, $metadata);
        }

        // Handle plain text
        return $this->chunkText($content, $metadata);
    }

    /**
     * Chunk content organized by pages
     */
    private function chunkPages(array $pages, array $baseMetadata): array
    {
        $chunks = [];
        $globalIndex = 0;

        foreach ($pages as $pageNumber => $pageContent) {
            $pageChunks = $this->chunkText($pageContent, array_merge($baseMetadata, [
                'page' => $pageNumber + 1,
            ]));

            foreach ($pageChunks as $chunk) {
                $chunk['metadata']['chunk_index'] = $globalIndex++;
                $chunks[] = $chunk;
            }
        }

        return $chunks;
    }

    /**
     * Chunk a single text using recursive strategy
     */
    private function chunkText(string $text, array $metadata = []): array
    {
        if (empty(trim($text))) {
            return [];
        }

        // Try paragraph-based chunking first
        $paragraphs = preg_split('/\n\s*\n/', $text);
        $chunks = [];
        $currentChunk = '';

        foreach ($paragraphs as $paragraph) {
            $paragraph = trim($paragraph);
            
            if (empty($paragraph)) {
                continue;
            }

            // If paragraph itself is too large, split by sentences
            if (strlen($paragraph) > $this->chunkSize) {
                // Save current chunk if it exists
                if (!empty($currentChunk)) {
                    $chunks[] = $this->createChunk($currentChunk, $metadata);
                    $currentChunk = $this->getOverlapText($currentChunk);
                }

                // Split large paragraph by sentences
                $sentences = $this->chunkBySentences($paragraph, $metadata);
                $chunks = array_merge($chunks, $sentences);
                continue;
            }

            // Check if adding this paragraph exceeds chunk size
            if (strlen($currentChunk) + strlen($paragraph) + 2 > $this->chunkSize) {
                // Save current chunk
                if (!empty($currentChunk)) {
                    $chunks[] = $this->createChunk($currentChunk, $metadata);
                    $currentChunk = $this->getOverlapText($currentChunk);
                }
            }

            // Add paragraph to current chunk
            $currentChunk .= (!empty($currentChunk) ? "\n\n" : '') . $paragraph;
        }

        // Add final chunk
        if (!empty(trim($currentChunk))) {
            $chunks[] = $this->createChunk($currentChunk, $metadata);
        }

        return $chunks;
    }

    /**
     * Chunk text by sentences (fallback for large paragraphs)
     */
    private function chunkBySentences(string $text, array $metadata): array
    {
        // Simple sentence splitting (can be improved with better NLP)
        $sentences = preg_split('/(?<=[.!?])\s+/', $text);
        $chunks = [];
        $currentChunk = '';

        foreach ($sentences as $sentence) {
            if (empty(trim($sentence))) {
                continue;
            }

            // If single sentence is too large, force split by characters
            if (strlen($sentence) > $this->chunkSize) {
                if (!empty($currentChunk)) {
                    $chunks[] = $this->createChunk($currentChunk, $metadata);
                }
                
                // Character-based splitting for very long sentences
                $chunks = array_merge($chunks, $this->chunkByCharacters($sentence, $metadata));
                $currentChunk = '';
                continue;
            }

            if (strlen($currentChunk) + strlen($sentence) + 1 > $this->chunkSize) {
                if (!empty($currentChunk)) {
                    $chunks[] = $this->createChunk($currentChunk, $metadata);
                    $currentChunk = $this->getOverlapText($currentChunk);
                }
            }

            $currentChunk .= (!empty($currentChunk) ? ' ' : '') . $sentence;
        }

        if (!empty(trim($currentChunk))) {
            $chunks[] = $this->createChunk($currentChunk, $metadata);
        }

        return $chunks;
    }

    /**
     * Last resort: split by fixed characters (for extremely long sentences)
     */
    private function chunkByCharacters(string $text, array $metadata): array
    {
        $chunks = [];
        $length = strlen($text);
        
        for ($i = 0; $i < $length; $i += ($this->chunkSize - $this->overlap)) {
            $chunk = substr($text, $i, $this->chunkSize);
            if (!empty(trim($chunk))) {
                $chunks[] = $this->createChunk($chunk, $metadata);
            }
        }

        return $chunks;
    }

    /**
     * Create a chunk with metadata
     */
    private function createChunk(string $content, array $metadata): array
    {
        return [
            'content' => trim($content),
            'metadata' => array_merge($metadata, [
                'length' => strlen($content),
                'chunking_strategy' => 'recursive',
            ]),
        ];
    }

    /**
     * Get overlap text from the end of current chunk
     */
    private function getOverlapText(string $text): string
    {
        if (strlen($text) <= $this->overlap) {
            return $text;
        }

        return substr($text, -$this->overlap);
    }
}
