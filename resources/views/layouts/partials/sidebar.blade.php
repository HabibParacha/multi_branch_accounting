<div class="vertical-menu">

    <div data-simplebar class="h-100">

        <!-- Sidebar Menu -->
        <div id="sidebar-menu">

            <ul class="metismenu list-unstyled" id="side-menu">

                {{-- ================= MENU ================= --}}
                <li class="menu-title" key="t-menu">{{ __('messages.menu') }}</li>

                {{-- Dashboard --}}
                <li>
                    <a href="{{ route('dashboard') }}" class="waves-effect">
                        <i class="mdi mdi-view-dashboard-outline"></i>
                        <span key="t-dashboard">{{ __('messages.dashboard') }}</span>
                    </a>
                </li>

                {{-- Parties --}}
                @can('parties.view')
                    <li>
                        <a href="{{ route('parties.index') }}" class="waves-effect">
                            <i class="mdi mdi-account-multiple-outline"></i>
                            <span key="t-parties">{{ __('messages.parties') }}</span>
                        </a>
                    </li>
                @endcan

                {{-- Journal Entries --}}
                @can('journal_entries.view')
                    <li>
                        <a href="{{ route('journal-entries.index') }}" class="waves-effect">
                            <i class="mdi mdi-book-open-page-variant-outline"></i>
                            <span key="t-journal-entries">{{ __('messages.journal_entries') }}</span>
                        </a>
                    </li>
                @endcan

                @can('unapproved_journal_entries.view')
                    <li>
                        <a href="{{ route('journal-entries.unapproved.index') }}" class="waves-effect">
                            <i class="mdi mdi-clipboard-check-outline"></i>
                            <span key="t-unapproved-journal-entries">
                                {{ __('messages.unapproved_entries') }}
                            </span>
                        </a>
                    </li>
                @endcan

                @can('purchases.view')
                    <li>
                        <a href="{{ route('purchases.index') }}" class="waves-effect">
                            <i class="mdi mdi-truck-outline"></i>
                            <span key="t-purchases">
                                {{ __('messages.purchases') }}
                            </span>
                        </a>
                    </li>
                @endcan


                @can('invoices.view')
                    <li>
                        <a href="{{ route('invoices.index') }}" class="waves-effect">
                            <i class="mdi mdi-truck-outline"></i>
                            <span key="t-invoices">
                                {{ __('messages.invoices') }}
                            </span>
                        </a>
                    </li>
                @endcan

                {{-- ================= ACCOUNTING REPORTS ================= --}}
                @canany(['accounting_reports.day_book', 'accounting_reports.party_balance',
                    'accounting_reports.party_ledger'])
                    <li class="menu-title" key="t-reports">{{ __('messages.reports') }}</li>

                    @can('accounting_reports.day_book')
                        <li>
                            <a href="{{ route('accounting-reports.day-book.index') }}" class="waves-effect">
                                <i class="mdi mdi-notebook-outline"></i>
                                <span key="t-day-book">{{ __('messages.day_book') }}</span>
                            </a>
                        </li>
                    @endcan

                    @can('accounting_reports.party_balance')
                        <li>
                            <a href="{{ route('accounting-reports.party-balances.index') }}" class="waves-effect">
                                <i class="mdi mdi-book-account-outline"></i>
                                <span key="t-party-balances">{{ __('messages.party_balance') }}</span>
                            </a>
                        </li>
                    @endcan

                    @can('accounting_reports.party_ledger')
                        <li>
                            <a href="{{ route('accounting-reports.party-ledger.index') }}" class="waves-effect">
                                <i class="mdi mdi-book-account-outline"></i>
                                <span key="t-party-ledger">{{ __('messages.party_ledger') }}</span>
                            </a>
                        </li>
                    @endcan

                    @can('reports.inventory')
                        <li>
                            <a href="{{ route('reports.lot-inventory') }}" class="waves-effect">
                                <i class="mdi mdi-archive-outline"></i>
                                <span key="t-inventory">{{ __('messages.inventory') }}</span>
                            </a>
                        </li>
                    @endcan
                @endcanany

                {{-- ================= SETTINGS ================= --}}
                <li class="menu-title" key="t-settings">{{ __('messages.settings') }}</li>

                {{-- Role Permissions (super admin only) --}}
                @role('super-admin')
                    <li>
                        <a href="{{ route('role-permissions.show') }}" class="waves-effect">
                            <i class="mdi mdi-shield-key-outline"></i>
                            <span>{{ __('messages.role_permissions') }}</span>
                        </a>
                    </li>
                @endrole

                {{-- Users --}}
                @can('users.view')
                    <li>
                        <a href="{{ route('users.index') }}" class="waves-effect">
                            <i class="mdi mdi-account-circle-outline"></i>
                            <span>{{ __('messages.users') }}</span>
                        </a>
                    </li>
                @endcan

                {{-- Branches (super admin only) --}}
                @role('super-admin')
                    <li>
                        <a href="{{ route('branches.index') }}" class="waves-effect">
                            <i class="mdi mdi-source-branch"></i>
                            <span>{{ __('messages.branches') }}</span>
                        </a>
                    </li>
                @endrole

                {{-- Company --}}
                @can('company.view')
                    <li>
                        <a href="{{ route('company.show') }}" class="waves-effect">
                            <i class="mdi mdi-office-building"></i>
                            <span>{{ __('messages.company') }}</span>
                        </a>
                    </li>
                @endcan

                {{-- Cities --}}
                @can('cities.view')
                    <li>
                        <a href="{{ route('cities.index') }}" class="waves-effect">
                            <i class="mdi mdi-home-city-outline"></i>
                            <span>{{ __('messages.cities') }}</span>
                        </a>
                    </li>
                @endcan

                {{-- Markas --}}
                @can('markas.view')
                    <li>
                        <a href="{{ route('markas.index') }}" class="waves-effect">
                            <i class="mdi mdi-account-tie-voice"></i>
                            <span>{{ __('messages.markas') }}</span>
                        </a>
                    </li>
                @endcan
                {{-- 
                @can('statuses.view')
                    <li>
                        <a href="{{ route('statuses.index') }}" class="waves-effect">
                            <i class="mdi mdi-account-tie-voice"></i>
                            <span>{{ __('messages.statuses') }}</span>
                        </a>
                    </li>
                @endcan --}}

            </ul>

        </div>
        <!-- End Sidebar Menu -->

    </div>
</div>

{{-- ========== Tijarat ERP Sidebar – Always Dark ========== --}}
<style>
    /* Brand colors */
    :root {
        --tijarat-gold: #d4a017;
        --tijarat-gold-light: #f0c14b;
        --tijarat-gold-dark: #b8860b;
    }

    /* ========== Force Sidebar Always Dark ========== */
    .vertical-menu {
        background: #0f0f0f !important;
        border-right: 1px solid rgba(255, 255, 255, 0.06) !important;
    }

    /* Logo box (if it exists in your layout) */
    .navbar-brand-box {
        background: #0f0f0f !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
    }

    /* ========== Menu Titles ========== */
    #sidebar-menu .menu-title {
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        padding: 1.1rem 1.5rem 0.5rem;
        margin-top: 0.5rem;
        color: var(--tijarat-gold-light) !important;
        opacity: 0.9;
    }

    /* ========== Menu Links ========== */
    #sidebar-menu ul li a {
        display: flex;
        align-items: center;
        padding: 0.7rem 1.5rem;
        font-size: 0.92rem;
        font-weight: 500;
        color: #c5c5c5 !important;
        transition: all 0.2s ease;
        position: relative;
    }

    /* Hover */
    #sidebar-menu ul li a:hover {
        color: #ffffff !important;
        background: rgba(212, 160, 23, 0.08) !important;
    }

    /* Active / Current page */
    #sidebar-menu ul li.mm-active>a,
    #sidebar-menu ul li a.active {
        color: var(--tijarat-gold-light) !important;
        background: rgba(212, 160, 23, 0.12) !important;
    }

    /* Gold left indicator for active item */
    #sidebar-menu ul li.mm-active>a::before,
    #sidebar-menu ul li a.active::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 3px;
        background: linear-gradient(180deg, var(--tijarat-gold-light), var(--tijarat-gold-dark));
        border-radius: 0 4px 4px 0;
    }

    /* ========== Icons ========== */
    #sidebar-menu ul li a i {
        font-size: 1.25rem;
        margin-right: 0.85rem;
        width: 22px;
        text-align: center;
        color: #8a8a8a;
        transition: color 0.2s ease;
    }

    /* Icon color on hover / active */
    #sidebar-menu ul li a:hover i,
    #sidebar-menu ul li.mm-active>a i,
    #sidebar-menu ul li a.active i {
        color: var(--tijarat-gold-light) !important;
    }

    /* Gold scrollbar */
    .vertical-menu .simplebar-scrollbar::before {
        background: rgba(212, 160, 23, 0.45) !important;
    }
</style>
