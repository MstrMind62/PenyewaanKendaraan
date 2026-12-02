<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Portal Supir') | SK Rental Mobil</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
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
            --muted-light: #9CA3AF;

            --navy: #202A35;
            --navy-deep: #18202A;

            --blue: #2563EB;
            --amber: #D97706;
            --green: #16A34A;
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
            margin: 0;
            min-height: 100vh;
            background:
                radial-gradient(620px 420px at 8% 4%, rgba(242, 140, 40, 0.13), transparent 70%),
                radial-gradient(560px 460px at 96% 38%, rgba(255, 143, 171, 0.20), transparent 70%),
                radial-gradient(640px 460px at 20% 96%, rgba(255, 143, 171, 0.14), transparent 70%),
                linear-gradient(180deg, #FFFAF8 0%, #F8F7FA 55%, #FFF1F5 100%);
            background-attachment: fixed;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            line-height: 1.55;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input, select {
            font: inherit;
        }

        button, a, input, select {
            transition: all .18s ease;
        }

        button {
            cursor: pointer;
        }

        .app-shell {
            min-height: 100vh;
        }

        /* =========================
           SIDEBAR (#202A35 selaras navbar app.blade.php)
        ========================= */

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 254px;
            padding: 24px 18px;
            background:
                radial-gradient(300px 220px at 100% 0%, rgba(242, 140, 40, 0.16), transparent 70%),
                radial-gradient(240px 200px at 0% 100%, rgba(238, 106, 147, 0.12), transparent 70%),
                linear-gradient(180deg, #242F3B 0%, #202A35 55%, #18202A 100%);
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            flex-direction: column;
            z-index: 20;
            overflow: hidden;
        }

        .sidebar::before {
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
        }

        .brand-mark {
            width: 46px;
            height: 46px;
            min-width: 46px;
            border-radius: 12px;
            background: #FFFFFF url('{{ asset('images/logo_sk.jpeg') }}') center / contain no-repeat;
            display: block;
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.22);
            font-size: 0;
        }

        .brand-name {
            display: block;
            font: 800 16px 'DM Sans', sans-serif;
            letter-spacing: -0.4px;
            color: #FFFFFF;
        }

        .brand-sub {
            display: block;
            font-size: 10px;
            font-weight: 700;
            background: linear-gradient(100deg, #F7A04A 0%, #EE6A93 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            color: #F7A04A;
            letter-spacing: 1.1px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .nav-label {
            padding: 10px 12px 8px;
            color: #94A3B8;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .sidebar nav {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 13px;
            border: 1px solid transparent;
            border-radius: 11px;
            color: #CBD5E1;
            font-weight: 600;
        }

        .nav-link .nav-icon {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #FFFFFF;
        }

        .nav-link.active {
            background: linear-gradient(135deg, rgba(242, 140, 40, 0.22), rgba(238, 106, 147, 0.20));
            border-color: rgba(242, 140, 40, 0.38);
            color: #F7A04A;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 14px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .driver-mini {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            margin: 0 0 10px;
            border: 1px solid rgba(255, 255, 255, 0.10);
            border-radius: 13px;
            background: rgba(255, 255, 255, 0.06);
        }

        .avatar {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 12px;
            background: var(--gradient-accent);
            color: #FFFFFF;
            font-weight: 800;
            box-shadow: 0 4px 12px rgba(238, 106, 147, 0.28);
        }

        .driver-mini-name {
            font-weight: 700;
            font-size: 13px;
            color: #FFFFFF;
        }

        .driver-mini-role {
            font-size: 11px;
            color: #94A3B8;
        }

        .sidebar-logout {
            width: 100%;
            background: rgba(220, 53, 69, 0.14);
            border: 1px solid rgba(255, 102, 119, 0.30);
            color: #FDA4AF;
            text-align: left;
        }

        .sidebar-logout:hover {
            background: #DC3545;
            border-color: #DC3545;
            color: #FFFFFF;
        }

        /* =========================
           MAIN CONTENT & TOPBAR
        ========================= */

        .main {
            margin-left: 254px;
            min-height: 100vh;
        }

        .topbar {
            height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 0 34px;
            border-bottom: 1px solid var(--line);
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(14px);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .crumb {
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
        }

        .top-title {
            font: 800 17px 'DM Sans', sans-serif;
            color: var(--text);
            letter-spacing: -0.3px;
        }

        .top-user {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .top-user .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #FFF0DF, #FFD6E2);
            color: #D97706;
            border: 1px solid #FFE0C2;
            box-shadow: none;
        }

        .top-user strong {
            color: var(--text);
            font-size: 13px;
        }

        .page {
            max-width: 1400px;
            margin: 0 auto;
            padding: 30px 34px 48px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 13px;
            border-radius: 30px;
            background: linear-gradient(135deg, #FFF0DF, #FFD3E0);
            color: #D97706;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .page-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 24px;
        }

        .page-heading h1 {
            font: 800 clamp(24px, 3vw, 32px) 'DM Sans', sans-serif;
            letter-spacing: -1px;
            margin: 10px 0 6px;
            color: var(--text);
        }

        .page-heading p {
            margin: 0;
            color: var(--muted);
            max-width: 650px;
        }

        /* =========================
           BUTTONS (selaras home.blade.php)
        ========================= */

        .btn {
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 11px 16px;
            background: #FFFFFF;
            color: var(--text);
            font-weight: 700;
        }

        .btn:hover {
            transform: translateY(-2px);
            border-color: var(--line-warm);
            background: #FFF7FA;
            box-shadow: 0 8px 20px rgba(32, 42, 53, 0.08);
        }

        .btn:active {
            transform: scale(0.96);
        }

        .btn-primary {
            background: var(--gradient-accent);
            background-size: 200% 200%;
            background-position: 0% 50%;
            color: #FFFFFF;
            border: 0;
            box-shadow: 0 8px 20px rgba(238, 106, 147, 0.30);
            transition: background-position 0.5s ease, transform 0.15s, box-shadow 0.2s;
        }

        .btn-primary:hover {
            background-position: 100% 50%;
            color: #FFFFFF;
            box-shadow: 0 12px 26px rgba(238, 106, 147, 0.40);
        }

        .btn-quiet {
            background: linear-gradient(135deg, #FFF0DF, #FFDCE6);
            border-color: transparent;
            color: #D97706;
        }

        .btn-quiet:hover {
            background: linear-gradient(135deg, #F7A04A, #F5817A 60%, #EE6A93);
            border-color: transparent;
            color: #FFFFFF;
        }

        .btn-danger {
            color: #BE123C;
            border-color: #FECDD3;
            background: #FFF1F5;
        }

        .btn-danger:hover {
            background: #DC3545;
            border-color: #DC3545;
            color: #FFFFFF;
        }

        .btn-small {
            padding: 8px 12px;
            font-size: 12px;
            border-radius: 9px;
        }

        /* =========================
           CARDS
        ========================= */

        .card {
            background: #FFFFFF;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            padding: 22px;
            min-width: 0;
            color: var(--text);
            box-shadow: 0 6px 20px rgba(32, 42, 53, 0.05);
        }

        .card-title-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 17px;
        }

        .card h2, .card h3 {
            font: 800 17px 'DM Sans', sans-serif;
            margin: 0;
            color: var(--text);
        }

        .muted {
            color: var(--muted);
        }

        .small {
            font-size: 12px;
        }

        /* =========================
           STATISTICS
        ========================= */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
            padding: 20px;
            transition: transform 0.2s, border-color 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            border-color: var(--line-warm);
            background: linear-gradient(135deg, #FFFFFF, #FFF5F8);
            box-shadow: 0 12px 26px rgba(32, 42, 53, 0.08);
        }

        .stat-card:after {
            content: '';
            position: absolute;
            width: 110px;
            height: 110px;
            right: -45px;
            top: -50px;
            border-radius: 50%;
            background: var(--glow, #F28C28);
            opacity: .12;
            filter: blur(4px);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #FFF0DF, #FFD6E2);
            color: #F28C28;
            font-size: 18px;
        }

        .stat-number {
            font: 800 32px 'DM Sans', sans-serif;
            letter-spacing: -1px;
            margin: 12px 0 4px;
            background: linear-gradient(100deg, #202A35 0%, #2B3745 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: var(--text);
        }

        .stat-foot {
            font-size: 12px;
            color: var(--muted);
        }

        /* =========================
           WELCOME BANNER (selaras hero home.blade.php)
        ========================= */

        .welcome-banner {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 22px;
            min-height: 184px;
            padding: 32px 36px;
            margin-bottom: 22px;
            border: 1px solid #FFD3E0;
            border-radius: 22px;
            background:
                radial-gradient(420px 260px at 100% 0%, rgba(255, 143, 171, 0.22), transparent 70%),
                linear-gradient(160deg, #FFF8F4 0%, #FFE6EE 100%);
            box-shadow: 0 14px 34px rgba(32, 42, 53, 0.08);
        }

        .welcome-banner::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            background: url('/images/sparxie_bg.jpg') center / cover no-repeat;
            opacity: 0.16;
            pointer-events: none;
        }

        .welcome-banner::after {
            content: '✦';
            position: absolute;
            right: 10%;
            top: -50px;
            font-size: 210px;
            color: rgba(242, 140, 40, 0.10);
            pointer-events: none;
        }

        .welcome-banner h2 {
            font: 800 clamp(24px, 3vw, 32px) 'DM Sans', sans-serif;
            letter-spacing: -0.9px;
            margin: 12px 0 8px;
            color: var(--text);
        }

        .welcome-banner p {
            color: var(--muted);
            margin: 0;
            max-width: 560px;
            line-height: 1.7;
        }

        .welcome-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            z-index: 1;
            flex-shrink: 0;
        }

        /* =========================
           TABLE
        ========================= */

        .table-card {
            padding: 0;
            overflow: hidden;
        }

        .table-card .card-title-row {
            padding: 22px 24px 16px;
            margin: 0;
        }

        .table-tools {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .searchbox {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 13px;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: #FFFFFF;
            color: var(--muted);
            min-width: 240px;
        }

        .searchbox:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(242, 140, 40, 0.14);
        }

        .searchbox input {
            width: 100%;
            min-width: 0;
            background: transparent;
            border: 0;
            outline: 0;
            color: var(--text);
        }

        .searchbox input::placeholder {
            color: var(--muted-light);
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            white-space: nowrap;
        }

        thead {
            background: linear-gradient(180deg, #F8F7FA 0%, #FFF5F8 100%);
        }

        th {
            font-size: 11px;
            letter-spacing: .6px;
            text-transform: uppercase;
            color: var(--muted);
            font-weight: 800;
            text-align: left;
            padding: 14px 20px;
            border-top: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
        }

        td {
            padding: 15px 20px;
            border-bottom: 1px solid var(--line);
            color: var(--text);
            font-size: 13px;
        }

        tbody tr:hover {
            background: #FFF9FB;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        .order-id {
            font-weight: 800;
            color: var(--text);
        }

        .sub-cell {
            font-size: 12px;
            color: var(--muted);
            margin-top: 3px;
        }

        .vehicle-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .vehicle-thumb {
            width: 44px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #FFF0DF, #FFDCE6);
            display: grid;
            place-items: center;
            font-size: 19px;
            border: 1px solid #FFE0C2;
        }

        /* =========================
           STATUS PILLS
        ========================= */

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 11px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            border: 1px solid transparent;
        }

        .status:before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .status-pending {
            background: #FFF0DF;
            color: #D97706;
            border-color: #F6C28E;
        }

        .status-progress {
            background: #EFF6FF;
            color: #1D4ED8;
            border-color: #BFDBFE;
        }

        .status-done {
            background: #ECFDF5;
            color: #047857;
            border-color: #A7F3D0;
        }

        .status-other {
            background: #F3F4F6;
            color: #4B5563;
            border-color: #E5E7EB;
        }

        .empty-state {
            text-align: center;
            padding: 48px 20px;
            color: var(--muted);
        }

        .empty-icon {
            font-size: 34px;
            margin-bottom: 8px;
        }

        /* =========================
           ALERTS
        ========================= */

        .alert {
            padding: 13px 16px;
            border: 1px solid #A7F3D0;
            background: #ECFDF5;
            color: #047857;
            border-radius: 12px;
            margin-bottom: 18px;
            font-weight: 600;
        }

        .alert-error {
            border-color: #FECDD3;
            background: #FFF1F5;
            color: #BE123C;
        }

        /* =========================
           CONTENT GRID & INFO LIST
        ========================= */

        .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.1fr) minmax(300px, .9fr);
            gap: 18px;
        }

        .info-list {
            display: grid;
            gap: 0;
        }

        .info-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;
            padding: 13px 0;
            border-bottom: 1px solid var(--line);
        }

        .info-row:last-child {
            border-bottom: 0;
        }

        .info-label {
            color: var(--muted);
            font-size: 13px;
        }

        .info-value {
            text-align: right;
            font-weight: 700;
            color: var(--text);
            overflow-wrap: anywhere;
        }

        .section-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #D97706;
            font-weight: 800;
            margin-bottom: 8px;
        }

        /* =========================
           PROGRESS TRACK
        ========================= */

        .progress-track {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin: 22px 0;
        }

        .progress-step {
            position: relative;
            text-align: center;
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
        }

        .progress-step:before {
            content: '';
            display: block;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: 2px solid var(--line);
            background: #FFFFFF;
            margin: 0 auto 9px;
            position: relative;
            z-index: 1;
        }

        .progress-step:after {
            content: '';
            height: 3px;
            position: absolute;
            top: 14px;
            left: calc(50% + 18px);
            width: calc(100% - 28px);
            background: var(--line);
        }

        .progress-step:last-child:after {
            display: none;
        }

        .progress-step.done {
            color: var(--text);
            font-weight: 700;
        }

        .progress-step.done:before {
            background: var(--gradient-accent);
            border-color: #F28C28;
            box-shadow: 0 0 0 4px rgba(242, 140, 40, 0.16);
        }

        .progress-step.done:after {
            background: linear-gradient(90deg, #F7A04A, #EE6A93);
        }

        /* =========================
           FORM CONTROLS
        ========================= */

        .form-control {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 12px 14px;
            background: #FFFFFF;
            color: var(--text);
            outline: 0;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(242, 140, 40, 0.14);
        }

        .form-label {
            display: block;
            margin: 16px 0 8px;
            color: var(--text);
            font-size: 13px;
            font-weight: 700;
        }

        /* =========================================
           LOGIN SUPIR (selaras home.blade.php)
        ========================================= */

        .login-page {
            min-height: 100vh;
            width: 100%;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            color: #202A35;
        }

        .login-visual {
            position: relative;
            isolation: isolate;
            min-height: 100vh;
            padding: 52px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            background:
                radial-gradient(420px 260px at 100% 0%, rgba(255, 143, 171, 0.20), transparent 70%),
                linear-gradient(160deg, #FFF8F4 0%, #FFF0F4 100%);
            border-right: 1px solid var(--line);
        }

        .login-visual::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            background: url('/images/sparxie_bg.jpg') center / cover no-repeat;
            opacity: 0.24;
            pointer-events: none;
        }

        .login-visual::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            background: linear-gradient(160deg, rgba(255, 250, 248, 0.72) 0%, rgba(255, 241, 245, 0.78) 100%);
            pointer-events: none;
        }

        .login-visual > * {
            position: relative;
            z-index: 1;
        }

        .login-visual .brand {
            padding: 0;
            margin-bottom: 20px;
        }

        .login-visual .brand-name {
            color: #202A35;
        }

        .login-brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            width: fit-content;
            margin-bottom: 20px;
        }

        .login-brand .brand-mark {
            width: 48px;
            height: 48px;
            min-width: 48px;
            border: 1px solid var(--line);
            box-shadow: 0 4px 12px rgba(32, 42, 53, 0.08);
        }

        .login-brand-name {
            font: 800 18px 'DM Sans', sans-serif;
            color: #202A35;
        }

        .login-brand-sub {
            display: block;
            color: #6B7280;
            font-size: 11px;
            font-weight: 600;
        }

        .login-copy {
            max-width: 540px;
            margin-bottom: 20px;
        }

        .login-copy h1 {
            font: 800 clamp(34px, 4.4vw, 50px) 'DM Sans', sans-serif;
            line-height: 1.12;
            letter-spacing: -1.6px;
            margin: 18px 0 16px;
            color: #202A35;
        }

        .login-copy p {
            color: #6B7280;
            max-width: 430px;
            font-size: 15px;
            line-height: 1.8;
        }

        .login-features {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            color: #202A35;
            font-size: 13px;
            font-weight: 600;
        }

        .login-feature {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.85);
            border: 1px solid var(--line);
        }

        .login-feature span:first-child {
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            background: linear-gradient(135deg, #FFF0DF, #FFD6E2);
            color: #F28C28;
        }

        .login-form-wrap {
            display: grid;
            place-items: center;
            padding: 40px 25px;
            background: #FFFFFF;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 36px;
            border: 1px solid var(--line);
            border-radius: 22px;
            background: #FFFFFF;
            color: #202A35;
            box-shadow: 0 18px 42px rgba(32, 42, 53, 0.08);
        }

        .login-card h2 {
            font: 800 28px 'DM Sans', sans-serif;
            letter-spacing: -0.8px;
            margin: 12px 0 6px;
            color: #202A35;
        }

        .login-card .login-intro {
            color: #6B7280;
            margin: 0 0 22px;
        }

        .login-card .brand {
            padding: 0 0 16px;
        }

        .login-card .brand-name {
            color: #202A35;
        }

        .login-card .btn {
            width: 100%;
            margin-top: 22px;
            padding: 14px;
        }

        .back-home {
            display: block;
            text-align: center;
            color: #6B7280;
            font-size: 13px;
            font-weight: 600;
            margin-top: 20px;
        }

        .back-home:hover {
            color: #F28C28;
        }

        .footer-note {
            margin-top: 18px;
            color: #9CA3AF;
            font-size: 12px;
            text-align: center;
        }

        /* =========================
           CLICK EFFECTS & FOCUS
        ========================= */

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

        .nav-link:focus-visible,
        .btn:focus-visible,
        .form-control:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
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

        @media(max-width: 1100px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .page {
                padding: 25px 22px;
            }

            .topbar {
                padding: 0 22px;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }

            .sidebar {
                width: 226px;
            }

            .main {
                margin-left: 226px;
            }
        }

        @media(max-width: 760px) {
            .sidebar {
                position: static;
                width: auto;
                height: auto;
                padding: 14px 16px;
                border-right: 0;
                border-bottom: 1px solid rgba(255, 255, 255, 0.08);
                gap: 12px;
            }

            .sidebar .brand {
                padding: 4px 0 0;
            }

            .sidebar .nav-label,
            .driver-mini {
                display: none;
            }

            .sidebar nav {
                flex-direction: row;
                flex-wrap: wrap;
                gap: 8px;
            }

            .sidebar nav .nav-link {
                padding: 8px 12px;
                font-size: 13px;
            }

            .sidebar-bottom {
                margin-top: 0;
                padding-top: 0;
                border-top: 0;
            }

            .sidebar-logout {
                padding: 8px 12px;
                font-size: 12px;
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                height: 64px;
                padding: 0 16px;
            }

            .page {
                padding: 22px 16px 34px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .stats-grid {
                gap: 10px;
            }

            .stat-card {
                padding: 16px;
            }

            .stat-number {
                font-size: 26px;
            }

            .welcome-banner {
                padding: 24px 20px;
                align-items: flex-start;
                flex-direction: column;
            }

            .table-card .card-title-row {
                align-items: flex-start;
                flex-direction: column;
            }

            .table-tools,
            .searchbox {
                width: 100%;
                min-width: 0;
            }

            .login-page {
                grid-template-columns: 1fr;
            }

            .login-visual {
                display: none;
            }

            .login-form-wrap {
                min-height: 100vh;
                padding: 25px 18px;
            }

            .login-card {
                padding: 30px 22px;
            }

            .info-row {
                gap: 12px;
            }

            .info-value {
                max-width: 62%;
            }
        }

        @media(max-width: 420px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .stat-top {
                font-size: 11px;
            }

            .card {
                padding: 16px;
            }

            .top-user .user-text {
                display: none;
            }

            .page-heading h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

@php($isLogin = request()->routeIs('supir.login'))

@if($isLogin)

    @yield('content')

@else

<div class="app-shell">

    <aside class="sidebar">

        <a class="brand" href="{{ route('supir.dashboard') }}">
            <span class="brand-mark"></span>
            <span>
                <span class="brand-name">SK.com</span>
                <span class="brand-sub">Driver Portal</span>
            </span>
        </a>

        <div class="nav-label">Menu utama</div>

        <nav>
            <a class="nav-link {{ request()->routeIs('supir.dashboard') ? 'active' : '' }}" href="{{ route('supir.dashboard') }}">
                <span class="nav-icon">▦</span>
                Dashboard
            </a>

            <a class="nav-link {{ request()->routeIs('supir.tugas*') ? 'active' : '' }}" href="{{ route('supir.tugas') }}">
                <span class="nav-icon">▤</span>
                Tugas perjalanan
            </a>

            <a class="nav-link" href="{{ route('home') }}">
                <span class="nav-icon">↗</span>
                Beranda website
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="driver-mini">
                <div class="avatar">
                    {{ strtoupper(substr(session('user_name', 'S'), 0, 1)) }}
                </div>

                <div>
                    <div class="driver-mini-name">
                        {{ session('user_name', 'Supir') }}
                    </div>

                    <div class="driver-mini-role">
                        Supir terdaftar
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('supir.logout') }}">
                @csrf

                <button type="submit" class="nav-link sidebar-logout">
                    <span class="nav-icon">↪</span>
                    Keluar akun
                </button>
            </form>
        </div>

    </aside>

    <main class="main">

        <header class="topbar">
            <div>
                <div class="crumb">SK / Portal Supir</div>
                <div class="top-title">
                    @yield('topbar-title', 'Ringkasan aktivitas')
                </div>
            </div>

            <div class="top-user">
                <div class="avatar">
                    {{ strtoupper(substr(session('user_name', 'S'), 0, 1)) }}
                </div>

                <div class="user-text">
                    <strong>{{ session('user_name', 'Supir') }}</strong>
                    <div class="muted small">Portal Supir</div>
                </div>
            </div>
        </header>

        <div class="page">

            @if(session('success'))
                <div class="alert">
                    ✓ &nbsp;{{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            @yield('content')

        </div>

    </main>

</div>

@endif

    <div style="--loader-gradient: linear-gradient(90deg, #14b8a6, #60a5fa); --loader-backdrop: rgba(7, 9, 13, 0.72); --loader-card-bg: #0e1219; --loader-card-border: #202936; --loader-track: #1e293b; --loader-accent: #14b8a6; --loader-accent-2: #60a5fa; --loader-text: #f4f7fb;">
        @include('partials.page-loader')
    </div>

<script>
    (function () {
        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        document.addEventListener('click', function (e) {
            var el = e.target.closest('.btn');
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
</body>
</html>
