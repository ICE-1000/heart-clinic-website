<div class="nh-social-icons-wrapper nh-grid" role="list">
    @foreach($s['items'] ?? [] as $item)
        @php($name = preg_replace('/^fa[brs]? fa-/', '', $item['icon'] ?? ''))
        <span class="nh-grid-item" role="listitem">
            <a class="nh-icon nh-social-icon nh-social-icon-{{ $name }} nh-repeater-item-{{ $item['key'] ?? '' }}" {{ nh_link($item['link'] ?? null) }}>
                <span class="nh-screen-only">{{ $item['label'] ?? ucfirst($name) }}</span>
                {{ nh_icon($item['icon'] ?? '') }}
            </a>
        </span>
    @endforeach
</div>
