<?php

namespace App\Features\Comparisons\Infrastructure\Http;

use App\Features\Comparisons\Application\CompareOptions;
use App\Features\Comparisons\Domain\Comparison;
use App\Features\Products\Domain\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ComparisonController
{
    public function catalog(): JsonResponse
    {
        return response()->json(Product::query()->orderBy('name')->get());
    }

    public function compare(CompareRequest $request, CompareOptions $useCase): JsonResponse
    {
        $data = $request->validated();
        $result = $useCase->execute($data);

        $comparison = Comparison::create([
            'user_id' => $request->user()->id,
            'options' => $result['options'],
            'need' => $result['need'],
            'result' => $result,
        ]);

        return response()->json([
            'id' => $comparison->id,
            ...$result,
        ], 201);
    }

    public function history(Request $request): JsonResponse
    {
        return response()->json(
            Comparison::where('user_id', $request->user()->id)
                ->latest()
                ->limit(20)
                ->get()
        );
    }
}
