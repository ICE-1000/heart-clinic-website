@php($tag = in_array($s['title_tag'] ?? 'h3', ['h1','h2','h3','h4','h5','h6','div','span','p']) ? $s['title_tag'] : 'h3')
@php($hasLink = !empty($s['link']['url']))
<div class="nh-icon-box-wrapper">
    @if(!empty($s['icon']))
        <div class="nh-icon-box-icon">
            @if($hasLink)<a class="nh-icon" {{ nh_link($s['link']) }} tabindex="-1">{{ nh_icon($s['icon']) }}</a>
            @else<span class="nh-icon">{{ nh_icon($s['icon']) }}</span>@endif
        </div>
    @endif
    <div class="nh-icon-box-content">
        @if(($s['title'] ?? '') !== '')
            <{{ $tag }} class="nh-icon-box-title">@if($hasLink)<a {{ nh_link($s['link']) }}>{!! $s['title'] !!}</a>@else<span>{!! $s['title'] !!}</span>@endif</{{ $tag }}>
        @endif
        @if(($s['description'] ?? '') !== '')
            <p class="nh-icon-box-description">{!! $s['description'] !!}</p>
        @endif
    </div>
</div>
