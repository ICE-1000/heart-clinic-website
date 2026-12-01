<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    protected $guarded = [];

    public function items(): HasMany
    {
        return $this->hasMany(MenuItem::class)->orderBy('sort_order');
    }

    /** Nested tree of items (each with ->children). */
    public function tree()
    {
        $items = $this->items()->with('page')->get();
        $byParent = $items->groupBy(fn ($i) => $i->parent_id ?? 0);
        $build = function ($parentId) use (&$build, $byParent) {
            return ($byParent[$parentId] ?? collect())->map(function ($i) use ($build) {
                $i->setRelation('children', $build($i->id));

                return $i;
            })->values();
        };

        return $build(0);
    }
}
