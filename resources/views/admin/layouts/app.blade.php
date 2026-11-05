<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#FFFFFF">
    <title>@yield('title', 'Admin Panel') - {{ config('app.name', 'Electronics Store') }}</title>

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --admin-sidebar-width: 260px;
            --admin-primary: #2563EB;
            --admin-primary-hover: #1D4ED8;
            --admin-bg: #F8FAFC;
            --admin-card-bg: #FFFFFF;
            --admin-text: #475569;
            --admin-heading: #0F172A;
            --admin-sidebar-bg: #0F172A;
            --admin-sidebar-color: #94A3B8;
            --admin-sidebar-hover-bg: rgba(255, 255, 255, 0.06);
            --admin-sidebar-active-bg: #2563EB;
            --admin-sidebar-active-color: #FFFFFF;
            --admin-border: #E2E8F0;
            --success: #15803D;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--admin-bg);
            color: var(--admin-text);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            font-size: 0.9rem;
            letter-spacing: -0.01em;
            -webkit-font-smoothing: antialiased;
        }

        /* Sidebar Styling */
        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--admin-sidebar-width);
            overflow-y: auto;
            background: var(--admin-sidebar-bg);
            color: #fff;
            z-index: 1040;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 4px 0 24px rgba(15, 23, 42, 0.04);
            scrollbar-width: thin;
            scrollbar-color: #334155 transparent;
        }

        .admin-sidebar::-webkit-scrollbar { width: 4px; }
        .admin-sidebar::-webkit-scrollbar-thumb {
            background-color: #334155;
            border-radius: 10px;
        }

        .admin-brand {
            padding: 20px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            font-size: 1.1rem;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .admin-brand-icon {
            width: 34px;
            height: 34px;
            background: var(--admin-primary);
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.3);
        }

        .admin-main {
            margin-left: var(--admin-sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .admin-topbar {
            height: 68px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--admin-border);
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .admin-content {
            padding: 32px 28px;
            flex: 1;
        }

        .admin-nav-link {
            display: flex;
            align-items: center;
            margin: 3px 14px;
            padding: 9px 12px;
            border-radius: 8px;
            color: var(--admin-sidebar-color);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.875rem;
            transition: all 0.15s ease;
        }

        .admin-nav-link:hover {
            background: var(--admin-sidebar-hover-bg);
            color: #fff;
        }

        .admin-nav-link.active {
            background: var(--admin-sidebar-active-bg);
            color: var(--admin-sidebar-active-color);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .admin-nav-icon {
            width: 20px;
            text-align: center;
            margin-right: 10px;
            font-size: 1rem;
            opacity: 0.85;
        }

        .admin-section-label {
            margin: 20px 18px 6px;
            color: #64748B;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .admin-account {
            padding: 14px 14px 0;
            margin-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .admin-logout {
            color: #94A3B8;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 500;
            padding: 8px 12px;
            transition: all 0.15s ease;
        }

        .admin-logout:hover {
            background: #EF4444;
            border-color: #EF4444;
            color: #fff;
        }

        .admin-version {
            padding: 16px;
            text-align: center;
            color: #64748B;
            font-size: 0.75rem;
        }

        .admin-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(2px);
            z-index: 1030;
            opacity: 0;
            transition: opacity 0.25s ease;
        }

        .admin-overlay.show {
            display: block;
            opacity: 1;
        }

        /* Alerts Custom Styling */
        .alert {
            border: 1px solid transparent;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
            padding: 12px 16px;
            font-size: 0.875rem;
        }

        .alert-success {
            background-color: #F0FDF4;
            border-color: #DCFCE7;
            color: #166534;
        }

        .alert-danger {
            background-color: #FEF2F2;
            border-color: #FEE2E2;
            color: #991B1B;
        }

        @media (max-width: 991.98px) {
            .admin-sidebar { transform: translateX(-100%); }
            .admin-sidebar.show { transform: translateX(0); }
            .admin-main { margin-left: 0; }
            .admin-content { padding: 20px 16px; }
            .admin-topbar { padding: 0 16px; }
        }
    </style>

    @stack('styles')
</head>
<body>

    <div class="admin-overlay" id="adminOverlay"></div>

    @include('admin.partials.sidebar')

    <div class="admin-main">
        @include('admin.partials.navbar')

        <main class="admin-content">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
                    <svg class="bi flex-shrink-0 me-2" width="18" height="18" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                    </svg>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
                    <svg class="bi flex-shrink-0 me-2" width="18" height="18" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                        <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                    </svg>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Bootstrap 5.3.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const adminSidebar = document.getElementById('adminSidebar');
            const adminOverlay = document.getElementById('adminOverlay');
            const sidebarToggle = document.getElementById('sidebarToggle');

            function closeAdminSidebar() {
                adminSidebar.classList.remove('show');
                adminOverlay.classList.remove('show');
            }

            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function () {
                    adminSidebar.classList.toggle('show');
                    adminOverlay.classList.toggle('show');
                });
            }

            if (adminOverlay) {
                adminOverlay.addEventListener('click', closeAdminSidebar);
            }
        });
    </script>

    @stack('scripts')
</body>
</html>