<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class LlamaParseService
{
    private string $apiKey;
    private string $baseUrl = 'https://api.cloud.llamaindex.ai/api/parsing';

    public function __construct()
    {
        $this->apiKey = config('services.llamaparse.api_key');
        
        if (empty($this->apiKey)) {
            throw new Exception('LlamaParse API key is not configured. Please set LLAMA_CLOUD_API_KEY in .env');
        }
    }

    /**
     * Parse a PDF file using LlamaParse API
     * 
     * @param string $filePath Relative path from public disk (e.g., 'knowledge-documents/file.pdf')
     * @param string $fullPath Absolute path to the file
     * @return array Array with 'text' and 'metadata' keys
     */
    public function parsePdf(string $filePath, string $fullPath): array
    {
        if (!file_exists($fullPath)) {
            throw new Exception("File not found: {$fullPath}");
        }

        Log::info('LlamaParse: Starting PDF parsing', [
            'file' => $filePath,
            'full_path' => $fullPath,
            'size' => filesize($fullPath)
        ]);

        try {
            // Step 1: Upload the file
            $uploadResponse = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json',
            ])
            ->attach('file', file_get_contents($fullPath), basename($filePath))
            ->post("{$this->baseUrl}/upload", [
                'use_vendor_multimodal_model' => false,
                'vendor_multimodal_model_name' => null,
                'invalidate_cache' => false,
                'do_not_cache' => false,
                'fast_mode' => false,
                'disable_ocr' => false,
                'gpt4o_mode' => false,
                'gpt4o_api_key' => null,
            ]);

            if (!$uploadResponse->successful()) {
                throw new Exception('LlamaParse upload failed: ' . $uploadResponse->body());
            }

            $jobId = $uploadResponse->json('id');
            
            if (!$jobId) {
                throw new Exception('LlamaParse did not return a job ID');
            }

            Log::info('LlamaParse: File uploaded', ['job_id' => $jobId]);

            // Step 2: Poll for completion
            $result = $this->waitForCompletion($jobId);

            Log::info('LlamaParse: Parsing completed', [
                'job_id' => $jobId,
                'pages' => count($result['pages'] ?? [])
            ]);

            return $this->formatResult($result);

        } catch (Exception $e) {
            Log::error('LlamaParse: Parsing failed', [
                'file' => $filePath,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Poll the API until parsing is complete
     */
    /**
     * Poll the API until parsing is complete
     */
    private function waitForCompletion(string $jobId, int $maxAttempts = 150, int $delaySeconds = 2): array
    {
        $attempts = 0;

        while ($attempts < $maxAttempts) {
            // Check job status
            $statusResponse = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json',
            ])->get("{$this->baseUrl}/job/{$jobId}");

            Log::info('LlamaParse: Polling attempt', [
                'job_id' => $jobId,
                'attempt' => $attempts + 1,
                'status_code' => $statusResponse->status(),
            ]);

            if ($statusResponse->successful()) {
                $data = $statusResponse->json();
                $status = $data['status'] ?? 'unknown';
                
                Log::info('LlamaParse: Job status', [
                    'job_id' => $jobId,
                    'status' => $status,
                ]);
                
                if ($status === 'SUCCESS') {
                    // Job completed, fetch the result
                    return $this->fetchResult($jobId);
                }
                
                if ($status === 'ERROR') {
                    throw new Exception('LlamaParse job failed: ' . ($data['error'] ?? 'Unknown error'));
                }
                
                // If PENDING or other status, continue polling
            }

            $attempts++;
            sleep($delaySeconds);
        }

        throw new Exception('LlamaParse parsing timeout after ' . ($maxAttempts * $delaySeconds) . ' seconds');
    }

    /**
     * Fetch the result of a completed job
     */
    private function fetchResult(string $jobId): array
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Accept' => 'application/json',
        ])->get("{$this->baseUrl}/job/{$jobId}/result/markdown");

        if (!$response->successful()) {
            throw new Exception('Failed to fetch LlamaParse result: ' . $response->body());
        }

        $data = $response->json();
        
        // Ensure the structure matches what formatResult expects
        // The result endpoint usually returns the markdown content directly or in a specific JSON structure
        // Based on previous code, it seems to expect a JSON with 'markdown' key
        
        return $data;
    }

    /**
     * Format the API result into structured data
     */
    private function formatResult(array $result): array
    {
        $pages = $result['markdown'] ?? [];
        
        // Combine all pages into full text
        $fullText = is_array($pages) ? implode("\n\n", $pages) : $pages;

        return [
            'text' => $fullText,
            'metadata' => [
                'pages' => count(is_array($pages) ? $pages : [$pages]),
                'parser' => 'llamaparse',
                'job_id' => $result['id'] ?? null,
            ],
            'pages' => is_array($pages) ? $pages : [$pages], // Individual page content
        ];
    }
}
