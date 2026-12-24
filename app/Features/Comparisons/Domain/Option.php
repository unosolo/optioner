<?php

namespace App\Features\Comparisons\Domain;

final readonly class Option
{
    public function __construct(
        public string $name,
        public array $specs = [],
    ) {}

    public function toArray(): array
    {
        return ['name' => $this->name, 'specs' => $this->specs];
    }
}
