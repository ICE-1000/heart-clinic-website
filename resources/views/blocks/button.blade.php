@php($anim = !empty($s['hover_animation']) ? ' nh-animation-'.$s['hover_animation'] : '')
<a class="nh-button nh-button-link nh-size-{{ $s['size'] ?? 'sm' }}{{ $anim }} {{ $s['classes'] ?? '' }}" {{ nh_link($s['link'] ?? null) ?: '' }} @if(empty($s['link']['url'])) role="button" @endif>
    <span class="nh-button-content-wrapper">
        @if(!empty($s['icon']))<span class="nh-button-icon">{{ nh_icon($s['icon']) }}</span>@endif
        <span class="nh-button-text">{{ $s['text'] ?? '' }}</span>
    </span>
</a>
