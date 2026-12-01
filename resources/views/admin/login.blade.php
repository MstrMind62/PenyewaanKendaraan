@extends('layouts.admin')

@section('title', 'Login Admin')

@push('styles')
<style>
    /* Override dark theme defaults from layouts.admin so admin login matches home.blade.php */
    :root {
        color-scheme: light;
    }

    html,
    body {
        min-height: 100vh;
        background: transparent;
        color: #202A35;
        font-family: 'DM Sans', sans-serif;
    }

    .admin-login-page {
        position: relative;
        isolation: isolate;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 36px 24px;
    }

    /* Ambient gradient backdrop matching home.blade.php */
    .admin-login-page::before {
        content: "";
        position: fixed;
        inset: 0;
        z-index: -1;
        pointer-events: none;
        background:
            radial-gradient(620px 420px at 8% 4%, rgba(242, 140, 40, 0.13), transparent 70%),
            radial-gradient(560px 460px at 96% 38%, rgba(255, 143, 171, 0.20), transparent 70%),
            radial-gradient(640px 460px at 20% 96%, rgba(255, 143, 171, 0.14), transparent 70%),
            linear-gradient(180deg, #FFFAF8 0%, #F8F7FA 55%, #FFF1F5 100%);
    }

    .admin-login-shell {
        width: 100%;
        max-width: 1080px;
        display: grid;
        grid-template-columns: 1.08fr 0.92fr;
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 18px 42px rgba(32, 42, 53, 0.10);
        animation: shell-in 0.55s cubic-bezier(0.2, 0.8, 0.2, 1) both;
    }

    /* ==============================
       LEFT STORY PANEL (Hero style)
    ============================== */
    .login-story {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        padding: 46px 48px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 32px;
        background:
            radial-gradient(420px 260px at 100% 0%, rgba(255, 143, 171, 0.18), transparent 70%),
            linear-gradient(160deg, #FFF8F4 0%, #FFF0F4 100%);
        border-right: 1px solid #E5E7EB;
    }

    /* Subtle remie_bg.jpg layer just like .hero-section::before in home.blade.php */
    .login-story::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: -1;
        background: url('/images/remie_bg.jpg') center / cover no-repeat;
        opacity: 0.24;
        pointer-events: none;
    }

    .login-story::after {
        content: "";
        position: absolute;
        inset: 0;
        z-index: -1;
        background: linear-gradient(160deg, rgba(255, 250, 248, 0.72) 0%, rgba(255, 241, 245, 0.78) 100%);
        pointer-events: none;
    }

    .login-brand {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        align-self: flex-start;
        color: #202A35;
        font-size: 18px;
        font-weight: 800;
        letter-spacing: -0.5px;
    }

    .login-brand img {
        width: 48px;
        height: 48px;
        object-fit: contain;
        border-radius: 12px;
        background: #FFFFFF;
        padding: 4px;
        border: 1px solid #E5E7EB;
        box-shadow: 0 4px 12px rgba(32, 42, 53, 0.08);
    }

    .login-brand-text span {
        color: #F28C28;
    }

    .login-brand-text small {
        display: block;
        color: #6B7280;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0;
        margin-top: 2px;
    }

    .story-copy {
        position: relative;
        z-index: 1;
    }

    .hero-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        border-radius: 30px;
        background: linear-gradient(135deg, #FFF0DF, #FFD3E0);
        color: #D97706;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.3px;
    }

    .hero-label .spark {
        display: inline-block;
        animation: spin-slow 6s linear infinite;
    }

    .story-copy h1 {
        margin: 20px 0 14px;
        font-size: clamp(30px, 3.6vw, 42px);
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -1.4px;
        color: #202A35;
    }

    .story-copy h1 span {
        background: linear-gradient(100deg, #F28C28 0%, #F7857F 50%, #EE6A93 100%);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        color: #F28C28;
    }

    .story-copy p {
        max-width: 430px;
        margin: 0 0 24px;
        color: #6B7280;
        font-size: 14px;
        line-height: 1.75;
    }

    /* Mini highlight cards matching .benefit-item in home.blade.php */
    .story-highlights {
        display: grid;
        gap: 10px;
    }

    .story-highlight-item {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 12px 15px;
        background: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(8px);
        border: 1px solid #E5E7EB;
        border-radius: 14px;
        transition: transform 0.2s, border-color 0.2s, box-shadow 0.2s;
    }

    .story-highlight-item:hover {
        border-color: #F6C28E;
        background: linear-gradient(135deg, #FFFFFF, #FFF5F8);
        box-shadow: 0 8px 20px rgba(32, 42, 53, 0.06);
        transform: translateY(-1px);
    }

    .highlight-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: linear-gradient(135deg, #FFF0DF, #FFD6E2);
        color: #F28C28;
        font-size: 19px;
    }

    .story-highlight-item strong {
        display: block;
        color: #202A35;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 2px;
    }

    .story-highlight-item span {
        display: block;
        color: #6B7280;
        font-size: 12px;
        line-height: 1.4;
    }

    .story-foot {
        color: #6B7280;
        font-size: 12px;
        font-weight: 500;
    }

    /* ==============================
       RIGHT FORM PANEL
    ============================== */
    .login-panel {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 46px 44px;
        background: #FFFFFF;
    }

    .login-card {
        width: 100%;
        max-width: 380px;
    }

    .login-symbol {
        width: 54px;
        height: 54px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: linear-gradient(135deg, #FFF0DF, #FFD6E2);
        color: #F28C28;
        font-size: 24px;
        font-weight: 800;
        margin-bottom: 22px;
        border: 1px solid #FFE0C2;
    }

    .login-card h2 {
        margin: 0 0 8px;
        color: #202A35;
        font-size: 28px;
        font-weight: 800;
        letter-spacing: -0.7px;
    }

    .login-card .intro {
        margin: 0 0 26px;
        color: #6B7280;
        font-size: 14px;
        line-height: 1.65;
    }

    .login-alert {
        padding: 12px 14px;
        margin-bottom: 18px;
        border-radius: 10px;
        font-size: 13px;
        line-height: 1.5;
        font-weight: 500;
    }

    .login-alert.error {
        background: #FFF1F5;
        border: 1px solid #FECDD3;
        color: #BE123C;
    }

    .login-alert.success {
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #047857;
    }

    .admin-login-page .field {
        display: block;
        margin-bottom: 18px;
        gap: 0;
    }

    .admin-login-page .field label {
        display: block;
        margin-bottom: 8px;
        color: #202A35;
        font-size: 13px;
        font-weight: 700;
    }

    .input-wrap {
        position: relative;
    }

    .admin-login-page .field input {
        width: 100%;
        min-height: 46px;
        padding: 11px 14px;
        border: 1px solid #E5E7EB;
        border-radius: 10px;
        background: #FFFFFF;
        color: #202A35;
        font-family: inherit;
        font-size: 14px;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .admin-login-page .field input::placeholder {
        color: #9CA3AF;
    }

    .admin-login-page .field input:focus {
        border-color: #F28C28;
        box-shadow: 0 0 0 3px rgba(242, 140, 40, 0.14);
    }

    .admin-login-page .field input.password-field {
        padding-right: 92px;
    }

    .toggle-pw {
        position: absolute;
        top: 50%;
        right: 12px;
        transform: translateY(-50%);
        border: 0;
        background: #FFF0DF;
        color: #D97706;
        padding: 5px 10px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.2s, color 0.2s;
    }

    .toggle-pw:hover {
        background: #F28C28;
        color: #FFFFFF;
    }

    /* Gradient CTA Button matching home.blade.php */
    .login-submit {
        position: relative;
        overflow: hidden;
        width: 100%;
        min-height: 48px;
        margin-top: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 13px 22px;
        border: 0;
        border-radius: 10px;
        background: linear-gradient(135deg, #F7A04A 0%, #F5817A 55%, #EE6A93 100%);
        background-size: 200% 200%;
        background-position: 0% 50%;
        color: #FFFFFF;
        font-family: inherit;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 8px 20px rgba(238, 106, 147, 0.30);
        transition: background-position 0.5s ease, transform 0.15s, box-shadow 0.2s;
    }

    .login-submit:hover {
        background-position: 100% 50%;
        box-shadow: 0 12px 26px rgba(238, 106, 147, 0.40);
        transform: translateY(-2px);
    }

    .login-submit:active {
        transform: scale(0.97);
    }

    .login-links {
        margin-top: 24px;
        padding-top: 18px;
        border-top: 1px solid #E5E7EB;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .login-back {
        color: #6B7280;
        font-size: 13px;
        font-weight: 600;
        transition: color 0.2s;
    }

    .login-back:hover {
        color: #F28C28;
    }

    .login-role-note {
        color: #D97706;
        background: #FFF0DF;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    /* Ripple & spark effects matching home.blade.php */
    .ripple {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.55);
        transform: scale(0);
        pointer-events: none;
        animation: ripple 0.6s ease-out forwards;
    }

    .click-spark {
        position: fixed;
        z-index: 9999;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #F28C28;
        pointer-events: none;
        animation: spark 0.6s ease-out forwards;
    }

    @keyframes shell-in {
        from { opacity: 0; transform: translateY(16px); }
        to { opacity: 1; transform: none; }
    }

    @keyframes spin-slow {
        to { transform: rotate(360deg); }
    }

    @keyframes ripple {
        to { transform: scale(4); opacity: 0; }
    }

    @keyframes spark {
        to { transform: translate(var(--dx), var(--dy)) scale(0); opacity: 0; }
    }

    .toggle-pw:focus-visible,
    .login-submit:focus-visible,
    .login-back:focus-visible {
        outline: 2px solid #F28C28;
        outline-offset: 2px;
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation: none !important;
            transition: none !important;
        }
    }

    @media (max-width: 900px) {
        .admin-login-shell {
            grid-template-columns: 1fr;
            max-width: 540px;
        }

        .login-story {
            padding: 32px 28px;
            border-right: 0;
            border-bottom: 1px solid #E5E7EB;
            gap: 22px;
        }

        .story-highlights,
        .story-foot {
            display: none;
        }

        .login-panel {
            padding: 34px 28px;
        }
    }

    @media (max-width: 540px) {
        .admin-login-page {
            padding: 18px 14px;
        }

        .login-story {
            padding: 26px 22px;
        }

        .login-panel {
            padding: 28px 22px;
        }

        .login-card h2 {
            font-size: 24px;
        }
    }
</style>
@endpush

@section('content')
<div class="admin-login-page">
    <div class="admin-login-shell">
        {{-- Bagian Kiri: Visual & Info selaras dengan hero home.blade.php --}}
        <section class="login-story">
            <a href="{{ route('home') }}" class="login-brand">
                <img src="{{ asset('images/logo_sk.jpeg') }}" alt="Logo SK Rental Kendaraan">
                <div class="login-brand-text">
                    SK <span>Rental</span>
                    <small>SewaKendaraan Indonesia</small>
                </div>
            </a>

            <div class="story-copy">
                <span class="hero-label">
                    <span class="spark">✦</span> ADMIN CONTROL CENTER
                </span>

                <h1>
                    Kelola Perjalanan,<br>
                    <span>Dalam Satu Tempat.</span>
                </h1>

                <p>
                    Pusat kendali operasional untuk mengelola armada kendaraan,
                    jadwal supir, dan pemesanan pelanggan dengan lebih teratur.
                </p>

                <div class="story-highlights">
                    <div class="story-highlight-item">
                        <div class="highlight-icon">🚘</div>
                        <div>
                            <strong>Manajemen Armada</strong>
                            <span>Atur ketersediaan unit, harga sewa, dan stok kendaraan.</span>
                        </div>
                    </div>

                    <div class="story-highlight-item">
                        <div class="highlight-icon">🛡️</div>
                        <div>
                            <strong>Kontrol Pesanan & Supir</strong>
                            <span>Pantau transaksi masuk dan penugasan supir secara real-time.</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="story-foot">
                © {{ date('Y') }} SK Rental Kendaraan · Administrator Area
            </div>
        </section>

        {{-- Bagian Kanan: Form Login Admin --}}
        <section class="login-panel">
            <div class="login-card">
                <div class="login-symbol" aria-hidden="true">🔐</div>

                <h2>Selamat Datang</h2>
                <p class="intro">
                    Masuk menggunakan akun administrator untuk mengelola layanan rental.
                </p>

                @if (session('role') === 'customer')
                    <div class="login-error">
                        Kamu tidak memiliki akses admin. Silakan masuk menggunakan akun Administrator.
                    </div>
                @endif

                @if ($errors->any())
                    <div class="login-alert error">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                @if (session('success'))
                    <div class="login-alert success">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.store') }}">
                    @csrf

                    <div class="field">
                        <label for="email">Email Admin</label>
                        <div class="input-wrap">
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                placeholder="admin@domain.com"
                                autocomplete="username"
                                required
                                autofocus
                            >
                        </div>
                    </div>

                    <div class="field">
                        <label for="password">Password</label>
                        <div class="input-wrap">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                class="password-field"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                            >
                            <button
                                type="button"
                                class="toggle-pw"
                                id="togglePassword"
                                aria-label="Tampilkan atau sembunyikan password"
                            >
                                Lihat
                            </button>
                        </div>
                    </div>

                    <button class="login-submit" type="submit">
                        Masuk ke Dashboard
                        <span aria-hidden="true">→</span>
                    </button>
                </form>

                <div class="login-links">
                    <a class="login-back" href="{{ route('home') }}">
                        ← Kembali ke website utama
                    </a>
                    <span class="login-role-note">Area Admin</span>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        // Toggle visibility password
        var password = document.getElementById('password');
        var toggle = document.getElementById('togglePassword');
        if (password && toggle) {
            toggle.addEventListener('click', function () {
                var isHidden = password.type === 'password';
                password.type = isHidden ? 'text' : 'password';
                toggle.textContent = isHidden ? 'Sembunyikan' : 'Lihat';
            });
        }

        // Efek ripple + percikan klik selaras dengan home.blade.php
        document.addEventListener('click', function (e) {
            var el = e.target.closest('.login-submit');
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

            for (var i = 0; i < 6; i++) {
                var s = document.createElement('span');
                var angle = (Math.PI * 2 * i) / 6;
                s.className = 'click-spark';
                s.style.left = e.clientX + 'px';
                s.style.top = e.clientY + 'px';
                s.style.setProperty('--dx', Math.cos(angle) * 28 + 'px');
                s.style.setProperty('--dy', Math.sin(angle) * 28 + 'px');
                document.body.appendChild(s);
                setTimeout((function (n) { return function () { n.remove(); }; })(s), 650);
            }
        });
    })();
</script>
@endpush
