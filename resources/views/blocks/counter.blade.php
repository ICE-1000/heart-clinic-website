@php($title = ($s['title'] ?? '') !== '' ? '<div class="nh-counter-title">'.e($s['title']).'</div>' : '')
<div class="nh-counter">
    @if($s['title_first'] ?? true){!! $title !!}@endif
    <div class="nh-counter-number-wrapper">
        <span class="nh-counter-number-prefix">{{ $s['prefix'] ?? '' }}</span>
        <span class="nh-counter-number" data-duration="{{ $s['duration'] ?? 2000 }}" data-to-value="{{ $s['end'] ?? 0 }}" data-from-value="{{ $s['start'] ?? 0 }}" data-delimiter="{{ $s['delimiter'] ?? ',' }}">{{ $s['start'] ?? 0 }}</span>
        <span class="nh-counter-number-suffix">{{ $s['suffix'] ?? '' }}</span>
    </div>
    @unless($s['title_first'] ?? true){!! $title !!}@endunless
</div>
