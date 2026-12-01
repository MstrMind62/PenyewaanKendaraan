<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — SewaKendaraan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >
    <style>
        :root {
            color-scheme: light;
            --primary: #F28C28;
            --primary-hover: #E47713;
            --accent-coral: #F5817A;
            --accent-pink: #EE6A93;
            --gradient-accent: linear-gradient(135deg, #F7A04A 0%, #F5817A 55%, #EE6A93 100%);

            --bg: #FFFAF8;
            --panel: #FFFFFF;
            --panel2: #FFF7FA;
            --line: #E5E7EB;
            --line-warm: #F6C28E;

            --text: #202A35;
            --muted: #6B7280;
            --navy: #202A35;
            --navy-deep: #18202A;

            --red: #BE123C;
            --radius: 16px;
        }

        * {
            box-sizing: border-box;
        }

        html {
            min-height: 100%;
            scroll-behavior: smooth;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background:
                radial-gradient(620px 420px at 8% 4%, rgba(242, 140, 40, 0.13), transparent 70%),
                radial-gradient(560px 460px at 96% 38%, rgba(255, 143, 171, 0.20), transparent 70%),
                radial-gradient(640px 460px at 20% 96%, rgba(255, 143, 171, 0.14), transparent 70%),
                linear-gradient(180deg, #FFFAF8 0%, #F8F7FA 55%, #FFF1F5 100%);
            background-attachment: fixed;
            color: var(--text);
            font: 14px/1.55 'DM Sans', sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        .admin-shell {
            min-height: 100vh;
        }

        /* =========================
           SIDEBAR (#202A35 selaras navbar & supir)
        ========================= */

        .admin-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 20;
            display: flex;
            width: 254px;
            flex-direction: column;
            padding: 24px 18px;
            background:
                radial-gradient(300px 220px at 100% 0%, rgba(242, 140, 40, 0.16), transparent 70%),
                radial-gradient(240px 200px at 0% 100%, rgba(238, 106, 147, 0.12), transparent 70%),
                linear-gradient(180deg, #242F3B 0%, #202A35 55%, #18202A 100%);
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            overflow: hidden;
        }

        .admin-sidebar::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #F28C28, #F5817A, #EE6A93);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 4px 8px 24px;
            font: 800 17px 'DM Sans', sans-serif;
            letter-spacing: -0.4px;
            color: #FFFFFF;
        }

        .brand-mark {
            display: block;
            width: 46px;
            height: 46px;
            min-width: 46px;
            border-radius: 12px;
            background: #FFFFFF url('{{ asset('images/logo_sk.jpeg') }}') center / contain no-repeat;
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.22);
            font-size: 0;
        }

        .brand-name {
            display: block;
            color: #FFFFFF;
            line-height: 1.15;
        }

        .brand-name span {
            background: linear-gradient(100deg, #F7A04A 0%, #EE6A93 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            color: var(--primary);
        }

        .brand-sub {
            display: block;
            margin-top: 2px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.1px;
            text-transform: uppercase;
            color: #94A3B8;
        }

        .side-label {
            padding: 10px 12px 8px;
            color: #94A3B8;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .side-nav {
            display: grid;
            gap: 4px;
        }

        .side-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 13px;
            border: 1px solid transparent;
            border-radius: 11px;
            color: #CBD5E1;
            font-weight: 600;
            transition: background 0.18s, color 0.18s, border-color 0.18s;
        }

        .side-nav a:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #FFFFFF;
        }

        .side-nav a.active {
            border-color: rgba(242, 140, 40, 0.38);
            background: linear-gradient(135deg, rgba(242, 140, 40, 0.22), rgba(238, 106, 147, 0.20));
            color: #F7A04A;
        }

        .nav-icon {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        .side-bottom {
            margin-top: auto;
            padding: 14px 4px 0;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .admin-mini {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            margin: 0 0 10px;
            border: 1px solid rgba(255, 255, 255, 0.10);
            border-radius: 13px;
            background: rgba(255, 255, 255, 0.06);
        }

        .admin-mini .avatar {
            width: 36px;
            height: 36px;
            border-radius: 11px;
            background: var(--gradient-accent);
            color: #FFFFFF;
            box-shadow: 0 4px 12px rgba(238, 106, 147, 0.28);
        }

        .admin-mini-name {
            font-weight: 700;
            font-size: 13px;
            color: #FFFFFF;
        }

        .admin-mini-role {
            font-size: 11px;
            color: #94A3B8;
        }

        .logout-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 13px;
            border: 1px solid rgba(255, 102, 119, 0.30);
            border-radius: 11px;
            background: rgba(220, 53, 69, 0.14);
            color: #FDA4AF;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.18s, color 0.18s, border-color 0.18s;
        }

        .logout-btn:hover {
            border-color: #DC3545;
            background: #DC3545;
            color: #FFFFFF;
        }

        /* =========================
           MAIN & TOPBAR
        ========================= */

        .admin-main {
            min-height: 100vh;
            margin-left: 254px;
        }

        .admin-topbar {
            position: sticky;
            top: 0;
            z-index: 10;
            display: flex;
            height: 76px;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 0 34px;
            border-bottom: 1px solid var(--line);
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(14px);
        }

        .top-crumb {
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
        }

        .top-title {
            font: 800 17px 'DM Sans', sans-serif;
            color: var(--text);
            letter-spacing: -0.3px;
        }

        .admin-user {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text);
            font-size: 13px;
            font-weight: 700;
        }

        .avatar {
            display: grid;
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            place-items: center;
            border-radius: 50%;
            background: linear-gradient(135deg, #FFF0DF, #FFD6E2);
            color: #D97706;
            border: 1px solid #FFE0C2;
            font-weight: 800;
        }

        .admin-content {
            max-width: 1440px;
            margin: 0 auto;
            padding: 30px 34px 48px;
        }

        /* =========================
           ALERTS
        ========================= */

        .flash {
            margin-bottom: 18px;
            padding: 13px 16px;
            border: 1px solid #A7F3D0;
            border-radius: 12px;
            background: #ECFDF5;
            color: #047857;
            font-weight: 600;
        }

        .flash.error,
        .errors {
            margin: 0 0 18px;
            padding: 13px 16px;
            border: 1px solid #FECDD3;
            border-radius: 12px;
            background: #FFF1F5;
            color: #BE123C;
            font-weight: 600;
        }

        /* =========================
           SHARED ELEMENTS
        ========================= */

        .page-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .page-heading h1 {
            margin: 0;
            font: 800 clamp(24px, 3vw, 32px) 'DM Sans', sans-serif;
            letter-spacing: -1px;
            color: var(--text);
        }

        .page-heading p {
            margin: 6px 0 0;
            color: var(--muted);
            line-height: 1.6;
        }

        .panel,
        .card {
            margin-bottom: 20px;
            padding: 24px;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: #FFFFFF;
            color: var(--text);
            box-shadow: 0 6px 20px rgba(32, 42, 53, 0.05);
        }

        .panel h2,
        .card h2 {
            margin: 0 0 17px;
            font: 800 17px 'DM Sans', sans-serif;
            color: var(--text);
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .field {
            display: flex;
            min-width: 0;
            flex-direction: column;
            gap: 7px;
        }

        .field label {
            color: var(--text);
            font-size: 13px;
            font-weight: 700;
        }

        .field input,
        .field select,
        .field textarea {
            width: 100%;
            min-height: 44px;
            padding: 11px 13px;
            border: 1px solid var(--line);
            border-radius: 10px;
            outline: none;
            background: #FFFFFF;
            color: var(--text);
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .field input:focus,
        .field select:focus,
        .field textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(242, 140, 40, 0.14);
        }

        .btn,
        button.btn {
            position: relative;
            overflow: hidden;
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 18px;
            border: 0;
            border-radius: 10px;
            background: var(--gradient-accent);
            background-size: 200% 200%;
            background-position: 0% 50%;
            color: #FFFFFF;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(238, 106, 147, 0.28);
            transition: background-position 0.5s ease, transform 0.15s, box-shadow 0.2s;
        }

        .btn:hover,
        button.btn:hover {
            background-position: 100% 50%;
            color: #FFFFFF;
            transform: translateY(-2px);
            box-shadow: 0 12px 26px rgba(238, 106, 147, 0.38);
        }

        .btn:active,
        button.btn:active {
            transform: scale(0.96);
        }

        .btn-secondary {
            border: 1px solid var(--line);
            background: #FFFFFF;
            color: var(--text);
            box-shadow: none;
        }

        .btn-secondary:hover {
            background: #FFF7FA;
            border-color: var(--line-warm);
            color: var(--text);
            box-shadow: 0 6px 16px rgba(32, 42, 53, 0.06);
        }

        .btn-danger,
        .danger {
            border: 1px solid #FECDD3 !important;
            background: #FFF1F5 !important;
            color: #BE123C !important;
            box-shadow: none !important;
        }

        .btn-danger:hover,
        .danger:hover {
            background: #DC3545 !important;
            border-color: #DC3545 !important;
            color: #FFFFFF !important;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 18px;
        }

        .table-wrap {
            overflow-x: auto;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: #FFFFFF;
            box-shadow: 0 6px 20px rgba(32, 42, 53, 0.05);
        }

        table {
            width: 100%;
            min-width: 700px;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--line);
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: linear-gradient(180deg, #F8F7FA 0%, #FFF5F8 100%);
            color: var(--muted);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }

        td {
            color: var(--text);
            font-size: 13px;
        }

        tbody tr:hover {
            background: #FFF9FB;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        .table-wrap button {
            padding: 8px 12px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
        }

        .muted {
            color: var(--muted);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 999px;
            background: linear-gradient(135deg, #FFF0DF, #FFD3E0);
            color: #D97706;
            font-size: 11px;
            font-weight: 700;
        }

        .empty-state {
            padding: 32px 20px;
            color: var(--muted);
            text-align: center;
        }

        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.55);
            transform: scale(0);
            pointer-events: none;
            animation: ripple 0.6s ease-out forwards;
        }

        @keyframes ripple {
            to { transform: scale(4); opacity: 0; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation: none !important;
                transition: none !important;
            }
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 1020px) {
            .admin-sidebar {
                width: 226px;
            }

            .admin-main {
                margin-left: 226px;
            }

            .admin-topbar {
                padding: 0 22px;
            }

            .admin-content {
                padding: 24px 22px 36px;
            }
        }

        @media (max-width: 760px) {
            .admin-sidebar {
                position: static;
                width: auto;
                height: auto;
                padding: 14px 16px;
                border-right: 0;
                border-bottom: 1px solid rgba(255, 255, 255, 0.08);
                gap: 12px;
            }

            .brand {
                padding: 4px 0 0;
            }

            .side-label,
            .admin-mini {
                display: none;
            }

            .side-nav {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
            }

            .side-nav a {
                padding: 8px 12px;
                font-size: 13px;
            }

            .side-bottom {
                margin-top: 0;
                padding: 0;
                border-top: 0;
            }

            .logout-btn {
                width: auto;
                padding: 8px 12px;
                font-size: 12px;
            }

            .admin-main {
                margin-left: 0;
            }

            .admin-topbar {
                height: 64px;
                padding: 0 16px;
            }

            .admin-content {
                padding: 22px 16px 34px;
            }

            .grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .admin-user .user-name {
                display: none;
            }

            .panel,
            .card {
                padding: 16px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    @if (request()->routeIs('admin.login'))
        @yield('content')
    @else
        <div class="admin-shell">
            <aside class="admin-sidebar">
                <a class="brand" href="{{ route('admin.dashboard') }}">
                    <span class="brand-mark"></span>
                    <span>
                        <span class="brand-name">SK <span>Rental</span></span>
                        <span class="brand-sub">Admin Portal</span>
                    </span>
                </a>

                <div class="side-label">Workspace</div>

                <nav class="side-nav">
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                    >
                        <span class="nav-icon">▦</span>
                        <span class="nav-text">Dashboard</span>
                    </a>
                    <a
                        href="{{ route('admin.armada') }}"
                        class="{{ request()->routeIs('admin.armada*') ? 'active' : '' }}"
                    >
                        <span class="nav-icon">▣</span>
                        <span class="nav-text">Kelola Armada</span>
                    </a>
                    <a
                        href="{{ route('admin.sopir') }}"
                        class="{{ request()->routeIs('admin.sopir*') ? 'active' : '' }}"
                    >
                        <span class="nav-icon">♙</span>
                        <span class="nav-text">Kelola Supir</span>
                    </a>
                    <a
                        href="{{ route('admin.laporan') }}"
                        class="{{ request()->routeIs('admin.laporan*') ? 'active' : '' }}"
                    >
                        <span class="nav-icon">▤</span>
                        <span class="nav-text">Laporan Penjualan</span>
                    </a>
                    <a href="{{ route('home') }}">
                        <span class="nav-icon">↗</span>
                        <span class="nav-text">Lihat Website</span>
                    </a>
                </nav>

                <div class="side-bottom">
                    <div class="admin-mini">
                        <span class="avatar">
                            {{ strtoupper(substr(session('user_name', 'A'), 0, 1)) }}
                        </span>
                        <div>
                            <div class="admin-mini-name">
                                {{ session('user_name', 'Administrator') }}
                            </div>
                            <div class="admin-mini-role">
                                Administrator
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="logout-btn" type="submit">
                            <span>↪</span>
                            <span class="logout-text">Keluar dari Admin</span>
                        </button>
                    </form>
                </div>
            </aside>

            <main class="admin-main">
                <header class="admin-topbar">
                    <div>
                        <div class="top-crumb">SK / Portal Admin</div>
                        <div class="top-title">@yield('page-heading', 'Dashboard Admin')</div>
                    </div>

                    <div class="admin-user">
                        <span class="avatar">
                            {{ strtoupper(substr(session('user_name', 'A'), 0, 1)) }}
                        </span>
                        <span class="user-name">
                            {{ session('user_name', 'Administrator') }}
                        </span>
                    </div>
                </header>

                <section class="admin-content">
                    @if (session('success'))
                        <div class="flash">✓ &nbsp;{{ session('success') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="errors">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    @yield('content')
                </section>
            </main>
        </div>
    @endif

    <script>
        (function () {
            var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            document.addEventListener('click', function (e) {
                var el = e.target.closest('.btn, .save-btn, .order-filter');
                if (!el || reduce) return;

                var rect = el.getBoundingClientRect();
                var size = Math.max(rect.width, rect.height);
                var r = document.createElement('span');
                r.className = 'ripple';
                r.style.width = r.style.height = size + 'px';
                r.style.left = (e.clientX - rect.left - size / 2) + 'px';
                r.style.top = (e.clientY - rect.top - size / 2) + 'px';
                el.appendChild(r);
                setTimeout(function () { r.remove(); }, 650);
            });
        })();
    </script>

    @stack('scripts')

    <div style="--loader-gradient: linear-gradient(90deg, #48dfc5, #60a5fa); --loader-backdrop: rgba(8, 11, 16, 0.72); --loader-card-bg: #101720; --loader-card-border: rgba(255,255,255,0.10); --loader-track: #1e293b; --loader-accent: #48dfc5; --loader-accent-2: #60a5fa; --loader-text: #f3f6fa;">
        @include('partials.page-loader')
    </div>
</body>
</html>
