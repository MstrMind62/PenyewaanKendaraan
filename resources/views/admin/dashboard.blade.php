@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-heading', 'Dashboard Admin')

@push('styles')
<style>
    :root {
        --dash-bg: #080b12;
        --dash-panel: #111b27;
        --dash-panel-2: #142330;
        --dash-teal: #42d6c5;
        --dash-red: #8b2935;
        --dash-text: #f4f7fb;
        --dash-muted: #a2adbb;
        --dash-border: rgba(255,255,255,.09);
    }

    .admin-dashboard {
        color: #202A35;
        font-family: 'DM Sans', sans-serif;
    }

    .admin-dashboard * {
        box-sizing: border-box;
    }

    .admin-dashboard .muted {
        color: #6B7280;
    }

    /* =========================
       HERO / WELCOME BANNER
       (selaras hero home.blade.php & welcome-banner Supir)
    ========================= */
    .admin-dashboard .dashboard-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        padding: 34px 36px;
        margin-bottom: 24px;
        border: 1px solid #FFD3E0;
        border-radius: 22px;
        background:
            radial-gradient(420px 260px at 100% 0%, rgba(255, 143, 171, 0.22), transparent 70%),
            linear-gradient(160deg, #FFF8F4 0%, #FFE6EE 100%);
        box-shadow: 0 14px 34px rgba(32, 42, 53, 0.08);
    }

    .admin-dashboard .dashboard-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: -1;
        background: url('/images/sparxie_bg.jpg') center / cover no-repeat;
        opacity: 0.16;
        pointer-events: none;
    }

    .admin-dashboard .dashboard-hero::after {
        content: "✦";
        position: absolute;
        right: 6%;
        top: -55px;
        font-size: 210px;
        color: rgba(242, 140, 40, 0.10);
        pointer-events: none;
    }

    .admin-dashboard .eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 14px;
        margin-bottom: 14px;
        border-radius: 30px;
        background: linear-gradient(135deg, #FFF0DF, #FFD3E0);
        color: #D97706;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.6px;
        text-transform: uppercase;
    }

    .admin-dashboard .eyebrow .spark {
        display: inline-block;
        animation: spin-slow 6s linear infinite;
    }

    @keyframes spin-slow {
        to { transform: rotate(360deg); }
    }

    .admin-dashboard .dashboard-hero h1 {
        margin: 0 0 10px;
        font-size: clamp(28px, 4vw, 38px);
        line-height: 1.15;
        font-weight: 800;
        letter-spacing: -1.2px;
        color: #202A35;
    }

    .admin-dashboard .dashboard-hero h1 span {
        background: linear-gradient(100deg, #F28C28 0%, #F7857F 50%, #EE6A93 100%);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        color: #F28C28;
    }

    .admin-dashboard .dashboard-hero p {
        max-width: 650px;
        margin: 0;
        color: #6B7280;
        font-size: 14px;
        line-height: 1.75;
    }

    .admin-dashboard .hero-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 18px;
        margin-top: 24px;
        padding-top: 18px;
        border-top: 1px solid rgba(217, 119, 6, 0.14);
    }

    .admin-dashboard .hero-note {
        color: #6B7280;
        font-size: 13px;
    }

    .admin-dashboard .hero-note strong {
        color: #D97706;
    }

    .admin-dashboard .actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .admin-dashboard .btn {
        position: relative;
        overflow: hidden;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        min-height: 42px;
        padding: 11px 18px;
        border: 0;
        border-radius: 10px;
        background: linear-gradient(135deg, #F7A04A 0%, #F5817A 55%, #EE6A93 100%);
        background-size: 200% 200%;
        background-position: 0% 50%;
        color: #FFFFFF;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 8px 20px rgba(238, 106, 147, 0.28);
        transition: background-position 0.5s ease, transform 0.15s, box-shadow 0.2s;
        cursor: pointer;
    }

    .admin-dashboard .btn:hover {
        background-position: 100% 50%;
        transform: translateY(-2px);
        box-shadow: 0 12px 26px rgba(238, 106, 147, 0.38);
    }

    .admin-dashboard .btn:active {
        transform: scale(0.96);
    }

    .admin-dashboard .btn.secondary {
        border: 1px solid #E5E7EB;
        background: #FFFFFF;
        color: #202A35;
        box-shadow: 0 4px 12px rgba(32, 42, 53, 0.05);
    }

    .admin-dashboard .btn.secondary:hover {
        border-color: #F6C28E;
        background: #FFF7FA;
        color: #D97706;
        box-shadow: 0 8px 18px rgba(32, 42, 53, 0.08);
    }

    /* =========================
       SECTION HEADING
    ========================= */
    .admin-dashboard .section-heading {
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        margin: 28px 0 15px;
    }

    .admin-dashboard .section-heading h2 {
        margin: 0;
        font-size: 20px;
        font-weight: 800;
        letter-spacing: -0.4px;
        color: #202A35;
    }

    .admin-dashboard .section-heading p {
        margin: 4px 0 0;
        color: #6B7280;
        font-size: 13px;
    }

    /* =========================
       STATS GRID
    ========================= */
    .admin-dashboard .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .admin-dashboard .stat-card {
        position: relative;
        overflow: hidden;
        min-width: 0;
        padding: 20px;
        border: 1px solid #E5E7EB;
        border-radius: 16px;
        background: #FFFFFF;
        box-shadow: 0 6px 20px rgba(32, 42, 53, 0.05);
        transition: transform 0.2s, border-color 0.2s, box-shadow 0.2s, background 0.2s;
    }

    .admin-dashboard .stat-card:hover {
        transform: translateY(-3px);
        border-color: #F6C28E;
        background: linear-gradient(135deg, #FFFFFF, #FFF5F8);
        box-shadow: 0 12px 26px rgba(32, 42, 53, 0.08);
    }

    .admin-dashboard .stat-card::after {
        position: absolute;
        right: -35px;
        top: -40px;
        width: 100px;
        height: 100px;
        content: '';
        border-radius: 50%;
        background: rgba(242, 140, 40, 0.08);
        pointer-events: none;
    }

    .admin-dashboard .stat-card.red::after {
        background: rgba(238, 106, 147, 0.09);
    }

    .admin-dashboard .stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .admin-dashboard .stat-label {
        color: #6B7280;
        font-size: 12px;
        font-weight: 700;
    }

    .admin-dashboard .stat-icon {
        display: grid;
        place-items: center;
        flex-shrink: 0;
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: linear-gradient(135deg, #FFF0DF, #FFD6E2);
        color: #F28C28;
        font-size: 18px;
    }

    .admin-dashboard .stat-card.red .stat-icon {
        background: #FFF1F5;
        border: 1px solid #FECDD3;
        color: #BE123C;
    }

    .admin-dashboard .stat-number {
        margin-top: 14px;
        font-size: clamp(27px, 3vw, 34px);
        line-height: 1.15;
        font-weight: 800;
        letter-spacing: -1px;
        color: #202A35;
        overflow-wrap: anywhere;
    }

    .admin-dashboard .stat-foot {
        margin-top: 6px;
        color: #6B7280;
        font-size: 12px;
    }

    /* =========================
       CONTENT CARDS
    ========================= */
    .admin-dashboard .content-card {
        min-width: 0;
        overflow: hidden;
        border: 1px solid #E5E7EB;
        border-radius: 16px;
        background: #FFFFFF;
        box-shadow: 0 6px 20px rgba(32, 42, 53, 0.05);
    }

    .admin-dashboard .card-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding: 20px 24px;
        border-bottom: 1px solid #E5E7EB;
    }

    .admin-dashboard .card-heading h3 {
        margin: 0;
        font-size: 17px;
        font-weight: 800;
        color: #202A35;
    }

    .admin-dashboard .card-heading p {
        margin: 4px 0 0;
        color: #6B7280;
        font-size: 13px;
    }

    .admin-dashboard .badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 12px;
        border-radius: 999px;
        background: linear-gradient(135deg, #FFF0DF, #FFD3E0);
        color: #D97706;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .admin-dashboard .badge.red {
        border: 1px solid #FECDD3;
        background: #FFF1F5;
        color: #BE123C;
    }

    /* =========================
       FILTER CHIPS & TABLE
    ========================= */
    .admin-dashboard .order-filters {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        padding: 16px 24px;
        border-bottom: 1px solid #E5E7EB;
        background: #FFFAF8;
    }

    .admin-dashboard .order-filter {
        position: relative;
        overflow: hidden;
        padding: 9px 16px;
        border: 1px solid #E5E7EB;
        border-radius: 30px;
        background: #FFFFFF;
        color: #6B7280;
        font: inherit;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: none;
        min-height: auto;
        transition: background 0.2s, color 0.2s, border-color 0.2s, transform 0.15s;
    }

    .admin-dashboard .order-filter:hover {
        border-color: #F6C28E;
        color: #D97706;
        background: #FFFFFF;
        transform: none;
        box-shadow: none;
    }

    .admin-dashboard .order-filter.active {
        background: linear-gradient(135deg, #F7A04A, #F5817A 60%, #EE6A93);
        border-color: transparent;
        color: #FFFFFF;
        box-shadow: 0 6px 16px rgba(238, 106, 147, 0.25);
    }

    .admin-dashboard .table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 0;
        border-radius: 0;
        box-shadow: none;
    }

    .admin-dashboard table {
        width: 100%;
        min-width: 930px;
        border-collapse: collapse;
        text-align: left;
    }

    .admin-dashboard th {
        padding: 14px 18px;
        background: linear-gradient(180deg, #F8F7FA 0%, #FFF5F8 100%);
        color: #6B7280;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        white-space: nowrap;
        border-bottom: 1px solid #E5E7EB;
    }

    .admin-dashboard td {
        padding: 16px 18px;
        border-bottom: 1px solid #E5E7EB;
        color: #202A35;
        font-size: 13px;
        vertical-align: top;
    }

    .admin-dashboard tbody tr:hover {
        background: #FFF9FB;
    }

    .admin-dashboard tbody tr:last-child td {
        border-bottom: 0;
    }

    .admin-dashboard .order-id {
        color: #D97706;
        font-weight: 800;
        white-space: nowrap;
    }

    .admin-dashboard .person-name {
        font-weight: 700;
        color: #202A35;
    }

    .admin-dashboard .subtext {
        display: block;
        margin-top: 4px;
        color: #6B7280;
        font-size: 12px;
    }

    .admin-dashboard .total-price {
        background: linear-gradient(100deg, #F28C28, #EE6A93);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        color: #F28C28;
        font-weight: 800;
        white-space: nowrap;
    }

    .admin-dashboard .field {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 185px;
    }

    .admin-dashboard select {
        width: 100%;
        min-height: 38px;
        padding: 8px 12px;
        border: 1px solid #E5E7EB;
        border-radius: 9px;
        outline: none;
        background: #FFFFFF;
        color: #202A35;
        font-size: 12px;
        font-weight: 600;
    }

    .admin-dashboard select:focus {
        border-color: #F28C28;
        box-shadow: 0 0 0 3px rgba(242, 140, 40, 0.14);
    }

    .admin-dashboard .save-btn {
        position: relative;
        overflow: hidden;
        min-height: 36px;
        padding: 8px 14px;
        border: 0;
        border-radius: 9px;
        background: linear-gradient(135deg, #F7A04A 0%, #F5817A 55%, #EE6A93 100%);
        background-size: 200% 200%;
        background-position: 0% 50%;
        color: #FFFFFF;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 6px 14px rgba(238, 106, 147, 0.24);
        transition: background-position 0.4s ease, transform 0.15s;
    }

    .admin-dashboard .save-btn:hover {
        background-position: 100% 50%;
        transform: translateY(-1px);
    }

    .admin-dashboard .empty-state {
        padding: 40px 20px;
        text-align: center;
        color: #6B7280;
    }

    .admin-dashboard .empty-state .empty-icon {
        margin-bottom: 10px;
        font-size: 30px;
    }

    /* =========================
       KALENDER JADWAL SOPIR
    ========================= */
    .admin-dashboard .driver-calendar-card {
        margin: 24px 0;
        overflow: hidden;
    }

    .admin-dashboard .driver-calendar {
        background: #FFFFFF;
        color: #202A35;
        padding: 20px 24px 24px;
    }

    .admin-dashboard .driver-calendar-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .admin-dashboard .driver-calendar-title {
        margin: 0;
        color: #202A35;
        font-size: 20px;
        font-weight: 800;
        letter-spacing: -0.4px;
    }

    .admin-dashboard .driver-calendar-nav {
        display: flex;
        gap: 8px;
    }

    .admin-dashboard .driver-calendar-nav button {
        width: 36px;
        height: 36px;
        border: 1px solid #FFE0C2;
        border-radius: 10px;
        background: #FFF0DF;
        color: #D97706;
        font-size: 22px;
        font-weight: 700;
        line-height: 1;
        cursor: pointer;
        padding: 0;
        transition: background 0.18s ease, color 0.18s ease, border-color 0.18s ease;
    }

    .admin-dashboard .driver-calendar-nav button:hover {
        background: #F28C28;
        border-color: #F28C28;
        color: #FFFFFF;
    }

    .admin-dashboard .driver-calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 8px;
    }

    .admin-dashboard .driver-calendar-weekday {
        text-align: center;
        color: #6B7280;
        font-size: 12px;
        font-weight: 700;
        padding: 4px 0 8px;
    }

    .admin-dashboard .driver-calendar-day {
        min-height: 76px;
        border: 1px solid #E5E7EB;
        border-radius: 11px;
        padding: 8px;
        background: #FFFAF8;
        overflow: hidden;
        transition: border-color 0.18s ease, background 0.18s ease;
    }

    .admin-dashboard .driver-calendar-day:not(.empty):hover {
        border-color: #F6C28E;
        background: #FFF5F8;
    }

    .admin-dashboard .driver-calendar-day.empty {
        border-color: transparent;
        background: transparent;
    }

    .admin-dashboard .driver-calendar-date {
        color: #202A35;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .admin-dashboard .driver-calendar-event {
        display: block;
        background: linear-gradient(135deg, #FFF0DF, #FFDCE6);
        border: 1px solid #FFE0C2;
        color: #D97706;
        border-radius: 6px;
        padding: 3px 6px;
        margin-top: 4px;
        font-size: 11px;
        font-weight: 700;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }

    .admin-dashboard .driver-calendar-empty {
        color: #6B7280;
        font-size: 12px;
    }

    /* =========================
       BOTTOM GRID (AKSES CEPAT & PANDUAN)
    ========================= */
    .admin-dashboard .bottom-grid {
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap: 18px;
        margin-top: 24px;
    }

    .admin-dashboard .quick-list {
        display: grid;
        gap: 0;
        padding: 6px 24px;
    }

    .admin-dashboard .quick-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px 0;
        border-bottom: 1px solid #E5E7EB;
        transition: transform 0.18s ease;
    }

    .admin-dashboard .quick-item:hover {
        transform: translateX(3px);
    }

    .admin-dashboard .quick-item:last-child {
        border-bottom: 0;
    }

    .admin-dashboard .quick-icon {
        display: grid;
        place-items: center;
        flex-shrink: 0;
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: linear-gradient(135deg, #FFF0DF, #FFD6E2);
        color: #F28C28;
        font-size: 19px;
    }

    .admin-dashboard .quick-item h4 {
        margin: 0;
        font-size: 14px;
        font-weight: 700;
        color: #202A35;
    }

    .admin-dashboard .quick-item p {
        margin: 3px 0 0;
        color: #6B7280;
        font-size: 12px;
    }

    .admin-dashboard .quick-arrow {
        margin-left: auto;
        color: #F28C28;
        font-size: 20px;
        font-weight: 700;
    }

    .admin-dashboard .guide-list {
        padding: 20px 24px;
    }

    .admin-dashboard .guide-step {
        position: relative;
        display: flex;
        gap: 14px;
        padding-bottom: 18px;
    }

    .admin-dashboard .guide-step:last-child {
        padding-bottom: 0;
    }

    .admin-dashboard .step-number {
        display: grid;
        place-items: center;
        flex-shrink: 0;
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: linear-gradient(135deg, #FFF0DF, #FFD3E0);
        color: #D97706;
        font-size: 12px;
        font-weight: 800;
    }

    .admin-dashboard .guide-step h4 {
        margin: 2px 0 4px;
        font-size: 13px;
        font-weight: 700;
        color: #202A35;
    }

    .admin-dashboard .guide-step p {
        margin: 0;
        color: #6B7280;
        font-size: 12px;
        line-height: 1.65;
    }

    .admin-dashboard .dashboard-footer {
        margin-top: 28px;
        padding: 20px 0 6px;
        border-top: 1px solid #E5E7EB;
        color: #6B7280;
        font-size: 12px;
        text-align: center;
    }

    .admin-dashboard .dashboard-footer span {
        color: #F28C28;
        font-weight: 800;
    }

    /* Kalender jadwal sopir: warna diselaraskan dengan tema gelap dashboard */
    .admin-dashboard .driver-calendar-card { margin: 24px 0; overflow: hidden; }
    .admin-dashboard .driver-calendar {
        background: linear-gradient(145deg, rgba(20,35,48,.96), rgba(13,23,34,.98));
        color: var(--dash-text); border: 1px solid var(--dash-border);
        border-radius: 14px; padding: 18px;
        box-shadow: inset 0 1px 0 rgba(255,255,255,.025);
    }
    .admin-dashboard .driver-calendar-head { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:18px; }
    .admin-dashboard .driver-calendar-title { margin:0; color:var(--dash-text); font-size:22px; font-weight:600; }
    .admin-dashboard .driver-calendar-nav { display:flex; gap:8px; }
    .admin-dashboard .driver-calendar-nav button { width:34px; height:34px; border:1px solid var(--dash-border); border-radius:8px; background:rgba(255,255,255,.035); color:var(--dash-teal); font-size:23px; line-height:1; cursor:pointer; padding:0; transition:.18s ease; }
    .admin-dashboard .driver-calendar-nav button:hover { background:rgba(66,214,197,.12); border-color:rgba(66,214,197,.38); }
    .admin-dashboard .driver-calendar-grid { display:grid; grid-template-columns:repeat(7,minmax(0,1fr)); gap:6px; }
    .admin-dashboard .driver-calendar-weekday { text-align:center; color:var(--dash-muted); font-size:13px; font-weight:600; padding:4px 0 8px; }
    .admin-dashboard .driver-calendar-day { min-height:72px; border:1px solid rgba(255,255,255,.10); border-radius:9px; padding:6px; background:rgba(255,255,255,.025); overflow:hidden; transition:border-color .18s ease, background .18s ease; }
    .admin-dashboard .driver-calendar-day:not(.empty):hover { border-color:rgba(66,214,197,.35); background:rgba(66,214,197,.045); }
    .admin-dashboard .driver-calendar-day.empty { border-color:transparent; background:transparent; }
    .admin-dashboard .driver-calendar-date { color:#e8eef5; font-size:14px; font-weight:600; margin-bottom:6px; }
    .admin-dashboard .driver-calendar-event { display:block; background:rgba(66,214,197,.12); border:1px solid rgba(66,214,197,.15); color:#72e5d6; border-radius:5px; padding:2px 5px; margin-top:4px; font-size:12px; line-height:1.35; overflow-wrap:anywhere; }
    .admin-dashboard .driver-calendar-empty { color:var(--dash-muted); font-size:12px; }

    /* =========================
       RESPONSIVE
    ========================= */
    @media (max-width: 1100px) {
        .admin-dashboard .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 760px) {
        .admin-dashboard .dashboard-hero {
            padding: 24px 20px;
        }

        .admin-dashboard .bottom-grid {
            grid-template-columns: 1fr;
        }

        .admin-dashboard .section-heading {
            align-items: flex-start;
        }
    }

    @media (max-width: 650px) {
        .admin-dashboard .driver-calendar {
            padding: 14px;
        }

        .admin-dashboard .driver-calendar-day {
            min-height: 58px;
            padding: 5px;
        }

        .admin-dashboard .driver-calendar-event {
            font-size: 10px;
            padding: 2px 4px;
        }

        .admin-dashboard .driver-calendar-title {
            font-size: 17px;
        }

        .admin-dashboard .driver-calendar-grid {
            gap: 4px;
        }
    }

    @media (max-width: 480px) {
        .admin-dashboard .stats-grid {
            grid-template-columns: 1fr;
        }

        .admin-dashboard .stat-card {
            padding: 18px;
        }

        .admin-dashboard .actions {
            width: 100%;
        }

        .admin-dashboard .actions .btn {
            flex: 1;
        }
    }
</style>
@endpush

@section('content')
<div class="admin-dashboard">

    {{-- HERO / SAMBUTAN --}}
    <section class="dashboard-hero">
        <div class="eyebrow">
            <span class="spark">✦</span> Admin Control Center
        </div>

        <h1>Dashboard <span>Admin.</span></h1>

        <p>
            Selamat datang di pusat pengelolaan SewaKendaraan.
            Pantau data armada, customer, pesanan, serta pembayaran
            dalam satu tempat untuk membantu operasional penyewaan
            berjalan lebih teratur.
        </p>

        <div class="hero-bottom">
            <div class="hero-note">
                <strong>● Sistem Pengelolaan</strong>
                <span> — Ringkasan operasional penyewaan kendaraan</span>
            </div>

            <div class="actions">
                <a class="btn" href="{{ route('admin.armada') }}">
                    <span>＋</span> Kelola Armada
                </a>

                <a class="btn secondary" href="{{ route('admin.sopir') }}">
                    <span>♙</span> Kelola Sopir
                </a>
            </div>
        </div>
    </section>

    {{-- STATISTIK --}}
    <div class="section-heading">
        <div>
            <h2>Ringkasan Operasional</h2>
            <p>Gambaran umum data penyewaan yang tercatat dalam sistem.</p>
        </div>
        <span class="badge">STATISTIK</span>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-label">Jumlah Armada</div>
                <div class="stat-icon">▣</div>
            </div>
            <div class="stat-number">{{ $stats['armada'] ?? 0 }}</div>
            <div class="stat-foot">Total data kendaraan terdaftar</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-label">Total Customer</div>
                <div class="stat-icon">♙</div>
            </div>
            <div class="stat-number">{{ $stats['customer'] ?? 0 }}</div>
            <div class="stat-foot">Customer yang tercatat di sistem</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-label">Total Pesanan</div>
                <div class="stat-icon">▤</div>
            </div>
            <div class="stat-number">{{ $stats['pesanan'] ?? 0 }}</div>
            <div class="stat-foot">Seluruh pesanan yang tercatat</div>
        </div>

        <div class="stat-card red">
            <div class="stat-top">
                <div class="stat-label">Menunggu Pembayaran</div>
                <div class="stat-icon">◷</div>
            </div>
            <div class="stat-number">{{ $stats['menunggu'] ?? 0 }}</div>
            <div class="stat-foot">Pesanan dengan status pembayaran menunggu</div>
        </div>
    </div>

    {{-- KALENDER JADWAL SOPIR (KHUSUS ADMIN) --}}
    <section class="content-card driver-calendar-card">
        <div class="card-heading">
            <div>
                <h3>Jadwal Sopir</h3>
                <p>Jadwal sopir dan jenis mobil yang dibawa setiap tanggal.</p>
            </div>
            <span class="badge">KALENDER</span>
        </div>
        <div class="driver-calendar" id="driver-calendar" data-schedules='@json($jadwalSopir ?? [])'>
            <div class="driver-calendar-head">
                <h2 class="driver-calendar-title" id="driver-calendar-month">Memuat kalender...</h2>
                <div class="driver-calendar-nav">
                    <button type="button" id="driver-calendar-prev" aria-label="Bulan sebelumnya">‹</button>
                    <button type="button" id="driver-calendar-next" aria-label="Bulan berikutnya">›</button>
                </div>
            </div>
            <div class="driver-calendar-grid" id="driver-calendar-grid">
                <div class="driver-calendar-weekday">Sen</div>
                <div class="driver-calendar-weekday">Sel</div>
                <div class="driver-calendar-weekday">Rab</div>
                <div class="driver-calendar-weekday">Kam</div>
                <div class="driver-calendar-weekday">Jum</div>
                <div class="driver-calendar-weekday">Sab</div>
                <div class="driver-calendar-weekday">Min</div>
            </div>
        </div>
    </section>

    {{-- TABEL PESANAN --}}
    <div class="section-heading">
        <div>
            <h2>Pesanan Terbaru</h2>
            <p>Periksa detail pesanan dan perbarui status sesuai proses yang berlangsung.</p>
        </div>
        <span class="badge">MANAJEMEN PESANAN</span>
    </div>

    <div class="content-card">
        <div class="card-heading">
            <div>
                <h3>Daftar Transaksi Penyewaan</h3>
                <p>Perubahan status akan dikirim ke sistem setelah tombol Simpan ditekan.</p>
            </div>
        </div>
        <div class="order-filters" style="display:flex;gap:8px;flex-wrap:wrap;padding:14px 20px;border-bottom:1px solid var(--dash-border)">
            <label class="searchbox" style="flex:1;min-width:240px">
                <span>⌕</span>
                <input id="ordersSearch" type="search" placeholder="Cari ID, customer, kendaraan..." aria-label="Cari pesanan">
            </label>
            <button type="button" class="btn secondary order-filter active" data-filter="all">Semua Pemesanan</button>
            <button type="button" class="btn secondary order-filter" data-filter="without">Tanpa Supir</button>
            <button type="button" class="btn secondary order-filter" data-filter="with">Dengan Supir</button>
        </div>

        <div class="table-wrap">
            <table id="orders-table">
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Customer</th>
                        <th>Armada</th>
                        <th>Tanggal / Durasi</th>
                        <th>Total Biaya</th>
                        <th>Status & Tindakan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $o)
                        <tr data-driver="{{ $o->menggunakan_sopir ? 'with' : 'without' }}" data-search="{{ strtolower($o->id_pemesanan . ' ' . ($o->customer->nama ?? '') . ' ' . ($o->armada->nama_kendaraan ?? '') . ' ' . ($o->armada->plat_nomor ?? '') . ' ' . ($o->armada->warna ?? '')) }}">
                            <td>
                                <span class="order-id">#{{ $o->id_pemesanan }}</span>
                            </td>

                            <td>
                                <span class="person-name">
                                    {{ $o->customer->nama ?? 'Customer tidak ditemukan' }}
                                </span>
                                <span class="subtext">Penyewa</span>
                            </td>

                            <td>
                                <span class="person-name">
                                    {{ $o->armada->nama_kendaraan ?? 'Armada tidak ditemukan' }}
                                </span>
                                <span class="subtext">
                                    {{ $o->armada->plat_nomor ?? 'Tanpa plat' }} · {{ $o->armada->warna ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span>
                                    {{ $o->tanggal_sewa ? \Carbon\Carbon::parse($o->tanggal_sewa)->format('d M Y') : '-' }}
                                </span>
                                <span class="subtext">{{ $o->durasi }} hari</span>
                            </td>

                            <td>
                                <span class="total-price">Rp{{ number_format($o->total_biaya, 0, ',', '.') }}</span>
                                <span class="subtext">{{ $o->menggunakan_sopir ? 'Termasuk supir' : 'Tanpa supir' }}</span>
                            </td>

                            <td>
                                <form method="POST"
                                    action="{{ route('admin.orders.update', $o) }}"
                                    class="field">
                                    @csrf
                                    @method('PATCH')

                                    <select name="status" aria-label="Status pesanan">
                                        @foreach([
                                            'Menunggu Pembayaran',
                                            'Menunggu Konfirmasi',
                                            'Dikonfirmasi',
                                            'Dalam Perjalanan',
                                            'Selesai',
                                            'Dibatalkan',
                                        ] as $st)
                                            <option value="{{ $st }}"
                                                @selected($o->status === $st)>
                                                {{ $st }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @if($o->menggunakan_sopir)
                                        <label class="subtext">Penugasan supir</label>
                                        <select name="id_sopir" aria-label="Pilih supir" required>
                                            <option value="">-- Pilih supir kosong --</option>
                                            @foreach($o->available_sopirs as $s)
                                                <option value="{{ $s->id_sopir }}" @selected($o->id_sopir == $s->id_sopir)>
                                                    {{ $s->nama }}{{ $s->id_sopir == $o->id_sopir ? ' (ditugaskan)' : '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @else
                                        <span class="subtext">Tidak memerlukan supir</span>
                                    @endif

                                    <select name="status_pembayaran" aria-label="Status pembayaran">
                                        <option value="">-- Pembayaran --</option>
                                        @foreach(['Menunggu', 'Dibayar', 'Ditolak'] as $pembayaran)
                                            <option value="{{ $pembayaran }}"
                                                @selected(($o->pembayaran->status_pembayaran ?? '') === $pembayaran)>
                                                {{ $pembayaran }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <button type="submit" class="save-btn">
                                        Simpan Perubahan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <div class="empty-icon">▤</div>
                                    <strong>Belum ada pesanan</strong>
                                    <p>Pesanan customer akan ditampilkan di bagian ini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- AKSES CEPAT DAN PANDUAN --}}
    <div class="bottom-grid">

        <section class="content-card">
            <div class="card-heading">
                <div>
                    <h3>Akses Cepat</h3>
                    <p>Menu yang sering digunakan untuk operasional.</p>
                </div>
                <span class="badge">MENU</span>
            </div>

            <div class="quick-list">
                <a href="{{ route('admin.armada') }}" class="quick-item">
                    <div class="quick-icon">▣</div>
                    <div>
                        <h4>Kelola Armada</h4>
                        <p>Periksa dan atur data kendaraan rental.</p>
                    </div>
                    <span class="quick-arrow">›</span>
                </a>

                <a href="{{ route('admin.sopir') }}" class="quick-item">
                    <div class="quick-icon">♙</div>
                    <div>
                        <h4>Kelola Sopir</h4>
                        <p>Periksa data dan ketersediaan sopir.</p>
                    </div>
                    <span class="quick-arrow">›</span>
                </a>
            </div>
        </section>

        <section class="content-card">
            <div class="card-heading">
                <div>
                    <h3>Alur Pengelolaan Pesanan</h3>
                    <p>Panduan ringkas untuk admin.</p>
                </div>
                <span class="badge">PANDUAN</span>
            </div>

            <div class="guide-list">
                <div class="guide-step">
                    <div class="step-number">01</div>
                    <div>
                        <h4>Periksa pesanan masuk</h4>
                        <p>Periksa identitas customer, kendaraan, tanggal sewa, durasi, dan total biaya.</p>
                    </div>
                </div>

                <div class="guide-step">
                    <div class="step-number">02</div>
                    <div>
                        <h4>Periksa pembayaran</h4>
                        <p>Pastikan pembayaran telah diverifikasi sebelum mengubah status menjadi dikonfirmasi.</p>
                    </div>
                </div>

                <div class="guide-step">
                    <div class="step-number">03</div>
                    <div>
                        <h4>Atur sopir jika diperlukan</h4>
                        <p>Pilih sopir yang sesuai dan tersedia berdasarkan kebutuhan pesanan.</p>
                    </div>
                </div>

                <div class="guide-step">
                    <div class="step-number">04</div>
                    <div>
                        <h4>Perbarui status pesanan</h4>
                        <p>Sesuaikan status dengan kondisi sebenarnya, lalu klik Simpan Perubahan.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- CATATAN --}}
    <div class="dashboard-footer">
        <p>
            <span>SewaKendaraan.</span>
            Dashboard Pengelolaan Penyewaan Kendaraan
        </p>
        <p style="margin-top: 5px">
            Pastikan data pembayaran dan status pesanan diperbarui secara akurat.
        </p>
    </div>

</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const buttons = document.querySelectorAll('.order-filter');
    const search = document.getElementById('ordersSearch');
    const rows = document.querySelectorAll('#orders-table tbody tr[data-driver]');
    let activeFilter = 'all';
    function applyOrderFilters() {
        const term = (search?.value || '').trim().toLowerCase();
        rows.forEach(row => {
            const matchesDriver = activeFilter === 'all' || row.dataset.driver === activeFilter;
            const matchesSearch = !term || (row.dataset.search || '').includes(term);
            row.style.display = matchesDriver && matchesSearch ? '' : 'none';
        });
    }
    buttons.forEach(button => button.addEventListener('click', () => {
        activeFilter = button.dataset.filter;
        buttons.forEach(item => item.classList.toggle('active', item === button));
        applyOrderFilters();
    }));
    search?.addEventListener('input', applyOrderFilters);

    // Kalender jadwal sopir dengan navigasi bulan.
    const calendar = document.getElementById('driver-calendar');
    if (calendar) {
        let schedules = {};
        try { schedules = JSON.parse(calendar.dataset.schedules || '{}'); } catch (e) { schedules = {}; }

        const monthTitle = document.getElementById('driver-calendar-month');
        const grid = document.getElementById('driver-calendar-grid');
        const monthNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        let shownMonth = new Date();
        shownMonth = new Date(shownMonth.getFullYear(), shownMonth.getMonth(), 1);

        function renderCalendar() {
            const year = shownMonth.getFullYear();
            const month = shownMonth.getMonth();
            monthTitle.textContent = monthNames[month] + ' ' + year;
            grid.querySelectorAll('.driver-calendar-day').forEach(el => el.remove());

            const firstDay = new Date(year, month, 1).getDay();
            const offset = (firstDay + 6) % 7; // Senin sebagai kolom pertama
            const daysInMonth = new Date(year, month + 1, 0).getDate();

            for (let i = 0; i < offset; i++) {
                const blank = document.createElement('div');
                blank.className = 'driver-calendar-day empty';
                grid.appendChild(blank);
            }

            for (let day = 1; day <= daysInMonth; day++) {
                const cell = document.createElement('div');
                cell.className = 'driver-calendar-day';
                const dateLabel = document.createElement('div');
                dateLabel.className = 'driver-calendar-date';
                dateLabel.textContent = day;
                cell.appendChild(dateLabel);

                const key = year + '-' + String(month + 1).padStart(2, '0') + '-' + String(day).padStart(2, '0');
                const events = schedules[key] || [];
                events.forEach(event => {
                    const item = document.createElement('span');
                    item.className = 'driver-calendar-event';
                    item.textContent = event.sopir + ' — ' + event.mobil;
                    item.title = event.sopir + ' — ' + event.mobil;
                    cell.appendChild(item);
                });
                grid.appendChild(cell);
            }
        }

        document.getElementById('driver-calendar-prev').addEventListener('click', () => {
            shownMonth = new Date(shownMonth.getFullYear(), shownMonth.getMonth() - 1, 1);
            renderCalendar();
        });
        document.getElementById('driver-calendar-next').addEventListener('click', () => {
            shownMonth = new Date(shownMonth.getFullYear(), shownMonth.getMonth() + 1, 1);
            renderCalendar();
        });
        renderCalendar();
    }
});
</script>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const buttons = document.querySelectorAll('.order-filter');
    const search = document.getElementById('ordersSearch');
    const rows = document.querySelectorAll('#orders-table tbody tr[data-driver]');
    let activeFilter = 'all';
    function applyOrderFilters() {
        const term = (search?.value || '').trim().toLowerCase();
        rows.forEach(row => {
            const matchesDriver = activeFilter === 'all' || row.dataset.driver === activeFilter;
            const matchesSearch = !term || (row.dataset.search || '').includes(term);
            row.style.display = matchesDriver && matchesSearch ? '' : 'none';
        });
    }
    buttons.forEach(button => button.addEventListener('click', () => {
        activeFilter = button.dataset.filter;
        buttons.forEach(item => item.classList.toggle('active', item === button));
        applyOrderFilters();
    }));
    search?.addEventListener('input', applyOrderFilters);

    // Kalender jadwal sopir dengan navigasi bulan.
    const calendar = document.getElementById('driver-calendar');
    if (calendar) {
        let schedules = {};
        try { schedules = JSON.parse(calendar.dataset.schedules || '{}'); } catch (e) { schedules = {}; }

        const monthTitle = document.getElementById('driver-calendar-month');
        const grid = document.getElementById('driver-calendar-grid');
        const monthNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        let shownMonth = new Date();
        shownMonth = new Date(shownMonth.getFullYear(), shownMonth.getMonth(), 1);

        function renderCalendar() {
            const year = shownMonth.getFullYear();
            const month = shownMonth.getMonth();
            monthTitle.textContent = monthNames[month] + ' ' + year;
            grid.querySelectorAll('.driver-calendar-day').forEach(el => el.remove());

            const firstDay = new Date(year, month, 1).getDay();
            const offset = (firstDay + 6) % 7; // Senin sebagai kolom pertama
            const daysInMonth = new Date(year, month + 1, 0).getDate();

            for (let i = 0; i < offset; i++) {
                const blank = document.createElement('div');
                blank.className = 'driver-calendar-day empty';
                grid.appendChild(blank);
            }

            for (let day = 1; day <= daysInMonth; day++) {
                const cell = document.createElement('div');
                cell.className = 'driver-calendar-day';
                const dateLabel = document.createElement('div');
                dateLabel.className = 'driver-calendar-date';
                dateLabel.textContent = day;
                cell.appendChild(dateLabel);

                const key = year + '-' + String(month + 1).padStart(2, '0') + '-' + String(day).padStart(2, '0');
                const events = schedules[key] || [];
                events.forEach(event => {
                    const item = document.createElement('span');
                    item.className = 'driver-calendar-event';
                    item.textContent = event.sopir + ' — ' + event.mobil;
                    item.title = event.sopir + ' — ' + event.mobil;
                    cell.appendChild(item);
                });
                grid.appendChild(cell);
            }
        }

        document.getElementById('driver-calendar-prev').addEventListener('click', () => {
            shownMonth = new Date(shownMonth.getFullYear(), shownMonth.getMonth() - 1, 1);
            renderCalendar();
        });
        document.getElementById('driver-calendar-next').addEventListener('click', () => {
            shownMonth = new Date(shownMonth.getFullYear(), shownMonth.getMonth() + 1, 1);
            renderCalendar();
        });
        renderCalendar();
    }
});
</script>
@endpush
