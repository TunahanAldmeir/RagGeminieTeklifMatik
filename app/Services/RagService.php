<?php

namespace App\Services;

use App\Models\DocumentChunk;
use Gemini\Laravel\Facades\Gemini;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class RagService
{
    public function __construct(
        protected EmbeddingService $embeddingService,
    ) {}

    public function search(string $query, int $limit = 5): Collection
    {
        $embedding = $this->embeddingService->embed($query);

        return DocumentChunk::query()
            ->select('document_chunks.*')
            ->selectRaw('embedding <=> ? as distance', [$embedding])
            ->orderBy('distance')
            ->limit($limit)
            ->get();
    }

    public function generateAnswer(string $question, Collection $context): string
    {
        $contextText = $context->map(fn ($chunk) => $chunk->content)->join("\n\n");

        $prompt = <<<PROMPT
You are an expert proposal writer for a software development company.

Context from our knowledge base:
{$contextText}

Requirement/Question:
{$question}

Instructions:
- If the context contains relevant information, use it to provide a detailed, professional answer
- If the context is empty or not relevant, provide a professional response based on industry best practices
- Write in Turkish
- Be specific and confident
- Include technical details when appropriate
- Format your answer in a professional proposal style

Answer:
PROMPT;

        $result = Gemini::generativeModel('gemini-2.0-flash')->generateContent($prompt);

        return $result->text();
    }
}
