@php($q = rawurlencode($s['address'] ?? ''))
<div class="nh-custom-embed">
    <iframe loading="lazy" src="https://maps.google.com/maps?q={{ $q }}&amp;t=m&amp;z={{ (int) ($s['zoom'] ?? 10) }}&amp;output=embed&amp;iwloc=near" title="{{ $s['address'] ?? '' }}" aria-label="{{ $s['address'] ?? '' }}"></iframe>
</div>
