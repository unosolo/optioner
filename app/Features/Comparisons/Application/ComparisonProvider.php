<?php

namespace App\Features\Comparisons\Application;

use App\Features\Comparisons\Domain\Option;

interface ComparisonProvider
{
    /** @param Option[] $options */
    public function compare(array $options, string $need): array;
}
