@extends('layouts.site', ['title' => $event->title, 'bodyClass' => 'nh-single-event'])

@section('content')
    @include('partials.page-hero', ['heading' => $event->title, 'parent' => ['Events', route('events.index')], 'crumb' => \Illuminate\Support\Str::limit($event->title, 40)])
    <article class="nh-content-page">
        <p class="nh-event-when"><i class="far fa-calendar" aria-hidden="true"></i> {{ $event->whenLabel() }}@if($event->cost) · {{ $event->cost }}@endif</p>
        @if($event->featured_image)<img class="nh-post-image" src="{{ nh_media($event->featured_image) }}" alt="{{ $event->title }}">@endif
        <div class="nh-prose">{!! $event->description !!}</div>

        <div class="nh-event-details">
            <div>
                <h4>Details</h4>
                <dl>
                    <dt>Date</dt><dd>{{ $event->starts_at->format('F j, Y') }}@if($event->ends_at && ! $event->ends_at->isSameDay($event->starts_at)) – {{ $event->ends_at->format('F j, Y') }}@endif</dd>
                    @unless($event->all_day)<dt>Time</dt><dd>{{ $event->starts_at->format('g:i a') }}@if($event->ends_at) – {{ $event->ends_at->format('g:i a') }}@endif</dd>@endunless
                    @if($event->cost)<dt>Cost</dt><dd>{{ $event->cost }}</dd>@endif
                    @if($event->website)<dt>Website</dt><dd><a href="{{ $event->website }}" target="_blank" rel="noopener">{{ $event->website }}</a></dd>@endif
                </dl>
            </div>
            @if($event->organizer)
                <div>
                    <h4>Organizer</h4>
                    <dl>
                        <dd>{{ $event->organizer->name }}</dd>
                        @if($event->organizer->phone)<dt>Phone</dt><dd>{{ $event->organizer->phone }}</dd>@endif
                        @if($event->organizer->email)<dt>Email</dt><dd><a href="mailto:{{ $event->organizer->email }}">{{ $event->organizer->email }}</a></dd>@endif
                    </dl>
                </div>
            @endif
            @if($event->venue)
                <div>
                    <h4>Venue</h4>
                    <dl>
                        <dd>{{ $event->venue->name }}</dd>
                        @if($event->venue->fullAddress())<dd>{{ $event->venue->fullAddress() }}</dd>@endif
                        @if($event->venue->phone)<dt>Phone</dt><dd>{{ $event->venue->phone }}</dd>@endif
                    </dl>
                </div>
            @endif
        </div>

        <nav class="nh-event-nav">
            @if($prev)<a href="{{ $prev->url() }}">« {{ $prev->title }}</a>@else<span></span>@endif
            @if($next)<a href="{{ $next->url() }}">{{ $next->title }} »</a>@endif
        </nav>
    </article>
@endsection
