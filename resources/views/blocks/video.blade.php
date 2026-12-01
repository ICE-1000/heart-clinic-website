@php
    $url = $s['url'] ?? '';
    $embed = $url;
    if (preg_match('~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([\w-]{6,})~', $url, $m)) {
        $embed = 'https://www.youtube.com/embed/'.$m[1].'?autoplay=1&rel=0';
    } elseif (preg_match('~vimeo\.com/(\d+)~', $url, $m)) {
        $embed = 'https://player.vimeo.com/video/'.$m[1].'?autoplay=1';
    }
@endphp
<div class="nhx-wid-con">
    <div class="video-content">
        <a class="{{ $s['button_classes'] ?? 'nhx_icon_button glow-ripple nhx-video-popup nhx-video-popup-btn' }}" href="{{ $url }}" data-nh-video="{{ $embed }}" aria-label="Play video">
            {{ nh_icon($s['icon'] ?? 'icon icon-play1') }}
        </a>
    </div>
</div>
