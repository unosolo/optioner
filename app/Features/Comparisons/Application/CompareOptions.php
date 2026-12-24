<?php

namespace App\Features\Comparisons\Application;

use App\Features\Comparisons\Domain\Option;

final class CompareOptions
{
    public function __construct(private ComparisonProvider $provider) {}

    public function execute(array $input): array
    {
        $options = array_map(
            fn (array $option) => new Option($option['name'], $option['specs'] ?? []),
            $input['options']
        );

        $result = $this->provider->compare($options, $input['need']);

        return [
            'options' => array_map(fn (Option $option) => $option->toArray(), $options),
            'need' => $input['need'],
            ...$result,
        ];
    }
}
