<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SK - Rental Kendaraan')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #F28C28;
            --primary-hover: #E47713;
            --accent-coral: #F5817A;
            --accent-pink: #EE6A93;
            --gradient-accent: linear-gradient(135deg, #F7A04A 0%, #F5817A 55%, #EE6A93 100%);

            --background: #FFFFFF;
            --surface: #F5F6F8;

            --app-text: #202A35;
            --app-muted: #6B7280;

            --text-dark: #202A35;
            --text-muted: #6B7280;

            --border: #E5E7EB;

            --success: #16A34A;
            --danger: #DC3545;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'DM Sans', sans-serif;
            background:
                radial-gradient(620px 420px at 8% 4%, rgba(242, 140, 40, 0.10), transparent 70%),
                radial-gradient(560px 460px at 96% 38%, rgba(255, 143, 171, 0.14), transparent 70%),
                linear-gradient(180deg, #FFFAF8 0%, #F8F7FA 55%, #FFF1F5 100%);
            background-attachment: fixed;
            color: var(--text-dark);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* =========================
           NAVBAR (#202A35)
        ========================= */

        .site-header {
            position: sticky;
            top: 0;
            z-index: 100;
            width: 100%;
            background: rgba(32, 42, 53, 0.96);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 8px 24px rgba(32, 42, 53, 0.14);
        }

        .site-header::before {
            content: "";
            display: block;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, #F28C28, #F5817A, #EE6A93);
        }

        .site-header-inner {
            max-width: 1200px;
            min-height: 74px;
            padding: 12px 24px;
            margin: auto;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        /* LOGO WEBSITE */
        .site-brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .site-brand img {
            width: 50px;
            height: 50px;
            object-fit: contain;
            display: block;
            border-radius: 12px;
            background: #FFFFFF;
            padding: 4px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
            transition: transform 0.2s ease;
        }

        .site-brand:hover img {
            transform: scale(1.04);
        }

        .site-brand-label {
            display: flex;
            flex-direction: column;
            line-height: 1.15;
        }

        .site-brand-label strong {
            color: #FFFFFF;
            font-size: 16px;
            font-weight: 800;
            letter-spacing: -0.4px;
        }

        .site-brand-label strong span {
            background: linear-gradient(100deg, #F28C28 0%, #F7857F 55%, #EE6A93 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            color: var(--primary);
        }

        .site-brand-label small {
            color: #94A3B8;
            font-size: 11px;
            font-weight: 600;
            margin-top: 2px;
        }

        .site-nav {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .site-nav a {
            padding: 9px 14px;
            border-radius: 10px;
            border: 1px solid transparent;
            color: #CBD5E1;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.2s, color 0.2s, border-color 0.2s, transform 0.15s;
        }

        .site-nav a:hover {
            color: #FFFFFF;
            background: rgba(255, 255, 255, 0.08);
        }

        .site-nav a.active {
            background: linear-gradient(135deg, rgba(242, 140, 40, 0.18), rgba(238, 106, 147, 0.18));
            border-color: rgba(242, 140, 40, 0.35);
            color: #F7A04A;
        }

        .site-nav .site-register {
            background: var(--gradient-accent);
            background-size: 200% 200%;
            background-position: 0% 50%;
            color: #FFFFFF;
            padding: 10px 20px;
            border: 0;
            border-radius: 10px;
            font-weight: 700;
            box-shadow: 0 8px 20px rgba(238, 106, 147, 0.30);
            transition: background-position 0.5s ease, transform 0.15s, box-shadow 0.2s;
        }

        .site-nav .site-register:hover {
            background-position: 100% 50%;
            color: #FFFFFF;
            transform: translateY(-1px);
            box-shadow: 0 10px 24px rgba(238, 106, 147, 0.40);
        }

        .site-nav .site-register:active {
            transform: scale(0.96);
        }

        .site-nav form {
            margin: 0;
        }

        .nav-logout-btn {
            padding: 9px 16px;
            border-radius: 10px;
            border: 1px solid rgba(255, 102, 119, 0.35);
            background: rgba(220, 53, 69, 0.16);
            color: #FDA4AF;
            font-size: 13px;
            font-weight: 700;
            transition: background 0.2s, color 0.2s, border-color 0.2s, transform 0.15s;
        }

        .nav-logout-btn:hover {
            background: var(--danger);
            border-color: var(--danger);
            color: #FFFFFF;
            transform: translateY(-1px);
        }

        /* =========================
           BUTTON
        ========================= */

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;

            padding: 12px 22px;
            border: none;
            border-radius: 10px;

            background: var(--gradient-accent);
            background-size: 200% 200%;
            background-position: 0% 50%;
            color: #FFFFFF;

            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(238, 106, 147, 0.26);
            transition: background-position 0.5s ease, transform 0.2s, box-shadow 0.2s;
        }

        .btn:hover {
            background-position: 100% 50%;
            color: #FFFFFF;
            transform: translateY(-2px);
            box-shadow: 0 12px 26px rgba(238, 106, 147, 0.36);
        }

        .btn:active {
            transform: scale(0.96);
        }

        .btn.secondary {
            background: #FFFFFF;
            color: var(--text-dark);
            border: 1px solid var(--border);
            box-shadow: none;
        }

        .btn.secondary:hover {
            background: #FFF7FA;
            border-color: #F6C28E;
            color: var(--text-dark);
            box-shadow: 0 6px 16px rgba(32, 42, 53, 0.06);
        }

        button {
            font-family: inherit;
            cursor: pointer;
        }

        button.danger,
        .danger {
            background: var(--danger) !important;
            color: #FFFFFF !important;
        }

        /* =========================
           CONTENT
        ========================= */

        .site-content {
            width: 100%;
            max-width: 1200px;
            min-height: calc(100vh - 170px);
            padding: 35px 24px 60px;
            margin: auto;
        }

        /* =========================
           CARD
        ========================= */

        .card {
            padding: 24px;
            background: #FFFFFF;
            color: var(--text-dark);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(32, 42, 53, 0.05);
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(
                auto-fit,
                minmax(250px, 1fr)
            );
            gap: 22px;
        }

        .muted {
            color: var(--text-muted);
        }

        .tag {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 30px;

            background: linear-gradient(135deg, #FFF0DF, #FFD3E0);
            color: #D97706;

            font-size: 11px;
            font-weight: 700;
        }

        /* =========================
           FORM
        ========================= */

        .field {
            margin-bottom: 18px;
        }

        .field label {
            display: block;
            margin-bottom: 8px;

            color: var(--text-dark);
            font-size: 13px;
            font-weight: 700;
        }

        .field input,
        .field select,
        .field textarea {
            width: 100%;
            min-height: 45px;
            padding: 11px 13px;

            background: #FFFFFF;
            border: 1px solid var(--border);
            border-radius: 10px;

            color: var(--text-dark);
            font-family: inherit;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .field input:focus,
        .field select:focus,
        .field textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(242, 140, 40, 0.14);
        }

        /* =========================
           PRICE
        ========================= */

        .price {
            background: linear-gradient(100deg, #F28C28, #EE6A93);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            color: var(--primary);
            font-size: 22px;
            font-weight: 800;
        }

        .price small {
            -webkit-text-fill-color: var(--text-muted);
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 500;
        }

        /* =========================
           FOOTER
        ========================= */

        .site-footer {
            width: 100%;
            padding: 32px 20px;

            background: linear-gradient(180deg, #F8F7FA 0%, #FFF1F5 100%);
            border-top: 1px solid var(--border);

            color: var(--text-muted);
            text-align: center;
            font-size: 13px;
        }

        .site-footer p {
            margin: 0 0 8px;
            line-height: 1.6;
        }

        /* LOGO FOOTER */
        .footer-logo {
            width: 65px;
            height: 65px;
            object-fit: contain;
            display: block;
            margin: 0 auto 12px;
            border-radius: 14px;
        }

        /* =========================
           FOCUS & RESPONSIVE
        ========================= */

        .site-nav a:focus-visible,
        .btn:focus-visible,
        .nav-logout-btn:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
        }

        @media(max-width: 760px) {

            .site-header-inner {
                padding: 12px 16px;
                min-height: auto;
                flex-wrap: wrap;
                gap: 12px;
            }

            .site-brand img {
                width: 44px;
                height: 44px;
            }

            .site-nav {
                width: 100%;
                gap: 8px;
                flex-wrap: wrap;
            }

            .site-nav a {
                font-size: 12px;
                padding: 7px 11px;
            }

            .site-nav .site-register {
                padding: 8px 14px;
            }

            .site-content {
                padding: 25px 16px 45px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    @php
        $isLoginPage = request()->routeIs('login');
    @endphp

    @unless($isLoginPage)

        <header class="site-header">

            <div class="site-header-inner">

                <!-- LOGO NAVBAR -->
                <a href="{{ route('home') }}" class="site-brand">
                    <img src="{{ asset('images/logo_sk.jpeg') }}"
                         alt="Logo SK Rental Mobil">
                    <span class="site-brand-label">
                        <strong>SK <span>.com</span></strong>
                        <small>SewaKendaraan</small>
                    </span>
                </a>

                <nav class="site-nav">

                    <a href="{{ route('home') }}"
                       class="{{ request()->routeIs('home') ? 'active' : '' }}">
                        Beranda
                    </a>

                    <a href="{{ route('armada.index') }}"
                       class="{{ request()->routeIs('armada.*') || request()->routeIs('booking.create') ? 'active' : '' }}">
                        Daftar Kendaraan
                    </a>

                    @if(session('role') === 'customer')

                        <a href="{{ route('customer.orders') }}"
                           class="{{ request()->routeIs('customer.orders') ? 'active' : '' }}">
                            Pesanan Saya
                        </a>

                        <a href="{{ route('customer.profile') }}"
                           class="{{ request()->routeIs('customer.profile') ? 'active' : '' }}">
                            Profil Saya
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit" class="nav-logout-btn">
                                Logout
                            </button>
                        </form>

                    @elseif(session('role') === 'admin')

                        <a href="{{ route('admin.dashboard') }}">
                            Dashboard Admin
                        </a>

                    @else

                        <a href="{{ route('login') }}">
                            Masuk
                        </a>

                        <a href="{{ route('register') }}" class="site-register">
                            Daftar
                        </a>

                    @endif

                </nav>

            </div>

        </header>

    @endunless

    <main class="site-content">
        @yield('content')
    </main>

    @unless($isLoginPage)

        <footer class="site-footer">

            <!-- LOGO FOOTER -->
            <img src="{{ asset('images/logo_sk.jpeg') }}"
                 alt="Logo SK Rental Mobil"
                 class="footer-logo">

            <p>
                Solusi penyewaan kendaraan yang mudah,
                nyaman, dan terpercaya.
            </p>

            <small>
                © {{ date('Y') }} SK.
                All Rights Reserved.
            </small>

        </footer>

    @endunless

    @stack('scripts')

    @include('partials.page-loader')
    @unless($isLoginPage)
        @include('partials.ai-assistant')
    @endunless

</body>
</html>
