@php($tag = in_array($s['title_tag'] ?? 'h3', ['h1','h2','h3','h4','h5','h6','div','span','p']) ? $s['title_tag'] : 'h3')
@php($hasLink = !empty($s['link']['url']))
<div class="nh-image-box-wrapper">
    @if(!empty($s['image']))
        <figure class="nh-image-box-img">@if($hasLink)<a {{ nh_link($s['link']) }} tabindex="-1">@endif<img src="{{ nh_media($s['image']) }}" alt="" loading="lazy">@if($hasLink)</a>@endif</figure>
    @endif
    <div class="nh-image-box-content">
        @if(($s['title'] ?? '') !== '')<{{ $tag }} class="nh-image-box-title">@if($hasLink)<a {{ nh_link($s['link']) }}>{!! $s['title'] !!}</a>@else{!! $s['title'] !!}@endif</{{ $tag }}>@endif
        @if(($s['description'] ?? '') !== '')<p class="nh-image-box-description">{!! $s['description'] !!}</p>@endif
    </div>
</div>
