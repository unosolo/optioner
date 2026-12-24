<?php

use App\Features\Comparisons\Application\ComparisonProvider;
use App\Features\Users\Domain\User;

it('requires authentication to compare options', function () {
    $this->postJson('/api/comparisons', [
        'need' => 'Travel and programming',
        'options' => [
            ['name' => 'A', 'specs' => ['ram' => '16 GB']],
            ['name' => 'B', 'specs' => ['ram' => '32 GB']],
        ],
    ])->assertUnauthorized();
});

it('validates comparison selection and saves the result', function () {
    $this->app->bind(ComparisonProvider::class, fn () => new class implements ComparisonProvider {
        public function compare(array $options, string $need): array
        {
            return [
                'source' => 'sample',
                'recommendation' => 'Option B',
                'reasoning' => "Best for {$need}",
                'tradeoffs' => ['A is lighter', 'B has more memory'],
            ];
        }
    });

    $user = User::factory()->create();

    $this->actingAs($user)->postJson('/api/comparisons', [
        'need' => 'Travel and programming',
        'options' => [
            ['name' => 'A', 'specs' => ['ram' => '16 GB']],
            ['name' => 'B', 'specs' => ['ram' => '32 GB']],
        ],
    ])->assertCreated()
      ->assertJsonPath('recommendation', 'Option B');

    $this->assertDatabaseCount('comparisons', 1);
});

it('rejects fewer than two options', function () {
    $this->actingAs(User::factory()->create())->postJson('/api/comparisons', [
        'need' => 'Travel and programming',
        'options' => [['name' => 'Only one']],
    ])->assertUnprocessable()
      ->assertJsonValidationErrors('options');
});
