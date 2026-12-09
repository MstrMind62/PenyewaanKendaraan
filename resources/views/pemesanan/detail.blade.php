@extends('layouts.app')

@section('title', 'Detail Pesanan #' . $order->id_pemesanan)

@push('styles')
<style>
    .order-detail-page { max-width: 920px; margin: 0 auto; }
    .detail-back { display:inline-flex; margin-bottom:18px; color:#D97706; font-weight:700; }
    .detail-hero, .detail-card { background:#fff; border:1px solid #E5E7EB; border-radius:18px; padding:24px; margin-bottom:16px; box-shadow:0 6px 22px rgba(32,42,53,.05); }
    .detail-hero { display:flex; justify-content:space-between; gap:16px; align-items:flex-start; flex-wrap:wrap; background:linear-gradient(135deg,#FFF8F3,#FFF0F4); }
    .detail-hero h1 { margin:0 0 7px; color:#202A35; font-size:25px; }
    .detail-muted { color:#6B7280; font-size:13px; }
    .detail-plate { display:inline-block; margin-left:6px; padding:3px 8px; border-radius:6px; background:#F3F4F6; border:1px solid #D1D5DB; color:#1F2937; font-size:12px; font-weight:800; }
    .detail-status { padding:8px 13px; border-radius:22px; background:#FFF0DF; color:#B45309; font-size:12px; font-weight:800; }
    .detail-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; }
    .detail-item { padding:14px; border-radius:12px; background:#FFF9F7; border:1px solid #F5E9E4; }
    .detail-item small { display:block; color:#9CA3AF; margin-bottom:5px; font-weight:700; }
    .detail-item strong { color:#202A35; font-size:14px; }
    .detail-card h2 { margin:0 0 12px; color:#202A35; font-size:18px; }
    .pickup-box { background:linear-gradient(135deg,#F0FDF4,#ECFDF5); border-color:#BBF7D0; }
    .pickup-row { display:flex; gap:12px; margin:10px 0; color:#166534; font-size:13px; }
    .return-warning { background:linear-gradient(135deg,#FFF7ED,#FFF1F2); border-color:#FED7AA; }
    .return-warning p { margin:0; color:#92400E; font-size:13px; line-height:1.65; }
    .next-steps { display:grid; gap:10px; margin:0; padding-left:20px; color:#4B5563; font-size:13px; line-height:1.6; }
    .detail-total { display:flex; justify-content:space-between; gap:12px; font-weight:700; color:#6B7280; }
    .detail-total strong { color:#202A35; font-size:20px; }
    .receipt-actions { display:flex; gap:10px; margin-bottom:16px; }
    .receipt-btn { display:inline-flex; align-items:center; justify-content:center; min-height:42px; padding:0 16px; border:0; border-radius:10px; background:linear-gradient(135deg,#F7A04A,#F5817A 55%,#EE6A93); color:#fff; font:700 13px inherit; cursor:pointer; }
    @media print {
        .site-header, .site-footer, .detail-back, .receipt-actions, .de-top-progress { display:none !important; }
        body { background:#fff !important; }
        .site-content { max-width:none !important; padding:0 !important; }
        .detail-hero, .detail-card { box-shadow:none; break-inside:avoid; }
    }
    @media(max-width:650px) { .detail-grid { grid-template-columns:1fr; } .detail-hero,.detail-card { padding:18px; } }
</style>
@endpush

@section('content')
<div class="order-detail-page">
    <a href="{{ route('customer.orders') }}" class="detail-back">← Kembali ke Pesanan Saya</a>
    <div class="receipt-actions">
        <button type="button" class="receipt-btn" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <section class="detail-hero">
        <div>
            <h1>Detail Pesanan #{{ $order->id_pemesanan }}</h1>
            <div class="detail-muted">
                {{ $order->armada->nama_kendaraan ?? 'Kendaraan' }} · {{ $order->armada->tipe ?? '-' }}
                @if(!empty($order->armada->plat_nomor))
                    <span class="detail-plate">{{ $order->armada->plat_nomor }}</span>
                @endif
            </div>
        </div>
        <span class="detail-status">{{ $order->status }}</span>
    </section>

    <section class="detail-card">
        <h2>Informasi Unit & Pesanan</h2>
        <div class="detail-grid">
            <div class="detail-item">
                <small>Unit & Atribut</small>
                <strong>
                    {{ $order->armada->plat_nomor ?? '-' }} ·
                    {{ $order->armada->warna ?? '-' }} ·
                    {{ $order->armada->transmisi ?? '-' }}
                    @if(!empty($order->armada->estimasi_kapasitas))
                        ({{ $order->armada->estimasi_kapasitas }} Orang)
                    @endif
                </strong>
            </div>
            <div class="detail-item"><small>Tanggal sewa</small><strong>{{ $order->tanggalPemesanan->pluck('tanggal_sewa')->map(fn($date) => \Carbon\Carbon::parse($date)->format('d-m-Y'))->implode(', ') ?: $order->tanggal_sewa->format('d-m-Y') }}</strong></div>
            <div class="detail-item"><small>Durasi</small><strong>{{ $order->durasi }} hari</strong></div>
            <div class="detail-item"><small>Layanan</small><strong>Ambil sendiri di lokasi rental</strong></div>

            @php
                $isMotorDetail    = str_contains(strtolower(trim($order->armada->tipe ?? '')), 'motor');
                $pakaiSupirDetail = !$isMotorDetail && (
                    (bool) ($order->menggunakan_sopir ?? false) ||
                    !empty($order->sopir_id) ||
                    !empty($order->id_sopir)
                );
            @endphp

            @if($pakaiSupirDetail)
                <div class="detail-item"><small>Sopir</small><strong>{{ $order->sopir->nama ?? 'Menunggu penugasan admin' }}</strong></div>
            @endif

            <div class="detail-item"><small>Pembayaran</small><strong>{{ $order->pembayaran->status_pembayaran ?? 'Belum dicatat' }} ({{ $order->pembayaran->metode_pembayaran ?? '-' }})</strong></div>
        </div>
    </section>

    <section class="detail-card pickup-box">
        <h2>Informasi Pengambilan Kendaraan</h2>
        <div class="pickup-row">📍 <strong>{{ $pickupAddress }}</strong></div>
        <div class="pickup-row">🕘 <strong>{{ $pickupHours }}</strong></div>
        <div class="pickup-row">☎ <strong>{{ $pickupPhone }}</strong></div>
    </section>

    <section class="detail-card return-warning">
        <h2>Informasi Keterlambatan Pengembalian</h2>
        <p>Silakan kembalikan kendaraan sesuai tanggal dan waktu yang telah disepakati. Keterlambatan pengembalian dapat mengganggu jadwal penyewaan berikutnya dan dapat dikenakan biaya tambahan sesuai kebijakan rental. Jika mengalami kendala, segera hubungi rental melalui {{ $pickupPhone }} sebelum waktu pengembalian.</p>
    </section>

    <section class="detail-card">
        <h2>Langkah Selanjutnya</h2>
        <ol class="next-steps">
            <li>Selesaikan pembayaran jika status masih Menunggu Pembayaran.</li>
            <li>Tunggu konfirmasi dari admin setelah pembayaran diterima.</li>
            <li>Datang ke lokasi rental pada tanggal sewa dengan identitas yang sesuai.</li>
            <li>Tunjukkan nomor pesanan <strong>#{{ $order->id_pemesanan }}</strong> kepada petugas.</li>
        </ol>
    </section>

    <section class="detail-card detail-total">
        <span>Total pembayaran</span>
        <strong>Rp{{ number_format($order->total_biaya, 0, ',', '.') }}</strong>
    </section>
</div>
@endsection