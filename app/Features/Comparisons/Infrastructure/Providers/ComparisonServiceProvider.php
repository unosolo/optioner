<?php

namespace App\Features\Comparisons\Infrastructure\Providers;

use App\Features\Comparisons\Infrastructure\Providers\SampleComparisonProvider;

use App\Features\Comparisons\Application\ComparisonProvider;
use Illuminate\Support\ServiceProvider;

final class ComparisonServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //$this->app->bind(ComparisonProvider::class, SampleComparisonProvider::class);
        $this->app->bind(ComparisonProvider::class, OpenAIComparisonProvider::class);
    }
}
