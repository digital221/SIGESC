<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ route('dashboard') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
                <img src="{{ asset($consulateBranding['logo'] ?? 'assets/img/branding/logo.png') }}" alt="Logo"
                    height="40">
            </span>
            <span class="app-brand-text demo menu-text fw-bold ms-2">{{ config('app.name') }}</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="ri ri-menu-line menu-toggle-icon d-none d-xl-block"></i>
            <i class="ri ri-close-line d-block d-xl-none"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        @if(isset($menuData[0]) && isset($menuData[0]->menu))
            @foreach($menuData[0]->menu as $menuItem)
                @if(isset($menuItem->menuHeader))
                    {{-- Menu Header --}}
                    <li class="menu-header small text-uppercase">
                        <span class="menu-header-text">{{ $menuItem->menuHeader }}</span>
                    </li>
                @else
                    {{-- Regular Menu Item --}}
                    <li class="menu-item {{ isset($menuItem->submenu) ? '' : (request()->routeIs($menuItem->slug ?? '') ? 'active' : '') }}">
                        @if(isset($menuItem->submenu))
                            {{-- Menu with Submenu --}}
                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                                @if(isset($menuItem->icon))
                                    <i class="menu-icon {{ $menuItem->icon }}"></i>
                                @endif
                                <div>{{ $menuItem->name }}</div>
                                @if(isset($menuItem->badge))
                                    <div class="badge badge-{{ $menuItem->badge[0] }} rounded-pill ms-auto">{{ $menuItem->badge[1] }}</div>
                                @endif
                            </a>
                            <ul class="menu-sub">
                                @foreach($menuItem->submenu as $submenuItem)
                                    <li class="menu-item {{ request()->routeIs($submenuItem->slug ?? '') ? 'active' : '' }}">
                                        <a href="{{ $submenuItem->url }}" class="menu-link">
                                            @if(isset($submenuItem->icon))
                                                <i class="{{ $submenuItem->icon }} me-2"></i>
                                            @endif
                                            <div>{{ $submenuItem->name }}</div>
                                            @if(isset($submenuItem->badge))
                                                <div class="badge badge-{{ $submenuItem->badge[0] }} rounded-pill ms-auto">{{ $submenuItem->badge[1] }}</div>
                                            @endif
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            {{-- Simple Menu Item --}}
                            <a href="{{ $menuItem->url }}" class="menu-link">
                                @if(isset($menuItem->icon))
                                    <i class="menu-icon {{ $menuItem->icon }}"></i>
                                @endif
                                <div>{{ $menuItem->name }}</div>
                                @if(isset($menuItem->badge))
                                    <div class="badge badge-{{ $menuItem->badge[0] }} rounded-pill ms-auto">{{ $menuItem->badge[1] }}</div>
                                @endif
                            </a>
                        @endif
                    </li>
                @endif
            @endforeach
        @endif
    </ul>
</aside>
