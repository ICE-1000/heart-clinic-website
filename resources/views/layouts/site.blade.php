@php
    $header = \App\Models\LayoutPart::where('key', 'header')->where('active', true)->first();
    $footer = \App\Models\LayoutPart::where('key', 'footer')->where('active', true)->first();
    $siteName = setting('site_name', config('app.name'));
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) && $title ? $title.' – '.$siteName : $siteName }}</title>
    @isset($description)<meta name="description" content="{{ $description }}">@endisset
    @if($fav = setting('favicon'))<link rel="icon" href="{{ nh_media($fav) }}">@endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Instrument+Sans:wght@400..700&display=swap">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/swiper/swiper.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/legacy.css') }}?v={{ @filemtime(public_path('css/legacy.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ @filemtime(public_path('css/site.css')) }}">
    <style>{{ \App\Support\Blocks\BlockRenderer::css(($header?->css ?? '').($footer?->css ?? '')) }}</style>
    @stack('styles')
</head>
<body class="nh-site nh-default {{ $bodyClass ?? '' }}">
<a class="skip-link screen-reader-text" href="#content">Skip to content</a>

@if($header)
    <header data-nh-doc class="nh nh-doc-{{ $header->wp_id ?? 'header' }} nh-location-header">
        {{ \App\Support\Blocks\BlockRenderer::render($header->blocks) }}
    </header>
@endif

<main id="content">
    @yield('content')
</main>

@if($footer)
    <footer data-nh-doc class="nh nh-doc-{{ $footer->wp_id ?? 'footer' }} nh-location-footer">
        {{ \App\Support\Blocks\BlockRenderer::render($footer->blocks) }}
    </footer>
@endif

<script src="{{ asset('vendor/swiper/swiper.min.js') }}"></script>
<script src="{{ asset('js/site.js') }}?v={{ @filemtime(public_path('js/site.js')) }}"></script>
@stack('scripts')
</body>
</html>
