<header class="admin-topbar">
    <div class="d-flex align-items-center gap-3 min-w-0">
        <button
            type="button"
            id="sidebarToggle"
            class="btn btn-light border d-lg-none d-inline-flex align-items-center justify-content-center p-2"
            style="width: 38px; height: 38px; border-radius: 8px;"
            aria-label="Open navigation"
            aria-controls="adminSidebar"
            aria-expanded="false"
        >
            <svg width="18" height="18" fill="none" stroke="currentColor"
                 stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <div class="min-w-0">
            <h1 class="h6 mb-0 fw-bold" style="color: var(--admin-heading);">
                @yield('page-heading', 'Dashboard')
            </h1>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2 gap-sm-3 flex-shrink-0">
        <div class="text-end d-none d-sm-block">
            <div class="fw-semibold" style="color: var(--admin-heading); font-size: 0.875rem;">
                {{ auth()->user()->name ?? 'Administrator' }}
            </div>
            <div class="text-muted" style="font-size: 0.72rem;">
                Administrator
            </div>
        </div>

        <div
            class="admin-user-avatar rounded-circle d-flex align-items-center justify-content-center fw-semibold"
            aria-label="Administrator profile"
            title="{{ auth()->user()->name ?? 'Admin' }}"
        >
            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
        </div>
    </div>
</header>

<style>
    .admin-user-avatar {
        width: 38px;
        height: 38px;
        color: #fff;
        background: var(--admin-primary);
        border: 2px solid #DBEAFE;
        font-size: 0.9rem;
    }

    @media (max-width: 575.98px) {
        .admin-user-avatar { width: 34px; height: 34px; font-size: 0.8rem; }
    }
</style>