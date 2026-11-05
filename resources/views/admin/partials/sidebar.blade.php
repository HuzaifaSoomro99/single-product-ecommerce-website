<aside class="admin-sidebar" id="adminSidebar">
    <a href="{{ route('admin.dashboard') }}" class="admin-brand">
        <span class="admin-brand-icon" aria-hidden="true">⚡</span>
        <span>Electronics Admin</span>
    </a>

    <div class="admin-section-label">Main Menu</div>

    <a href="{{ route('admin.dashboard') }}"
       class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
       @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>
        <span class="admin-nav-icon" aria-hidden="true">📊</span>
        <span>Dashboard</span>
    </a>

    <div class="admin-section-label">Store Management</div>

    <a href="{{ route('admin.products.index') }}"
       class="admin-nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"
       @if (request()->routeIs('admin.products.*')) aria-current="page" @endif>
        <span class="admin-nav-icon" aria-hidden="true">📦</span>
        <span>Products</span>
    </a>

    <a href="{{ route('admin.features.index') }}"
       class="admin-nav-link {{ request()->routeIs('admin.features.*') ? 'active' : '' }}"
       @if (request()->routeIs('admin.features.*')) aria-current="page" @endif>
        <span class="admin-nav-icon" aria-hidden="true">✨</span>
        <span>Product Features</span>
    </a>

    <a href="{{ route('admin.specifications.index') }}"
       class="admin-nav-link {{ request()->routeIs('admin.specifications.*') ? 'active' : '' }}"
       @if (request()->routeIs('admin.specifications.*')) aria-current="page" @endif>
        <span class="admin-nav-icon" aria-hidden="true">📋</span>
        <span>Specifications</span>
    </a>

    <a href="{{ route('admin.packages.index') }}"
       class="admin-nav-link {{ request()->routeIs('admin.packages.*') ? 'active' : '' }}"
       @if (request()->routeIs('admin.packages.*')) aria-current="page" @endif>
        <span class="admin-nav-icon" aria-hidden="true">🎁</span>
        <span>Product Packages</span>
    </a>

    <a href="{{ route('admin.reviews.index') }}"
       class="admin-nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}"
       @if (request()->routeIs('admin.reviews.*')) aria-current="page" @endif>
        <span class="admin-nav-icon" aria-hidden="true">⭐</span>
        <span>Customer Reviews</span>
    </a>

    <a href="{{ route('admin.faqs.index') }}"
       class="admin-nav-link {{ request()->routeIs('admin.faqs.*') ? 'active' : '' }}"
       @if (request()->routeIs('admin.faqs.*')) aria-current="page" @endif>
        <span class="admin-nav-icon" aria-hidden="true">❓</span>
        <span>FAQs</span>
    </a>

    <a href="{{ route('admin.trust-badges.index') }}"
       class="admin-nav-link {{ request()->routeIs('admin.trust-badges.*') ? 'active' : '' }}"
       @if (request()->routeIs('admin.trust-badges.*')) aria-current="page" @endif>
        <span class="admin-nav-icon" aria-hidden="true">🛡️</span>
        <span>Trust Badges</span>
    </a>

    <a href="{{ route('admin.orders.index') }}"
       class="admin-nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
       @if (request()->routeIs('admin.orders.*')) aria-current="page" @endif>
        <span class="admin-nav-icon" aria-hidden="true">🛒</span>
        <span>Orders</span>
    </a>

    <a href="{{ route('admin.banners.index') }}"
       class="admin-nav-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}"
       @if (request()->routeIs('admin.banners.*')) aria-current="page" @endif>
        <span class="admin-nav-icon" aria-hidden="true">🖼️</span>
        <span>Banners</span>
    </a>

    <div class="admin-section-label">Landing Page Content</div>

    <a href="{{ route('admin.landing-sections.index') }}"
       class="admin-nav-link {{ request()->routeIs('admin.landing-sections.*') ? 'active' : '' }}"
       @if (request()->routeIs('admin.landing-sections.*')) aria-current="page" @endif>
        <span class="admin-nav-icon" aria-hidden="true">📑</span>
        <span>Page Sections</span>
    </a>

    <a href="{{ route('admin.site-settings.index') }}"
       class="admin-nav-link {{ request()->routeIs('admin.site-settings.*') ? 'active' : '' }}"
       @if (request()->routeIs('admin.site-settings.*')) aria-current="page" @endif>
        <span class="admin-nav-icon" aria-hidden="true">⚙️</span>
        <span>Site Settings</span>
    </a>

    <a href="{{ route('admin.translations.index') }}"
       class="admin-nav-link {{ request()->routeIs('admin.translations.*') ? 'active' : '' }}"
       @if (request()->routeIs('admin.translations.*')) aria-current="page" @endif>
        <span class="admin-nav-icon" aria-hidden="true">🌐</span>
        <span>Translations</span>
    </a>

    <div class="admin-account">
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit"
                    class="btn admin-logout w-100 d-flex align-items-center justify-content-center gap-2">
                <svg width="16" height="16" fill="none" stroke="currentColor"
                     stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M10 17l5-5-5-5m5 5H3m9-9h5a3 3 0 013 3v12a3 3 0 01-3 3h-5"/>
                </svg>
                Logout
            </button>
        </form>
    </div>

    <div class="admin-version">
        Electronics Admin · v1.0
    </div>
</aside>