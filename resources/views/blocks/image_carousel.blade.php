@php($images = $s['images'] ?? [])
<div class="nh-image-carousel-wrapper swiper" role="region" aria-roledescription="carousel" aria-label="Image Carousel" dir="ltr" data-nh-carousel>
    <div class="nh-image-carousel swiper-wrapper" aria-live="off">
        @foreach($images as $i => $img)
            <div class="swiper-slide" role="group" aria-roledescription="slide" aria-label="{{ $i + 1 }} of {{ count($images) }}">
                <figure class="swiper-slide-inner">
                    @if(($s['link_to'] ?? 'none') === 'file')<a href="{{ nh_media($img) }}" data-nh-lightbox="yes" data-nh-lightbox-group="{{ $id }}">@endif
                    <img decoding="async" class="swiper-slide-image" src="{{ nh_media($img) }}" alt="{{ basename($img) }}">
                    @if(($s['link_to'] ?? 'none') === 'file')</a>@endif
                </figure>
            </div>
        @endforeach
    </div>
    <div class="swiper-pagination"></div>
</div>
