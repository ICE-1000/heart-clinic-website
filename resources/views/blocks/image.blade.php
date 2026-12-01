@php($img = '<img src="'.e(nh_media($s['src'] ?? '')).'" alt="'.e($s['alt'] ?? '').'"'.(!empty($s['width']) ? ' width="'.e($s['width']).'"' : '').(!empty($s['height']) ? ' height="'.e($s['height']).'"' : '').' loading="lazy" decoding="async">')
@if(!empty($s['caption']))<figure class="wp-caption">@endif
@if(!empty($s['link']['url']))<a {{ nh_link($s['link']) }}>{!! $img !!}</a>@else{!! $img !!}@endif
@if(!empty($s['caption']))<figcaption class="widget-image-caption wp-caption-text">{{ $s['caption'] }}</figcaption></figure>@endif
