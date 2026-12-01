<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MenuItem extends Model
{
    protected $guarded = [];

    protected $casts = ['new_tab' => 'boolean'];

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(MenuItem::class, 'parent_id')->orderBy('sort_order');
    }

    public function label(): string
    {
        return $this->title ?: ($this->page?->title ?? '');
    }

    public function href(): string
    {
        if ($this->page) {
            return $this->page->url();
        }
        $u = (string) $this->url;
        if ($u === '' || $u === '#') {
            return '#';
        }

        return preg_match('#^(https?:|mailto:|tel:|\#)#', $u) ? $u : url($u);
    }

    public function isActive(): bool
    {
        $href = rtrim($this->href(), '/');

        return $href !== '#' && $href === rtrim(url()->current(), '/');
    }
}
