@php($config = $s['config'] ?? ['slidesPerView' => 2, 'spaceBetween' => 30, 'loop' => true, 'autoplay' => true, 'dots' => true])
<div class="nhx-wid-con">
    <div class="{{ $s['slider_classes'] ?? 'nhk-testimonial-slider arrow_inside slider-dotted' }}" data-config='@json($config)' data-nh-testimonials>
        <div class="nhx-main-swiper swiper">
            <div class="swiper-wrapper">
                @foreach($s['items'] ?? [] as $item)
                    <div class="swiper-slide">
                        <div class="swiper-slide-inner">
                            <div class="nhk-testimonial-inner nh-repeater-item-{{ $item['key'] ?? '' }}">
                                <div class="nhk-single-testimonial-slider nhx_testimonial_style_{{ $s['style'] ?? '2' }}">
                                    <div class="nhk-commentor-content">
                                        <p>{{ $item['text'] ?? '' }}</p>
                                        <span class="nhk-border-hr"></span>
                                        <span class="nhk-profile-info">
                                            @if(!empty($item['photo']))<img class="nhk-testimonial-photo" src="{{ nh_media($item['photo']) }}" alt="{{ $item['name'] ?? '' }}">@endif
                                            <strong class="nhk-author-name">{{ $item['name'] ?? '' }}</strong>
                                            <span class="nhk-author-des">{{ $item['designation'] ?? '' }}</span>
                                        </span>
                                    </div>
                                    <div class="nhk-watermark-icon"><i aria-hidden="true" class="icon icon-quote"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @if(!empty($config['dots']))<div class="swiper-pagination"></div>@endif
    </div>
</div>
