@php($tag = in_array($s['tag'] ?? 'h2', ['h1','h2','h3','h4','h5','h6','div','span','p']) ? $s['tag'] : 'h2')
<{{ $tag }} class="nh-heading-title nh-size-{{ $s['size'] ?? 'default' }}">@if(!empty($s['link']['url']))<a {{ nh_link($s['link']) }}>{!! $s['title'] ?? '' !!}</a>@else{!! $s['title'] ?? '' !!}@endif</{{ $tag }}>
