<?php

namespace App\Features\Products\Domain;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'specs'];

    protected function casts(): array
    {
        return ['specs' => 'array'];
    }
}
