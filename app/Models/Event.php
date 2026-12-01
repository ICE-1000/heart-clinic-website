<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
    protected $guarded = [];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'all_day' => 'boolean',
    ];

    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class);
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(Organizer::class);
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('status', 'published');
    }

    public function url(): string
    {
        return route('events.show', $this->slug);
    }

    public function whenLabel(): string
    {
        $s = $this->starts_at;
        $e = $this->ends_at;
        if ($this->all_day) {
            return $e && ! $e->isSameDay($s) ? $s->format('F j').' – '.$e->format('F j, Y') : $s->format('F j, Y');
        }
        if ($e && $e->isSameDay($s)) {
            return $s->format('F j, Y @ g:i a').' – '.$e->format('g:i a');
        }

        return $s->format('F j, Y @ g:i a').($e ? ' – '.$e->format('F j, Y @ g:i a') : '');
    }
}
