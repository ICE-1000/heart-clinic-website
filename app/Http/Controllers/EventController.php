<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Page;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $view = $request->query('view') === 'past' ? 'past' : 'upcoming';
        $q = Event::published()->with('venue');
        $view === 'past'
            ? $q->where('starts_at', '<', now()->startOfDay())->orderByDesc('starts_at')
            : $q->where(fn ($w) => $w->where('starts_at', '>=', now()->startOfDay())->orWhere('ends_at', '>=', now()))->orderBy('starts_at');

        $events = $q->paginate(10)->withQueryString();
        $heading = Page::where('template', 'events')->value('title') ?? 'Events';

        return view('events.index', compact('events', 'view', 'heading'));
    }

    public function show(string $slug)
    {
        $event = Event::published()->with(['venue', 'organizer'])->where('slug', $slug)->firstOrFail();
        $prev = Event::published()->where('starts_at', '<', $event->starts_at)->orderByDesc('starts_at')->first();
        $next = Event::published()->where('starts_at', '>', $event->starts_at)->orderBy('starts_at')->first();

        return view('events.show', compact('event', 'prev', 'next'));
    }
}
