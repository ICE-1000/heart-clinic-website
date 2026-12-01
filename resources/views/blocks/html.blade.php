@if(!empty($s['container_class']))<div class="{{ $s['container_class'] }}">{!! $s['html'] ?? '' !!}</div>@else{!! $s['html'] ?? '' !!}@endif
