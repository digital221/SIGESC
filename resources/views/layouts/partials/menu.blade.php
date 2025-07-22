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
            <i class="ti menu-toggle-icon d-none d-xl-block ti-align-middle"></i>
            <i class="ti ti-x d-block d-xl-none ti-align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboard -->
        <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-smart-home"></i>
                <div data-i18n="Dashboard">Tableau de bord</div>
            </a>
        </li>

        <!-- Citoyens -->
        <li class="menu-item {{ request()->routeIs('citizens.*') ? 'active' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ti ti-users"></i>
                <div data-i18n="Citizens">Citoyens</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('citizens.index') ? 'active' : '' }}">
                    <a href="{{ route('citizens.index') }}" class="menu-link">
                        <div data-i18n="List">Liste</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('citizens.create') ? 'active' : '' }}">
                    <a href="{{ route('citizens.create') }}" class="menu-link">
                        <div data-i18n="Add">Ajouter</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('citizens.expired-passports') ? 'active' : '' }}">
                    <a href="{{ route('citizens.expired-passports') }}" class="menu-link">
                        <div data-i18n="Expired Passports">Passeports expirés</div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Cartes consulaires -->
        <li class="menu-item {{ request()->routeIs('consular-cards.*') ? 'active' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ti ti-id"></i>
                <div data-i18n="Consular Cards">Cartes consulaires</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('consular-cards.index') ? 'active' : '' }}">
                    <a href="{{ route('consular-cards.index') }}" class="menu-link">
                        <div data-i18n="List">Liste</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('consular-cards.pending') ? 'active' : '' }}">
                    <a href="{{ route('consular-cards.pending') }}" class="menu-link">
                        <div data-i18n="Pending">En attente</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('consular-cards.print-queue') ? 'active' : '' }}">
                    <a href="{{ route('consular-cards.print-queue') }}" class="menu-link">
                        <div data-i18n="Print Queue">File d'impression</div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Impression -->
        <li class="menu-item {{ request()->routeIs('printing.*') ? 'active' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ti ti-printer"></i>
                <div data-i18n="Printing">Impression</div>
            </a>
            <ul class="menu-sub">
                {{-- Section temporairement commentée - Routes non définies --}}
                {{-- <li class="menu-item {{ request()->routeIs('printing.jobs') ? 'active' : '' }}">
                    <a href="{{ route('printing.jobs') }}" class="menu-link">
                        <div data-i18n="Jobs">Travaux</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('printing.printers') ? 'active' : '' }}">
                    <a href="{{ route('printing.printers') }}" class="menu-link">
                        <div data-i18n="Printers">Imprimantes</div>
                    </a>
                </li> --}}
            </ul>
        </li>

        <!-- Rapports -->
        <li class="menu-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons ti ti-report"></i>
                <div data-i18n="Reports">Rapports</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('reports.citizens') ? 'active' : '' }}">
                    <a href="{{ route('reports.citizens') }}" class="menu-link">
                        <div data-i18n="Citizens">Citoyens</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('reports.cards') ? 'active' : '' }}">
                    <a href="{{ route('reports.cards') }}" class="menu-link">
                        <div data-i18n="Cards">Cartes</div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Administration -->
        @can('view_users')
            <li class="menu-header small text-uppercase">
                <span class="menu-header-text">Administration</span>
            </li>

            <li class="menu-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons ti ti-user"></i>
                    <div data-i18n="Users">Utilisateurs</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ request()->routeIs('users.index') ? 'active' : '' }}">
                        <a href="{{ route('users.index') }}" class="menu-link">
                            <div data-i18n="List">Liste</div>
                        </a>
                    </li>
                    <li class="menu-item {{ request()->routeIs('users.create') ? 'active' : '' }}">
                        <a href="{{ route('users.create') }}" class="menu-link">
                            <div data-i18n="Add">Ajouter</div>
                        </a>
                    </li>
                    <li class="menu-item {{ request()->routeIs('users.roles') ? 'active' : '' }}">
                        <a href="{{ route('users.roles') }}" class="menu-link">
                            <div data-i18n="Roles">Rôles</div>
                        </a>
                    </li>
                </ul>
            </li>
        @endcan

        @can('manage_settings')
            <li class="menu-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons ti ti-settings"></i>
                    <div data-i18n="Settings">Paramètres</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ request()->routeIs('settings.index') ? 'active' : '' }}">
                        <a href="{{ route('settings.index') }}" class="menu-link">
                            <div data-i18n="General">Général</div>
                        </a>
                    </li>
                    <li class="menu-item {{ request()->routeIs('settings.consulate') ? 'active' : '' }}">
                        <a href="{{ route('settings.consulate') }}" class="menu-link">
                            <div data-i18n="Consulate">Consulat</div>
                        </a>
                    </li>
                    <li class="menu-item {{ request()->routeIs('settings.whatsapp') ? 'active' : '' }}">
                        <a href="{{ route('settings.whatsapp') }}" class="menu-link">
                            <div data-i18n="WhatsApp">WhatsApp</div>
                        </a>
                    </li>
                    <li class="menu-item {{ request()->routeIs('notification-templates.*') ? 'active' : '' }}">
                        <a href="{{ route('notification-templates.index') }}" class="menu-link">
                            <div data-i18n="Notification Templates">Templates de notification</div>
                        </a>
                    </li>
                </ul>
            </li>
        @endcan

        <li class="menu-item {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}">
            <a href="{{ route('activity-logs.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-history"></i>
                <div data-i18n="Activity Logs">Journal d'activité</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('activity.logs*') ? 'active' : '' }}">
            <a href="{{ route('activity.logs') }}" class="menu-link">
                <i class="menu-icon tf-icons mdi mdi-history"></i>
                <div data-i18n="Login Monitoring">Journal d'activité</div>
            </a>
        </li>
    </ul>
</aside>
