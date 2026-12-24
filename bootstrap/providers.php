<?php

use App\Providers\AppServiceProvider;
use App\Features\Comparisons\Infrastructure\Providers\ComparisonServiceProvider;

return [
    AppServiceProvider::class,
    ComparisonServiceProvider::class,
];
