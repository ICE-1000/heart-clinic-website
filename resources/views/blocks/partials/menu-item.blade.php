@php
    $hasChildren = $item->children->isNotEmpty();
    $active = $item->isActive() || ($hasChildren && $item->children->contains(fn ($c) => $c->isActive() || $c->children->contains(fn ($g) => $g->isActive())));
    $liClasses = 'menu-item nav-item nhk-mobile-builder-content'
        .($hasChildren ? ' menu-item-has-children nhk-dropdown-has relative_position nhk-dropdown-menu-default_width' : '')
        .($active ? ($item->isActive() ? ' current-menu-item active' : ' current-menu-ancestor current-menu-parent') : '');
    $aClass = $depth === 0 ? 'nhx-menu-nav-link'.($hasChildren ? ' nhx-menu-dropdown-toggle' : '') : ' dropdown-item'.($item->isActive() ? ' active' : '');
@endphp
<li class="{{ $liClasses }}" data-vertical-menu="750px">
    <a href="{{ $item->href() }}" class="{{ $aClass }}" @if($item->new_tab) target="_blank" rel="noopener" @endif @if($hasChildren) aria-haspopup="true" aria-expanded="false" aria-controls="nhx-submenu-{{ $item->id }}" @endif>{{ $item->label() }}@if($hasChildren)<i aria-hidden="true" class="icon icon-plus nhk-submenu-indicator"></i>@endif</a>
    @if($hasChildren)
        <ul class="nhk-dropdown nhk-submenu-panel" id="nhx-submenu-{{ $item->id }}">
            @foreach($item->children as $child)
                @include('blocks.partials.menu-item', ['item' => $child, 'depth' => $depth + 1])
            @endforeach
        </ul>
    @endif
</li>
