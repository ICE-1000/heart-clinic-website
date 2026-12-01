@php([$rw, $rh] = array_map('intval', explode(':', ($s['aspect_ratio'] ?? '3:2').':')) + [3, 2])
<div class="nh-gallery__container nh-gallery-grid" style="--cols: {{ $s['columns'] ?? 4 }}; --cols-tablet: {{ $s['columns_tablet'] ?? 2 }}; --cols-mobile: {{ $s['columns_mobile'] ?? 1 }}; --gap: {{ $s['gap'] ?? 10 }}px; --ratio: {{ max($rw,1) }} / {{ max($rh,1) }};">
    @foreach($s['images'] ?? [] as $img)
        <a class="nh-e-gallery-item nh-gallery-item nh-animated-content" href="{{ nh_media($img) }}" data-nh-lightbox="yes" data-nh-lightbox-group="{{ $id }}">
            <div class="nh-e-gallery-image nh-gallery-item__image" style="background-image: url('{{ nh_media($img) }}')" role="img" aria-label="{{ basename($img) }}"></div>
            <div class="nh-gallery-item__overlay"></div>
        </a>
    @endforeach
</div>
