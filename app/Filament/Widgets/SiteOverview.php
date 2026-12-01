<?php

namespace App\Filament\Widgets;

use App\Models\Download;
use App\Models\Event;
use App\Models\Page;
use App\Models\Post;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SiteOverview extends StatsOverviewWidget
{
    protected static ?int $sort = -1;

    protected function getStats(): array
    {
        $next = Event::published()->where('starts_at', '>=', now()->startOfDay())->orderBy('starts_at')->first();

        return [
            Stat::make('Pages', Page::published()->count())->icon('heroicon-o-document-text'),
            Stat::make('News stories', Post::published()->count())
                ->description(($v = Post::sum('views')).' '.str('view')->plural($v))->icon('heroicon-o-newspaper'),
            Stat::make('Documents', Download::published()->count())
                ->description(($d = Download::sum('download_count')).' '.str('download')->plural($d))->icon('heroicon-o-document-arrow-down'),
            Stat::make('Next event', $next ? $next->starts_at->format('j M Y') : 'None scheduled')
                ->description($next?->title ? str($next->title)->limit(40) : 'Add one under Content › Events')->icon('heroicon-o-calendar-days'),
        ];
    }
}
