@php
    $menu = \App\Models\Menu::where('location', $s['menu'] ?? 'main')->first();
    $items = $menu ? $menu->tree() : collect();
    $mid = 'nhx-megamenu-'.$id;
@endphp
<nav class="{{ $s['nav_classes'] ?? 'nhx-wid-con nhx_menu_responsive_tablet' }}" aria-label="Main Menu" data-responsive-breakpoint="1024" data-nh-navmenu>
    <button class="nhk-menu-hamburger nhk-menu-toggler" type="button" aria-expanded="false" aria-controls="{{ $mid }}" aria-label="Menu">
        <span class="nhk-menu-hamburger-icon"></span><span class="nhk-menu-hamburger-icon"></span><span class="nhk-menu-hamburger-icon"></span>
    </button>
    <div id="{{ $mid }}" class="{{ $s['container_classes'] ?: 'nhk-menu-container nhk-menu-offcanvas-elements nhk-navbar-nav-default nhx-nav-menu-one-page-no nhx-nav-dropdown-hover' }}">
        <ul class="{{ $s['ul_classes'] ?? 'nhk-navbar-nav nhk-menu-po-center submenu-click-on-icon' }}">
            @foreach($items as $item)
                @include('blocks.partials.menu-item', ['item' => $item, 'depth' => 0])
            @endforeach
        </ul>
        <div class="nhk-nav-identity-panel">
            <button class="nhk-menu-close nhk-menu-toggler" type="button">X</button>
        </div>
    </div>
    <div class="nhk-menu-overlay nhk-menu-offcanvas-elements nhk-menu-toggler nhx-nav-menu--overlay"></div>
</nav>
