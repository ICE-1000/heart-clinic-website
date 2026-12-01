<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venue extends Model
{
    protected $guarded = [];

    public function fullAddress(): string
    {
        return collect([$this->address, $this->city, $this->province, $this->country])->filter()->implode(', ');
    }
}
