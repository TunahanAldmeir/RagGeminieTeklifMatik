<?php

namespace App\Pipes\DocumentProcessing;

use App\DTOs\DocumentProcessingState;
use Closure;
use Illuminate\Support\Facades\Log;

class NormalizeFilePath
{
    public function handle(DocumentProcessingState $state, Closure $next)
    {
        $filePath = $state->filePath;
        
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

        $state->filePath = $filePath;

        Log::info('NormalizeFilePath: Path normalized', [
            'document_id' => $state->document->id,
            'original' => $state->document->file_path,
            'normalized' => $state->filePath,
        ]);

        return $next($state);
    }
}
