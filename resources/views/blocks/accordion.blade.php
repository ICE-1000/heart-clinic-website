<div class="nhx-wid-con">
    <div class="nhk-accordion {{ $s['style'] ?? 'accoedion-primary' }}" id="accordion-{{ $id }}">
        @foreach($s['items'] ?? [] as $i => $item)
            @php($open = !empty($item['open']))
            <div class="nhk-card {{ $open ? 'active' : '' }}">
                <div class="nhk-card-header" id="primaryHeading-{{ $i }}-{{ $id }}" role="heading" aria-level="3">
                    <a href="#collapse-{{ $id }}-{{ $i }}" class="nhx-accordion--toggler nhk-btn-link {{ $open ? '' : 'collapsed' }}" role="button" data-nh-toggle="collapse" aria-expanded="{{ $open ? 'true' : 'false' }}" aria-controls="collapse-{{ $id }}-{{ $i }}">
                        <span class="nhx-accordion-title">{{ $item['title'] ?? '' }}</span>
                        <div class="nhx_accordion_icon_group">
                            <div class="nhx_accordion_normal_icon"><i class="icon icon-plus"></i></div>
                            <div class="nhx_accordion_active_icon"><i class="icon icon-minus"></i></div>
                        </div>
                    </a>
                </div>
                <div id="collapse-{{ $id }}-{{ $i }}" class="{{ $open ? 'show' : '' }} collapse" role="region" aria-labelledby="primaryHeading-{{ $i }}-{{ $id }}" data-parent="#accordion-{{ $id }}">
                    <div class="nhk-card-body nhx-accordion--content">{!! $item['content'] ?? '' !!}</div>
                </div>
            </div>
        @endforeach
    </div>
</div>
