<?php

namespace App\Services;

use Gemini\Laravel\Facades\Gemini;
use Pgvector\Laravel\Vector;

class EmbeddingService
{
    public function embed(string $text): Vector
    {
        // text-embedding-004 is the model we decided on (768 dimensions)
        $response = Gemini::embeddingModel('text-embedding-004')
            ->embedContent($text);

        return new Vector($response->embedding->values);
    }
}
