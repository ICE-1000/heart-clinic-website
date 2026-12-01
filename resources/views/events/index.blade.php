@extends('layouts.site', ['title' => $heading, 'bodyClass' => 'nh-events'])

@section('content')
    @include('partials.page-hero', ['heading' => $heading])
    <div class="nh-content-page nh-content-page--wide">
        <div class="nh-events-tabs">
            <a href="{{ route('events.index') }}" @class(['is-active' => $view === 'upcoming'])>Upcoming</a>
            <a href="{{ route('events.index', ['view' => 'past']) }}" @class(['is-active' => $view === 'past'])>Past events</a>
        </div>

        @forelse($events->groupBy(fn ($e) => $e->starts_at->format('F Y')) as $month => $group)
            <h2 class="nh-events-month">{{ $month }}</h2>
            @foreach($group as $event)
                <article class="nh-event-row">
                    <div class="nh-event-row__date">
                        <span class="nh-event-row__dow">{{ $event->starts_at->format('D') }}</span>
                        <span class="nh-event-row__day">{{ $event->starts_at->format('j') }}</span>
                    </div>
                    <div class="nh-event-row__body">
                        <p class="nh-event-row__when">{{ $event->whenLabel() }}</p>
                        <h3><a href="{{ $event->url() }}">{{ $event->title }}</a></h3>
                        @if($event->venue)<p class="nh-event-row__venue"><strong>{{ $event->venue->name }}</strong> {{ $event->venue->fullAddress() }}</p>@endif
                        <p>{{ \Illuminate\Support\Str::words(strip_tags(html_entity_decode((string) ($event->excerpt ?: $event->description))), 40, '…') }}</p>
                    </div>
                    @if($event->featured_image)
                        <a class="nh-event-row__img" href="{{ $event->url() }}"><img src="{{ nh_media($event->featured_image) }}" alt="" loading="lazy"></a>
                    @endif
                </article>
            @endforeach
        @empty
            <p class="nh-empty">{{ $view === 'past' ? 'No past events.' : 'There are no upcoming events at the moment.' }}
                @if($view !== 'past')<a href="{{ route('events.index', ['view' => 'past']) }}">See past events</a>.@endif</p>
        @endforelse

        {{ $events->links() }}
    </div>
@endsection
