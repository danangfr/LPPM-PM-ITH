<!-- Sidebar -->
<style>
    :root {
        --sb-bg: #21163d;
        --sb-bg2: #352467;
        --sb-accent: #7c3aed;
        --sb-accent-2: #8b5cf6;
        --sb-text: #e5e7eb;
        --sb-text-dim: #9ca3af;
        --sb-active: #7c3aed;
    }

    .sidebar-wrapper {
        background: linear-gradient(180deg, var(--sb-bg) 0%, var(--sb-bg2) 100%);
        width: var(--sidebar-width-full, 230px);
        box-shadow: inset 0 0 0 1px rgba(124, 58, 237, 0.15);
        border-right: 1px solid rgba(124, 58, 237, 0.18);
        border-top-right-radius: 16px;
        border-bottom-right-radius: 16px;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        flex-shrink: 0;
        z-index: 1035;
        transition: margin-left .25s ease, transform .25s ease;
    }

    .sidebar.sidebar-modern {
        background: transparent;
        width: 100%;
        padding: 0.7rem 0.85rem 0.5rem;
        position: sticky;
        top: 0;
        height: 100vh;
        overflow-y: auto;
        -ms-overflow-style: none;
        scrollbar-width: none;
        box-sizing: border-box;
        border: none;
        border-radius: 0;
        box-shadow: none;
    }

    .sidebar.sidebar-modern::-webkit-scrollbar {
        width: 0;
        height: 0;
    }

    .sidebar.sidebar-modern .sidebar-brand {
        padding: .85rem .75rem;
        margin: .25rem .25rem 0.75rem;
        border-radius: 14px;
        background: radial-gradient(120% 120% at 0% 0%, rgba(124, 58, 237, .22) 0%, rgba(139, 92, 246, .18) 42%, rgba(255, 255, 255, 0.04) 100%);
        color: var(--sb-text);
        box-shadow: 0 4px 16px rgba(2, 6, 23, .25) inset, 0 6px 22px rgba(2, 6, 23, .35);
        position: relative;
    }

    .sidebar.sidebar-modern .sidebar-brand-icon {
        flex-shrink: 0;
    }

    .sidebar.sidebar-modern .sidebar-brand-text {
        font-weight: 700;
        letter-spacing: .4px;
        white-space: nowrap;
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        color: var(--sb-text);
        line-height: 1.2;
        z-index: 1;
    }

    .sidebar.sidebar-modern .sidebar-brand small {
        color: var(--sb-text-dim);
        font-weight: 500;
    }

    .sidebar.sidebar-modern .sidebar-divider {
        border-color: rgba(255, 255, 255, 0.06);
        margin: .65rem .5rem;
    }

    .sidebar.sidebar-modern .sidebar-heading {
        font-size: .72rem;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--sb-text-dim);
        padding: .25rem .75rem;
    }

    .sidebar.sidebar-modern .nav-item {
        margin: .15rem .25rem;
        width: calc(100% - .5rem);
    }

    .sidebar.sidebar-modern .nav-link {
        width: 100%;
        box-sizing: border-box;
        position: relative;
        display: flex;
        align-items: center;
        gap: .65rem;
        padding: .7rem .95rem;
        border-radius: 12px;
        color: var(--sb-text);
        background: rgba(255, 255, 255, 0.02);
        transition: all .18s ease;
        border: 1px solid transparent;
    }

    .sidebar.sidebar-modern .nav-link i {
        width: 1.25rem;
        text-align: center;
        color: var(--sb-text-dim);
    }

    .sidebar.sidebar-modern .nav-link span {
        flex: 1;
        min-width: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sidebar.sidebar-modern .nav-link:hover {
        background: rgba(124, 58, 237, 0.10);
        border-color: rgba(124, 58, 237, 0.28);
        box-shadow: 0 8px 20px rgba(124, 58, 237, .22);
        transform: translateY(-1px);
    }

    .sidebar.sidebar-modern .nav-item.active>.nav-link,
    .sidebar.sidebar-modern .nav-link.active {
        background: linear-gradient(90deg, rgba(124, 58, 237, .28) 0%, rgba(139, 92, 246, .25) 100%);
        border-color: rgba(139, 92, 246, .42);
        box-shadow: 0 10px 26px rgba(124, 58, 237, .25);
    }

    .sidebar.sidebar-modern .collapse-inner {
        background: rgba(255, 255, 255, 1) !important;
        border-radius: 12px;
        margin: .25rem .5rem .5rem;
        padding: .5rem;
        border: 1px dashed rgba(255, 255, 255, 0.07);
    }

    .sidebar.sidebar-modern .collapse-item {
        border-radius: 10px;
        padding: .5rem .65rem;
        color: var(--sb-text);
    }

    .sidebar.sidebar-modern .collapse-item:hover,
    .sidebar.sidebar-modern .collapse-item.active {
        background: rgba(255, 255, 255, 0.06);
    }

    .sidebar.sidebar-modern .collapse-item.disabled-link {
        opacity: 0.45;
        cursor: not-allowed;
    }

    .sidebar-user-link {
        background: rgba(255, 255, 255, 0.03);
        padding: .7rem .85rem;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.06);
        transition: all .18s ease;
    }

    .sidebar-user-link:hover {
        background: rgba(255, 255, 255, 0.06);
        transform: translateY(-1px);
    }

    .sidebar-avatar {
        width: 42px;
        height: 42px;
        object-fit: cover;
        box-shadow: 0 6px 18px rgba(2, 6, 23, .35);
        border: 2px solid rgba(255, 255, 255, 0.15);
    }

    .sidebar-user-text .fw-bold {
        font-size: .95rem;
    }

    .sidebar .btn.btn-light.w-100 {
        background: linear-gradient(90deg, rgba(124, 58, 237, .18) 0%, rgba(139, 92, 246, .18) 100%);
        color: var(--sb-text);
        border: 1px solid rgba(139, 92, 246, 0.25);
        border-radius: 12px;
    }

    .sidebar .btn.btn-light.w-100:hover {
        background: linear-gradient(90deg, rgba(124, 58, 237, .28) 0%, rgba(139, 92, 246, .28) 100%);
        color: #fff;
        border-color: rgba(139, 92, 246, 0.38);
        box-shadow: 0 10px 30px rgba(124, 58, 237, .28);
    }

    #sidebarToggle {
        width: 34px;
        height: 34px;
        background: rgba(255, 255, 255, 0.06);
        color: var(--sb-text);
    }

    #sidebarToggle:hover {
        background: rgba(255, 255, 255, 0.12);
    }

    .sidebar-collapse-toggle {
        position: fixed;
        top: 50%;
        left: var(--sidebar-width-full, 230px);
        transform: translate(-50%, -50%);
        width: 38px;
        height: 38px;
        border-radius: 999px;
        border: none;
        background: #fff;
        color: var(--sb-bg);
        box-shadow: 0 12px 30px rgba(2, 6, 23, .25);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        z-index: 1036;
        transition: left .25s ease, background .2s ease, color .2s ease, transform .25s ease, box-shadow .25s ease;
    }

    .sidebar-collapse-toggle:hover {
        background: #f3f4f6;
        color: var(--sb-accent);
    }

    body.sidebar-hidden .sidebar-collapse-toggle {
        left: 0.5rem;
        transform: translate(-50%, -50%);
        background: var(--sb-accent);
        color: #fff;
        box-shadow: 0 12px 30px rgba(124, 58, 237, .45);
    }

    @media (max-width: 1023.98px) {
        .sidebar.sidebar-modern {
             /* width: var(--sidebar-width-full, 280px); Removed since wrapper handles width */
        }
        
        .sidebar-wrapper {
             /* Wrapper should probably not be fixed here because app.blade handle toggle on wrapper? */
        }

        .sidebar.sidebar-modern .sidebar-brand {
            flex-direction: row;
            align-items: center;
        }

        .sidebar.sidebar-modern .sidebar-brand-icon {
            margin-bottom: 0;
            margin-right: 0.5rem !important;
        }

        .sidebar.sidebar-modern .sidebar-brand-text {
            position: absolute !important;
            transform: translateX(-50%) !important;
            left: 50% !important;
            text-align: center;
            width: auto;
            margin-top: 0;
            display: block !important;
        }

        .sidebar.sidebar-modern,
        .sidebar.sidebar-modern .nav-link,
        .sidebar.sidebar-modern .collapse-inner,
        .sidebar.sidebar-modern .collapse-item {
            text-align: left;
        }

        body:not(.sidebar-ready) .sidebar-wrapper {
            transform: translateX(-105%);
            transition: none !important;
        }
    }
</style>
<nav id="sidebar-wrapper" class="sidebar-wrapper">
<ul class="navbar-nav sidebar sidebar-dark accordion d-flex flex-column sidebar-modern" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center" href="{{ route('reviewer.dashboard') }}">
        <div class="sidebar-brand-icon">
            <img src="{{ url('Logo.png') }}" height="36">
        </div>
        <div class="sidebar-brand-text">LPPM-PM<div><small>Reviewer</small></div>
        </div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    @php
        $isReviewerDashboard = request()->routeIs('reviewer.dashboard');
        $penelitianMenuActive = request()->routeIs('penelitian-rev.*');
        $pengabdianMenuActive = request()->routeIs('pengabdian-rev.*');
    @endphp
    <li class="nav-item {{ $isReviewerDashboard ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('reviewer.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Nav Item - Penelitian -->
    <li class="nav-item {{ $penelitianMenuActive ? 'active' : '' }}">
        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapsePenelitianReviewer"
            aria-expanded="{{ $penelitianMenuActive ? 'true' : 'false' }}" aria-controls="collapsePenelitianReviewer">
            <i class="fas fa-fw fa-flask"></i>
            <span>Penelitian</span>
            <i class="fas fa-angle-down ms-auto small"></i>
        </a>
        <div id="collapsePenelitianReviewer" class="collapse {{ $penelitianMenuActive ? 'show' : '' }}"
            data-bs-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item @isroute('penelitian-rev.index')"
                    href="{{ route('penelitian-rev.index') }}">Daftar Proposal</a>
                <a class="collapse-item @isroute('penelitian-rev.revisi.index')"
                    href="{{ route('penelitian-rev.revisi.index') }}">Revisi Proposal</a>
                <a class="collapse-item @isroute('penelitian-rev.laporan-kemajuan.index')"
                    href="{{ route('penelitian-rev.laporan-kemajuan.index') }}">Laporan Kemajuan</a>
                <a class="collapse-item @isroute('penelitian-rev.laporan-akhir.index')"
                    href="{{ route('penelitian-rev.laporan-akhir.index') }}">Laporan Akhir</a>
            </div>
        </div>
    </li>

    <!-- Nav Item - Pengabdian -->
    <li class="nav-item {{ $pengabdianMenuActive ? 'active' : '' }}">
        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapsePengabdianReviewer"
            aria-expanded="{{ $pengabdianMenuActive ? 'true' : 'false' }}" aria-controls="collapsePengabdianReviewer">
            <i class="fas fa-fw fa-hands-helping"></i>
            <span>Pengabdian</span>
            <i class="fas fa-angle-down ms-auto small"></i>
        </a>
        <div id="collapsePengabdianReviewer" class="collapse {{ $pengabdianMenuActive ? 'show' : '' }}"
            data-bs-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item @isroute('pengabdian-rev.index')"
                    href="{{ route('pengabdian-rev.index') }}">Daftar Proposal</a>
                <a class="collapse-item @isroute('pengabdian-rev.revisi.index')"
                    href="{{ route('pengabdian-rev.revisi.index') }}">Revisi Proposal</a>
                <a class="collapse-item @isroute('pengabdian-rev.laporan-kemajuan.index')"
                    href="{{ route('pengabdian-rev.laporan-kemajuan.index') }}">Laporan Kemajuan</a>
                <a class="collapse-item @isroute('pengabdian-rev.laporan-akhir.index')"
                    href="{{ route('pengabdian-rev.laporan-akhir.index') }}">Laporan Akhir</a>
            </div>
        </div>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    {{-- <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div> --}}

    <!-- Sidebar Message -->
    <!--     <div class="sidebar-card d-none d-lg-flex">
        <img class="sidebar-card-illustration mb-2" src="img/undraw_rocket.svg" alt="...">
        <p class="text-center mb-2"><strong>LPPM-LPMU ITH</strong> is packed with premium features, components, and more!</p>
        <a class="btn btn-success btn-sm" href="https://startbootstrap.com/theme/sb-admin-pro">Upgrade to Pro!</a>
    </div> -->

    <!-- Current User Info as Profile Link -->
    <li class="nav-item mt-auto">
        <a class="d-flex align-items-center mb-2 text-decoration-none sidebar-user-link"
            href="{{ route('account.profile') }}">
            <img src="{{ Auth::user()->avatar_path ? Storage::url(Auth::user()->avatar_path) : url('img/undraw_profile.svg') }}"
                class="rounded-circle me-2 sidebar-avatar">
            <div class="text-white sidebar-user-text">
                <div class="fw-bold">{{ Auth::user()->name }}</div>
                <div class="small text-white-50 text-capitalize">{{ Auth::user()->role }}</div>
            </div>
        </a>
    </li>
    <li class="nav-item mt-2 mb-3">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <a class="btn btn-light w-100" href="{{ route('logout') }}"
                onclick="event.preventDefault(); this.closest('form').submit();">
                <i class="fas fa-sign-out-alt me-1"></i>
                <span>Logout</span>
            </a>
        </form>
    </li>

</ul>
</nav>
<!-- End of Sidebar -->

<button class="sidebar-collapse-toggle" id="sidebarCollapseToggle" type="button" aria-label="Sembunyikan sidebar">
    <i class="fas fa-chevron-left"></i>
</button>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('accordionSidebar');
        const desktopToggle = document.getElementById('sidebarToggle');
        const topToggle = document.getElementById('sidebarToggleTop');
        const collapseToggle = document.getElementById('sidebarCollapseToggle');
        const body = document.body;
        const breakpoint = 1024;
        const hiddenClass = 'sidebar-hidden';
        const hiddenStorageKey = 'sidebarHiddenStateReviewer';

        const resetLegacyToggle = () => {
            body.classList.remove('sidebar-toggled');
            sidebar && sidebar.classList.remove('toggled');
        };

        const getHiddenPreference = () => {
            try {
                return window.localStorage.getItem(hiddenStorageKey);
            } catch (error) {
                return null;
            }
        };

        const setHiddenPreference = (value) => {
            try {
                window.localStorage.setItem(hiddenStorageKey, value);
            } catch (error) {
                /* noop */
            }
        };

        const updateCollapseIcon = () => {
            if (!collapseToggle) return;
            const icon = collapseToggle.querySelector('i');
            if (!icon) return;
            const isHidden = body.classList.contains(hiddenClass);
            icon.classList.toggle('fa-chevron-left', !isHidden);
            icon.classList.toggle('fa-chevron-right', isHidden);
        };

        const applyHiddenPreference = () => {
            const stored = getHiddenPreference();
            const shouldHide = stored === '1' || (stored === null && window.innerWidth < breakpoint);
            body.classList.toggle(hiddenClass, shouldHide);
            updateCollapseIcon();
        };

        const toggleSidebarVisibility = () => {
            resetLegacyToggle();
            const shouldHide = !body.classList.contains(hiddenClass);
            if (shouldHide) {
                body.classList.add(hiddenClass);
            } else {
                body.classList.remove(hiddenClass);
            }
            setHiddenPreference(shouldHide ? '1' : '0');
            updateCollapseIcon();
        };

        applyHiddenPreference();
        window.addEventListener('resize', function () {
            if (getHiddenPreference() === null) {
                applyHiddenPreference();
            } else {
                updateCollapseIcon();
            }
        });

        const wireToggleButton = (btn) => {
            if (!btn) return;
            btn.addEventListener('click', function (event) {
                event.preventDefault();
                toggleSidebarVisibility();
            });
        };

        wireToggleButton(desktopToggle);
        wireToggleButton(topToggle);

        if (collapseToggle) {
            collapseToggle.addEventListener('click', function (event) {
                event.preventDefault();
                toggleSidebarVisibility();
            });
        }

        const autoHideAfterNavigate = (element) => {
            if (!element) return;
            element.addEventListener('click', function () {
                if (window.innerWidth >= breakpoint) return;
                if (body.classList.contains(hiddenClass)) return;
                toggleSidebarVisibility();
            });
        };

        const navLinks = sidebar ? sidebar.querySelectorAll('.nav-link:not([data-bs-toggle="collapse"]), .collapse-item:not(.disabled-link)') : [];
        navLinks.forEach(autoHideAfterNavigate);

        body.classList.add('sidebar-ready');
    });
</script>