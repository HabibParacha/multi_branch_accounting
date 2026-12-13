<header id="page-topbar">
    <div class="navbar-header">
        <!-- LEFT SIDE (logo + menu + quick buttons) -->
        <div class="d-flex">
            <!-- LOGO: branch name for branch users, "Super Admin" for super admin -->
            @php
                $brandName = auth()->user()->isSuperAdmin() ? 'Super Admin' : auth()->user()->currentBranchName();
            @endphp
            <div class="navbar-brand-box">
                <a href="{{ route('dashboard') }}" class="logo logo-dark">
                    <span class="logo-sm">
                        {{-- <img src="{{ asset('assets/images/logo.svg') }}" alt="" height="22"> --}}
                        <img src="{{ asset('assets/images/icon.png') }}" alt="" height="30">
                    </span>
                    <span class="logo-lg">
                        {{-- <img src="{{ asset('assets/images/logo-dark.png') }}" alt="" height="17"> --}}
                        {{-- <img src="{{ asset('images/logo.png') }}" alt="" height="60"> --}}
                        <span class="brand-name" title="{{ $brandName }}">{{ $brandName }}</span>
                    </span>
                </a>

                <a href="{{ route('dashboard') }}" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="{{ asset('assets/images/icon.png') }}" alt="" height="30">
                    </span>
                    <span class="logo-lg">
                        {{-- <img src="{{ asset('images/logo.png') }}" alt="" height="60"> --}}
                        <span class="brand-name" title="{{ $brandName }}">{{ $brandName }}</span>
                    </span>
                </a>
            </div>
            {{-- <div class="navbar-brand-box">
                <a href="#" class="logo logo-sm" style="
                    font-family: 'Poppins', sans-serif;
                    font-weight: 950;
                    font-size: 23px;
                    letter-spacing: 2px;
                    color: #f0c149;
                    text-transform: uppercase;
                    text-decoration: none;
                    display: inline-flex;
                    align-items: center;
                    gap: 10px;
                    padding: 5px 0;
                    text-shadow: 0 3px 10px rgba(240, 193, 75, 0.25);
                ">
                    Tijarat ERP
                </a>
            </div> --}}

            <button type="button" class="btn btn-sm px-3 font-size-16 header-item waves-effect" id="vertical-menu-btn">
                <i class="fa fa-fw fa-bars"></i>
            </button>

            {{-- Hidden for super admin in "All Branches" mode: records need a branch --}}
            @if (auth()->user()->can('journal_entries.create') && ! auth()->user()->isAllBranchesMode())
                <button class="btn header-item dropdown-toggle" type="button">
                    <a class="dropdown-item text-success" href="{{ route('journal-entries.create') }}">
                        <i class="mdi mdi-notebook-plus-outline me-1"></i>
                        <span>Journal Entry</span>
                    </a>
                </button>
            @endif

            @can('accounting_reports.day_book')
                <button class="btn header-item dropdown-toggle" type="button">
                    <a class="dropdown-item" href="{{ route('accounting-reports.day-book.index') }}">
                        <i class="mdi mdi-notebook-outline me-2"></i>
                        Day Book
                    </a>
                </button>
            @endcan

        </div>
        <!-- RIGHT SIDE -->
        <div class="d-flex">

            <x-branch-switcher />

            <!-- Language -->
            <div class="dropdown d-inline-block">
                <button type="button" class="btn header-item waves-effect" data-bs-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">
                    @if (app()->getLocale() === 'ur')
                        <img id="header-lang-img" src="{{ asset('assets/images/flags/pakistan.jpg') }}" alt="Urdu"
                            height="16">
                        <span class="d-none d-xl-inline-block ms-1 font-size-13">Urdu</span>
                    @else
                        <img id="header-lang-img" src="{{ asset('assets/images/flags/us.jpg') }}" alt="English"
                            height="16">
                        <span class="d-none d-xl-inline-block ms-1 font-size-13">English</span>
                    @endif
                    <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end">

                    <!-- English -->
                    <a href="{{ route('lang.switch', 'en') }}"
                        class="dropdown-item notify-item language {{ app()->getLocale() === 'en' ? 'active' : '' }}">
                        <img src="{{ asset('assets/images/flags/us.jpg') }}" alt="English" class="me-1"
                            height="12">
                        <span class="align-middle">English</span>
                        @if (app()->getLocale() === 'en')
                            <i class="mdi mdi-check ms-1 text-success"></i>
                        @endif
                    </a>

                    <!-- Urdu -->
                    <a href="{{ route('lang.switch', 'ur') }}"
                        class="dropdown-item notify-item language {{ app()->getLocale() === 'ur' ? 'active' : '' }}">
                        <img src="{{ asset('assets/images/flags/pakistan.jpg') }}" alt="Urdu" class="me-1"
                            height="12">
                        <span class="align-middle">Urdu</span>
                        @if (app()->getLocale() === 'ur')
                            <i class="mdi mdi-check ms-1 text-success"></i>
                        @endif
                    </a>

                </div>
            </div>
            <!-- ★ BRANCH SWITCHER (new) -->

            <!-- Theme / Fullscreen / User profile -->
            <div class="dropdown d-inline-block ms-1">
                <input class="theme-choice d-none" type="checkbox" id="light-mode-switch">
                <input class="theme-choice d-none" type="checkbox" id="dark-mode-switch">
                <button type="button" class="btn header-item noti-icon waves-effect" id="theme-mode-toggle"
                    title="Toggle theme" aria-label="Toggle theme" aria-pressed="false">
                    <i class="bx bx-moon" id="theme-mode-toggle-icon"></i>
                </button>
            </div>


            <div class="dropdown d-none d-lg-inline-block ms-1">
                <button type="button" class="btn header-item noti-icon waves-effect" data-bs-toggle="fullscreen">
                    <i class="bx bx-fullscreen"></i>
                </button>
            </div>

            <div class="dropdown d-inline-block">
                <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img class="rounded-circle header-profile-user"
                        src="{{ asset('assets/images/users/avatar-dummy.jpg') }}" alt="Header Avatar">
                    <span class="d-none d-xl-inline-block ms-1" key="t-henry">{{ Auth::user()->name }}</span>
                    <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                    <!-- item-->
                    @can('users.profile_update')
                        <a class="dropdown-item" href="{{ route('profile.edit') }}"><i
                                class="bx bx-user font-size-16 align-middle me-1"></i> <span
                                key="t-profile">Profile</span></a>
                        {{-- <a class="dropdown-item" href="#"><i class="bx bx-wallet font-size-16 align-middle me-1"></i> <span key="t-my-wallet">My Wallet</span></a> --}}
                        {{-- <a class="dropdown-item d-block" href="#"><span class="badge bg-success float-end">11</span><i class="bx bx-wrench font-size-16 align-middle me-1"></i> <span key="t-settings">Settings</span></a> --}}
                        {{-- <a class="dropdown-item" href="#"><i class="bx bx-lock-open font-size-16 align-middle me-1"></i> <span key="t-lock-screen">Lock screen</span></a> --}}
                        <div class="dropdown-divider"></div>
                    @endcan


                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                            onclick="event.preventDefault();this.closest('form').submit();">
                            <i class="bx bx-power-off font-size-16 align-middle me-1 text-danger"></i>
                            <span key="t-logout">Logout</span>
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>

@push('scripts')
    <script>
        (function() {
            const lightSwitch = document.getElementById('light-mode-switch');
            const darkSwitch = document.getElementById('dark-mode-switch');
            const toggle = document.getElementById('theme-mode-toggle');
            const icon = document.getElementById('theme-mode-toggle-icon');
            const bootstrapStyle = document.getElementById('bootstrap-style');
            const appStyle = document.getElementById('app-style');
            const bootstrapCss = @json(asset('assets/css/bootstrap.min.css'));
            const appCss = @json(asset('assets/css/app.min.css'));

            function currentMode() {
                return sessionStorage.getItem('is_visited') === 'dark-mode-switch' ? 'dark' : 'light';
            }

            function applyMode(mode) {
                const isDark = mode === 'dark';

                document.documentElement.removeAttribute('dir');
                document.documentElement.setAttribute('data-bs-theme', mode);

                if (bootstrapStyle) {
                    bootstrapStyle.setAttribute('href', bootstrapCss);
                }

                if (appStyle) {
                    appStyle.setAttribute('href', appCss);
                }

                if (lightSwitch) {
                    lightSwitch.checked = !isDark;
                }

                if (darkSwitch) {
                    darkSwitch.checked = isDark;
                }

                if (toggle) {
                    toggle.setAttribute('aria-pressed', isDark ? 'true' : 'false');
                    toggle.setAttribute('title', isDark ? 'Switch to light mode' : 'Switch to dark mode');
                    toggle.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
                }

                if (icon) {
                    icon.className = isDark ? 'bx bx-sun' : 'bx bx-moon';
                }

                sessionStorage.setItem('is_visited', isDark ? 'dark-mode-switch' : 'light-mode-switch');
            }

            applyMode(currentMode());

            if (toggle) {
                toggle.addEventListener('click', function() {
                    applyMode(currentMode() === 'dark' ? 'light' : 'dark');
                });
            }
        })();
    </script>
@endpush
