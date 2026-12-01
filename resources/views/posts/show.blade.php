@extends('layouts.site', ['title' => $post->title, 'description' => $post->summary(30), 'bodyClass' => 'nh-single-post'])

@section('content')
    @include('partials.page-hero', ['heading' => $post->title, 'parent' => ['News', url('news')], 'crumb' => \Illuminate\Support\Str::limit($post->title, 40)])
    <article class="nh-content-page">
        <div class="nh-post-meta">
            @if($post->author)<span><i class="icon icon-user" aria-hidden="true"></i> {{ $post->author->getFilamentName() }}</span>@endif
            <span><i class="icon icon-calendar3" aria-hidden="true"></i> {{ $post->published_at?->format('F j, Y') }}</span>
            @foreach($post->categories as $c)<span class="nh-tag">{{ $c->name }}</span>@endforeach
        </div>
        @if($post->featured_image)
            <img class="nh-post-image" src="{{ nh_media($post->featured_image) }}" alt="{{ $post->title }}">
        @endif
        <div class="nh-prose">{!! $post->body !!}</div>

        @if($more->isNotEmpty())
            <aside class="nh-related">
                <h3>More stories</h3>
                <div class="nh-related__grid">
                    @foreach($more as $m)
                        <a class="nh-related__card" href="{{ $m->url() }}">
                            @if($m->featured_image)<img src="{{ nh_media($m->featured_image) }}" alt="" loading="lazy">@endif
                            <span>{{ $m->title }}</span>
                        </a>
                    @endforeach
                </div>
            </aside>
        @endif
    </article>
@endsection
