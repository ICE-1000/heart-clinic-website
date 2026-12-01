@extends('layouts.site', ['title' => $download->title, 'bodyClass' => 'nh-single-download'])

@section('content')
    @include('partials.page-hero', ['heading' => $download->title])
    <article class="nh-content-page">
        @if($download->display === 'flipbook')
            {{ \App\Support\Blocks\BlockRenderer::render([['id' => 'fb'.$download->id, 'type' => 'flipbook', 'settings' => ['download_id' => $download->id]]]) }}
        @endif
        <div class="nh-prose">{!! $download->description !!}</div>
        <div class="nh-download-meta">
            <span>{{ strtoupper($download->extension()) }} · {{ $download->sizeLabel() }}</span>
            <span>{{ number_format($download->download_count) }} {{ \Illuminate\Support\Str::plural('download', $download->download_count) }}</span>
        </div>
        @if($download->file_path)<a class="nh-button-solid" href="{{ route('downloads.file', $download->slug) }}" rel="nofollow"><i class="fas fa-download" aria-hidden="true"></i> Download</a>@endif
    </article>
@endsection
