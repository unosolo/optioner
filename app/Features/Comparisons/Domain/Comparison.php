<?php

namespace App\Features\Comparisons\Domain;

use Illuminate\Database\Eloquent\Model;

class Comparison extends Model
{
    protected $fillable = ['user_id', 'options', 'need', 'result'];

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'result' => 'array',
        ];
    }
}
