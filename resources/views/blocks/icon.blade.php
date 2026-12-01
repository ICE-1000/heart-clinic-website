<div class="nh-icon-wrapper">
    @if(!empty($s['link']['url']))<a class="nh-icon" {{ nh_link($s['link']) }}>{{ nh_icon($s['icon'] ?? '') }}</a>
    @else<div class="nh-icon">{{ nh_icon($s['icon'] ?? '') }}</div>@endif
</div>
