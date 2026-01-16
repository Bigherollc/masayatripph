<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiTranslator
{
    public function translateFields(array $fields, string $to): array
    {
        $json = json_encode($fields, JSON_UNESCAPED_UNICODE);
        $attempts = 0;
        $maxAttempts = 3;

        while ($attempts < $maxAttempts) {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'x-goog-api-key' => config('services.gemini.key'),
            ])->post(config('services.gemini.endpoint'), [
                'contents' => [[
                    'parts' => [[
                        'text' => $this->prompt($json, $to)
                    ]]
                ]]
            ]);

            if ($response->successful()) {
                $text = data_get(
                    $response->json(),
                    'candidates.0.content.parts.0.text'
                );

                // Remove markdown code blocks if present
                $text = preg_replace('/^```json\s*|\s*```$/', '', trim($text));

                $decoded = json_decode($text, true);

                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    return $decoded;
                }

                \Log::warning('Gemini JSON decode failed', ['text' => $text]);
                // If invalid JSON, maybe loop again or just fallback?
                // For now, break to fallback.
                break;
            }

            if ($response->status() === 429) {
                $attempts++;
                $wait = 2 * $attempts; // Simple backoff 2s, 4s, 6s...
                \Log::warning("Gemini 429 Rate Limit. Retrying in {$wait}s...");
                sleep($wait);
                continue;
            }

            \Log::error('Gemini failed', ['status' => $response->status(), 'body' => $response->body()]);
            break; // Non-retriable error
        }

        // Fallback: return original fields to avoid crashing the application
        return $fields;
    }

    private function prompt(string $json, string $lang): string
    {
        return <<<PROMPT
Translate the following JSON into {$lang}.

Rules:
- Return ONLY valid JSON
- Keep same keys
- Natural native language
- No explanations
- Preserve HTML tags and attributes (do not translate src, href, or text inside tags like <img ...>)

JSON:
{$json}
PROMPT;
    }
}
