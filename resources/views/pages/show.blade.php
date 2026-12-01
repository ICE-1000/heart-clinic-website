@extends('layouts.site', ['title' => $page->is_home ? null : ($page->meta_title ?: $page->title), 'description' => $page->meta_description, 'bodyClass' => 'nh-page page-'.$page->slug])

@push('styles')
    <style>{{ \App\Support\Blocks\BlockRenderer::css($page->css) }}</style>
@endpush

@section('content')
    @if($page->template === 'blocks')
        <div data-nh-doc class="nh nh-doc-{{ $page->wp_id ?? 'p'.$page->id }}">
            {{ \App\Support\Blocks\BlockRenderer::render($page->blocks) }}
        </div>
    @else
        @include('partials.page-hero', ['heading' => $page->title])
        <div class="nh-content-page">
            <div class="nh-prose">{!! $page->body !!}</div>
        </div>
    @endif
@endsection
