<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Admin Panel')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --admin-bg: #f4f7fb;
            --admin-surface: #ffffff;
            --admin-ink: #172033;
            --admin-muted: #697386;
            --admin-line: #dfe6ef;
            --admin-primary: #1d4ed8;
            --admin-primary-dark: #163a9f;
            --admin-accent: #0f766e;
            --admin-warn: #b45309;
            --admin-danger: #b91c1c;
            --admin-sidebar: #111827;
            --admin-sidebar-soft: #1f2937;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            color: var(--admin-ink);
            background:
                linear-gradient(135deg, rgba(29, 78, 216, .08), transparent 32%),
                linear-gradient(315deg, rgba(15, 118, 110, .08), transparent 28%),
                var(--admin-bg);
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        .admin-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 270px minmax(0, 1fr);
        }

        .sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            padding: 22px 18px;
            color: #fff;
            background: linear-gradient(180deg, var(--admin-sidebar), #0b1220);
            border-right: 1px solid rgba(255, 255, 255, .08);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 4px 6px 28px;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            background: #e0f2fe;
            color: #075985;
            font-weight: 800;
            letter-spacing: 0;
        }

        .brand-title {
            margin: 0;
            font-size: 18px;
            line-height: 1.15;
            font-weight: 750;
        }

        .brand-subtitle {
            margin: 2px 0 0;
            color: #a7b1c2;
            font-size: 12px;
        }

        .sidebar-label {
            margin: 18px 8px 8px;
            color: #8fa0b8;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .08em;
            font-weight: 700;
        }

        .sidebar a,
        .sidebar button {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 44px;
            margin-bottom: 6px;
            padding: 10px 12px;
            color: #d7deea;
            text-decoration: none;
            border: 0;
            border-radius: 8px;
            background: transparent;
            font-size: 14px;
            font-weight: 650;
            text-align: left;
        }

        .sidebar a:hover,
        .sidebar button:hover,
        .sidebar .active {
            color: #ffffff;
            background: var(--admin-sidebar-soft);
        }

        .nav-icon {
            width: 26px;
            height: 26px;
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            border-radius: 7px;
            background: rgba(255, 255, 255, .08);
            font-size: 12px;
            font-weight: 800;
        }

        .admin-main {
            min-width: 0;
            padding: 24px;
        }

        .topbar {
            min-height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 16px 20px;
            margin-bottom: 24px;
            background: rgba(255, 255, 255, .82);
            border: 1px solid rgba(223, 230, 239, .9);
            border-radius: 8px;
            box-shadow: 0 18px 40px rgba(17, 24, 39, .06);
            backdrop-filter: blur(14px);
        }

        .page-kicker {
            margin: 0 0 2px;
            color: var(--admin-muted);
            font-size: 13px;
            font-weight: 700;
        }

        .page-title {
            margin: 0;
            color: var(--admin-ink);
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 0;
        }

        .admin-user {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--admin-muted);
            font-size: 14px;
            font-weight: 650;
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            color: #ffffff;
            background: var(--admin-accent);
            font-weight: 800;
        }

        .content-panel,
        .card {
            background: var(--admin-surface);
            border: 1px solid var(--admin-line);
            border-radius: 8px;
            box-shadow: 0 16px 36px rgba(17, 24, 39, .06);
        }

        .card {
            overflow: hidden;
        }

        .btn {
            border-radius: 7px;
            font-weight: 700;
        }

        .btn-primary {
            background: var(--admin-primary);
            border-color: var(--admin-primary);
        }

        .btn-primary:hover {
            background: var(--admin-primary-dark);
            border-color: var(--admin-primary-dark);
        }

        .table {
            margin-bottom: 0;
            vertical-align: middle;
        }

        .table thead th {
            color: var(--admin-muted);
            background: #f8fafc;
            border-bottom: 1px solid var(--admin-line);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .06em;
        }

        .table tbody td {
            border-color: #eef2f7;
        }

        @media (max-width: 900px) {
            .admin-shell {
                grid-template-columns: 1fr;
            }

            .sidebar {
                position: static;
                height: auto;
            }

            .admin-main {
                padding: 16px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-title {
                font-size: 24px;
            }
        }
    </style>
    @stack('styles')
</head>

<body>

<div class="admin-shell">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-mark">EC</div>
            <div>
                <h1 class="brand-title">E-Commerce</h1>
                <p class="brand-subtitle">Admin workspace</p>
            </div>
        </div>

        <div class="sidebar-label">Manage</div>

        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="nav-icon">D</span>
            Dashboard
        </a>

        <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <span class="nav-icon">C</span>
            Categories
        </a>

        <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
            <span class="nav-icon">P</span>
            Products
        </a>

        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <span class="nav-icon">U</span>
            Users
        </a>

        <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            <span class="nav-icon">O</span>
            Orders
        </a>

        <div class="sidebar-label">Session</div>
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit">
                <span class="nav-icon">L</span>
                Logout
            </button>
        </form>
    </aside>

    <main class="admin-main">
        <header class="topbar">
            <div>
                <p class="page-kicker">@yield('page_kicker', 'Admin')</p>
                <h2 class="page-title">@yield('page_title', 'Dashboard')</h2>
            </div>
            <div class="admin-user">
                <span>{{ auth()->user()->name ?? 'Admin User' }}</span>
                <span class="admin-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
            </div>
        </header>

        @yield('content')
    </main>
</div>

</body>
</html>
