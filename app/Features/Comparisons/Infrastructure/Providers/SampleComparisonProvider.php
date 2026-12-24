<?php

namespace App\Features\Comparisons\Infrastructure\Providers;

use App\Features\Comparisons\Application\ComparisonProvider;
use App\Features\Comparisons\Domain\Option;

final class SampleComparisonProvider implements ComparisonProvider
{
    public function compare(array $options, string $need): array
    {
        return [
            'source' => 'sample',
            'recommendation' => 'Sample recommendation: choose the option that best matches your stated priorities.',
            'reasoning' => "This sample is based on your need: “{$need}”. Configure an AI provider for a generated comparison.",
            'tradeoffs' => array_map(
                fn (Option $option) => "{$option->name}: compare its listed specifications against your priorities.",
                $options
            ),
        ];
    }
}
