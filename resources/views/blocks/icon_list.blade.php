<ul class="nh-icon-list-items">
    @foreach($s['items'] ?? [] as $item)
        <li class="nh-icon-list-item">
            @if(!empty($item['link']['url']))<a {{ nh_link($item['link']) }}>@endif
            @if(!empty($item['icon']))<span class="nh-icon-list-icon">{{ nh_icon($item['icon']) }}</span>@endif
            <span class="nh-icon-list-text">{!! $item['text'] ?? '' !!}</span>
            @if(!empty($item['link']['url']))</a>@endif
        </li>
    @endforeach
</ul>
