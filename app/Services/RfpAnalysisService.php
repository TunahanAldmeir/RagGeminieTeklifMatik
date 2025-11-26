<?php

namespace App\Services;

use Gemini\Laravel\Facades\Gemini;

class RfpAnalysisService
{
    public function analyze(string $text): array
    {
        $prompt = <<<PROMPT
Analyze the following RFP text and extract the key requirements as a JSON list.
Each requirement should be a concise question or statement that needs to be addressed in the proposal.
Return ONLY the JSON array, no markdown or other text.

RFP Text:
{$text}

Example Output:
["What is the project timeline?", "Describe the technical architecture.", "Provide 3 case studies."]
PROMPT;

        $result = Gemini::generativeModel('gemini-2.0-flash')->generateContent($prompt);
        $responseText = $result->text();

        // Clean up markdown code blocks if present
        $responseText = str_replace(['```json', '```'], '', $responseText);
        
        return json_decode($responseText, true) ?? [];
    }
}
