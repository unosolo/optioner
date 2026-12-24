<?php

namespace App\Features\Comparisons\Infrastructure\Providers;

use App\Features\Comparisons\Application\ComparisonProvider;
use App\Features\Comparisons\Domain\Option;
use Illuminate\Support\Facades\Http;
use RuntimeException;

final class OpenAIComparisonProvider implements ComparisonProvider
{
    public function compare(array $options, string $need): array
    {
        set_time_limit(3600);
        $payload = [
            'model' => config('services.openai_compatible.model'),
            'temperature' => 0.2,
            'messages' => [
                [
                    'role' => 'system',
                    'content' => <<<'PROMPT'
You are a comparison assistant.

Analyze the user's need and the provided options. Return only valid JSON with this exact structure:

{
  "recommendation": "string",
  "reasoning": "string",
  "tradeoffs": ["string"]
}

The recommendation should clearly identify the best option or options.
The reasoning should explain why they fit the user's need.
The tradeoffs array should mention relevant advantages, disadvantages, or compromises for each option.
Do not include Markdown or any text outside the JSON object.
PROMPT,
                ],
                [
                    'role' => 'user',
                    'content' => json_encode([
                        'need' => $need,
                        'options' => array_map(
                            static fn (Option $option): array => [
                                'name' => $option->name,
                                'specs' => $option->specs,
                            ],
                            $options
                        ),
                    ], JSON_THROW_ON_ERROR),
                ],
            ],
        ];

        $response = Http::baseUrl(config('services.openai_compatible.base_url'))
            ->withToken(config('services.openai_compatible.api_key'))
            ->acceptJson()
            ->asJson()
            ->connectTimeout(10)
            ->timeout(120)
            ->post('/chat/completions', $payload);

        $response->throw();

        $content = $response->json('choices.0.message.content');

        if (! is_string($content) || trim($content) === '') {
            throw new RuntimeException(
                'The OpenAI-compatible service returned an empty response.'
            );
        }

        $result = json_decode($this->cleanJson($content), true);

        if (! is_array($result)) {
            throw new RuntimeException(
                'The OpenAI-compatible service returned invalid JSON.'
            );
        }

        return [
            'source' => 'openai-compatible',
            'recommendation' => (string) ($result['recommendation'] ?? ''),
            'reasoning' => (string) ($result['reasoning'] ?? ''),
            'tradeoffs' => array_values(
                array_map(
                    'strval',
                    is_array($result['tradeoffs'] ?? null)
                        ? $result['tradeoffs']
                        : []
                )
            ),
        ];
    }

    private function cleanJson(string $content): string
    {
        $content = trim($content);

        // Handles models that occasionally wrap JSON in ```json ... ```
        if (preg_match('/```(?:json)?\s*(.*?)\s*```/is', $content, $matches)) {
            return trim($matches[1]);
        }

        return $content;
    }
}
