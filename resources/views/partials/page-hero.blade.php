{{-- Title band used on pages that are not built from blocks (news, events, downloads). --}}
<section class="nh-page-hero">
    <div class="nh-page-hero__inner">
        <h1>{{ $heading }}</h1>
        <p class="nh-page-hero__crumbs"><a href="{{ url('/') }}">Home</a> – @isset($parent)<a href="{{ $parent[1] }}">{{ $parent[0] }}</a> – @endisset{{ $crumb ?? $heading }}</p>
    </div>
</section>
