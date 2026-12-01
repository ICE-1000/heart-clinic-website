<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LayoutPart extends Model
{
    protected $guarded = [];

    protected $casts = [
        'blocks' => 'array',
        'active' => 'boolean',
    ];
}
