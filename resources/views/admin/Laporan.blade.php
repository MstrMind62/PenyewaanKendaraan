@extends('layouts.admin')

@section('title', 'Laporan Penjualan')
@section('page-heading', 'Laporan Penjualan')

@section('content')

<style>
.report-container {
    max-width: 1280px;
    margin: 0 auto;
    color: #202A35;
}

.report-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 24px;
}

.report-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 13px;
    margin-bottom: 10px;
    border-radius: 30px;
    background: linear-gradient(135deg, #FFF0DF, #FFD3E0);
    color: #D97706;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.6px;
    text-transform: uppercase;
}

.report-header h2 {
    font-size: clamp(24px, 3vw, 30px);
    font-weight: 800;
    letter-spacing: -0.8px;
    margin: 0 0 6px;
    color: #202A35;
}

.report-header p {
    color: #6B7280;
    margin: 0;
    font-size: 14px;
}

.report-cards {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 24px;
}

.report-card,
.report-section {
    background: #FFFFFF;
    color: #202A35;
    border: 1px solid #E5E7EB;
    border-radius: 16px;
    padding: 22px;
    box-shadow: 0 6px 20px rgba(32, 42, 53, 0.05);
}

.report-card {
    position: relative;
    overflow: hidden;
    transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
}

.report-card:hover {
    transform: translateY(-3px);
    border-color: #F6C28E;
    background: linear-gradient(135deg, #FFFFFF, #FFF5F8);
    box-shadow: 0 12px 26px rgba(32, 42, 53, 0.08);
}

.report-card::after {
    content: "";
    position: absolute;
    right: -35px;
    top: -40px;
    width: 96px;
    height: 96px;
    border-radius: 50%;
    background: rgba(242, 140, 40, 0.08);
    pointer-events: none;
}

.report-card small {
    color: #6B7280;
    font-size: 12px;
    font-weight: 700;
    display: block;
    margin-bottom: 10px;
}

.report-card h3 {
    font-size: 24px;
    color: #202A35;
    margin: 0;
    font-weight: 800;
    letter-spacing: -0.5px;
}

.report-card.money h3 {
    background: linear-gradient(100deg, #F28C28, #EE6A93);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    color: #F28C28;
}

.report-section {
    margin-bottom: 24px;
    padding: 24px;
}

.report-section-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 18px;
}

.report-section h3 {
    font-size: 18px;
    color: #202A35;
    margin: 0;
    font-weight: 800;
    letter-spacing: -0.3px;
}

.filter-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    align-items: end;
}

.filter-field label {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: #202A35;
    margin-bottom: 8px;
}

.filter-field input,
.filter-field select {
    width: 100%;
    min-height: 44px;
    padding: 10px 13px;
    color: #202A35;
    background: #FFFFFF;
    border: 1px solid #E5E7EB;
    border-radius: 10px;
    box-sizing: border-box;
    font-family: inherit;
    font-size: 13px;
    color-scheme: light;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.filter-field input:focus,
.filter-field select:focus {
    outline: none;
    border-color: #F28C28;
    box-shadow: 0 0 0 3px rgba(242, 140, 40, 0.14);
}

.report-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 42px;
    padding: 10px 18px;
    border: 0;
    border-radius: 10px;
    cursor: pointer;
    font-family: inherit;
    font-size: 13px;
    font-weight: 700;
    background: linear-gradient(135deg, #F7A04A 0%, #F5817A 55%, #EE6A93 100%);
    background-size: 200% 200%;
    background-position: 0% 50%;
    color: #FFFFFF;
    box-shadow: 0 8px 20px rgba(238, 106, 147, 0.28);
    transition: background-position 0.45s ease, transform 0.15s ease, box-shadow 0.2s ease;
}

.report-button:hover {
    background-position: 100% 50%;
    transform: translateY(-2px);
    box-shadow: 0 12px 24px rgba(238, 106, 147, 0.36);
}

.report-button:active {
    transform: scale(0.96);
}

.report-button.reset {
    background: #FFFFFF;
    color: #202A35;
    border: 1px solid #E5E7EB;
    box-shadow: none;
    text-decoration: none;
}

.report-button.reset:hover {
    background: #FFF7FA;
    border-color: #F6C28E;
    color: #D97706;
    box-shadow: 0 6px 16px rgba(32, 42, 53, 0.06);
}

.report-table-wrapper {
    overflow-x: auto;
    border: 1px solid #E5E7EB;
    border-radius: 14px;
}

.report-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 900px;
    color: #202A35;
    background: #FFFFFF;
}

.report-table th,
.report-table td {
    padding: 14px 16px;
    text-align: left;
    border-bottom: 1px solid #E5E7EB;
    font-size: 13px;
    color: #202A35;
}

.report-table th {
    background: linear-gradient(180deg, #F8F7FA 0%, #FFF5F8 100%);
    color: #6B7280;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.6px;
}

.report-table tbody tr {
    transition: background 0.18s ease;
}

.report-table tbody tr:hover {
    background: #FFF9FB;
}

.report-table tbody tr:last-child td {
    border-bottom: 0;
}

.report-order-id {
    color: #D97706;
    font-weight: 800;
}

.report-total {
    background: linear-gradient(100deg, #F28C28, #EE6A93);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    color: #F28C28;
    font-weight: 800;
    white-space: nowrap;
}

.status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 11px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    background: #EFF6FF;
    color: #1D4ED8;
    border: 1px solid #BFDBFE;
    white-space: nowrap;
}

.status::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.status.selesai {
    background: #ECFDF5;
    color: #047857;
    border-color: #A7F3D0;
}

.status.batal {
    background: #FFF1F5;
    color: #BE123C;
    border-color: #FECDD3;
}

.status.menunggu {
    background: #FFF0DF;
    color: #D97706;
    border-color: #F6C28E;
}

.report-actions {
    display: flex;
    justify-content: flex-end;
}

.empty-report {
    text-align: center;
    padding: 40px 20px;
    color: #6B7280;
}

@media(max-width: 960px) {
    .report-cards {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .filter-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 540px) {
    .report-cards {
        grid-template-columns: 1fr;
    }

    .report-section {
        padding: 18px;
    }
}

@media print {
    .admin-sidebar,
    .admin-topbar,
    header,
    footer,
    .no-print,
    .report-actions {
        display: none !important;
    }

    .admin-main {
        margin-left: 0 !important;
    }

    .admin-content {
        padding: 0 !important;
    }

    .report-container {
        max-width: 100%;
        margin: 0;
    }

    .report-section,
    .report-card {
        box-shadow: none;
    }

    body {
        background: #fff !important;
        color: #111827 !important;
    }

    .report-card,
    .report-section,
    .report-table {
        background: #fff !important;
        color: #111827 !important;
    }

    .report-card.money h3,
    .report-total {
        -webkit-text-fill-color: #111827 !important;
        color: #111827 !important;
    }

    .report-header h2,
    .report-header p,
    .report-section h3,
    .report-table th,
    .report-table td {
        color: #111827 !important;
    }
}
</style>

<div class="report-container">

    <div class="report-header">
        <div>
            <div class="report-eyebrow">✦ Rekapitulasi Transaksi</div>
            <h2>Laporan Penyewaan</h2>
            <p>Kelola dan pantau seluruh transaksi penyewaan kendaraan.</p>
        </div>
    </div>

    {{-- KARTU RINGKASAN --}}
    <div class="report-cards">

        <div class="report-card">
            <small>Total Penyewaan</small>
            <h3>{{ $totalPemesanan }}</h3>
        </div>

        <div class="report-card money">
            <small>Total Fee Sewa Armada</small>
            <h3>Rp {{ number_format($totalFeeArmada, 0, ',', '.') }}</h3>
        </div>

        <div class="report-card money">
            <small>Total Fee Sopir</small>
            <h3>Rp {{ number_format($totalFeeSupir, 0, ',', '.') }}</h3>
        </div>

        <div class="report-card money">
            <small>Total Keseluruhan</small>
            <h3>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
        </div>

        <div class="report-card">
            <small>Penyewaan Aktif</small>
            <h3>{{ $pemesananAktif }}</h3>
        </div>

        <div class="report-card">
            <small>Menunggu Proses</small>
            <h3>{{ $pemesananMenunggu }}</h3>
        </div>

    </div>

    {{-- FILTER LAPORAN --}}
    <div class="report-section no-print">

        <div class="report-section-head">
            <h3>Filter Laporan</h3>
        </div>

        <form action="{{ route('admin.laporan') }}" method="GET">

            <div class="filter-grid">

                <div class="filter-field">
                    <label>Tanggal Mulai</label>
                    <input
                        type="date"
                        name="tanggal_mulai"
                        value="{{ $filters['tanggal_mulai'] ?? '' }}"
                    >
                </div>

                <div class="filter-field">
                    <label>Tanggal Akhir</label>
                    <input
                        type="date"
                        name="tanggal_selesai"
                        value="{{ $filters['tanggal_selesai'] ?? '' }}"
                    >
                </div>

                <div class="filter-field">
                    <label>Status Penyewaan</label>

                    <select name="status">
                        <option value="">Semua Status</option>

                        @foreach([
                            'Menunggu Pembayaran',
                            'Menunggu Konfirmasi',
                            'Dikonfirmasi',
                            'Dalam Perjalanan',
                            'Selesai',
                            'Dibatalkan'
                        ] as $status)

                            <option
                                value="{{ $status }}"
                                @selected(($filters['status'] ?? '') === $status)
                            >
                                {{ $status }}
                            </option>

                        @endforeach

                    </select>
                </div>

            </div>

            <div style="margin-top:18px;display:flex;gap:10px;flex-wrap:wrap">

                <button type="submit" class="report-button">
                    Terapkan Filter
                </button>

                <a href="{{ route('admin.laporan') }}" class="report-button reset">
                    Reset
                </a>

            </div>

        </form>

    </div>

    {{-- TABEL TRANSAKSI --}}
    <div class="report-section">

        <div class="report-section-head">
            <h3>Data Transaksi Penyewaan</h3>

            <div class="report-actions">
                <button
                    type="button"
                    onclick="window.print()"
                    class="report-button no-print"
                >
                    Cetak / Simpan PDF
                </button>
            </div>
        </div>

        <div class="report-table-wrapper">

            <table class="report-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID Pesanan</th>
                        <th>Customer</th>
                        <th>Kendaraan</th>
                        <th>Tanggal Sewa</th>
                        <th>Durasi</th>
                        <th>Pendapatan Armada</th>
                        <th>Fee Sopir</th>
                        <th>Total Pendapatan</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($orders as $index => $pesanan)

                        @php
                            $statusClass = match($pesanan->status) {
                                'Selesai' => 'selesai',
                                'Dibatalkan' => 'batal',
                                'Menunggu Pembayaran',
                                'Menunggu Konfirmasi' => 'menunggu',
                                default => ''
                            };
                        @endphp

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <span class="report-order-id">#{{ $pesanan->id_pemesanan }}</span>
                            </td>

                            <td>
                                {{ $pesanan->customer?->nama ?? '-' }}
                            </td>

                            <td>
                                {{ $pesanan->armada?->nama_kendaraan ?? '-' }}
                            </td>

                            <td>
                                {{ $pesanan->tanggal_sewa
                                    ? \Carbon\Carbon::parse($pesanan->tanggal_sewa)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                {{ $pesanan->jumlah_hari_laporan ?? $pesanan->durasi }} hari
                            </td>

                            <td>
                                <span class="report-total">
                                    Rp {{ number_format($pesanan->total_biaya ?? 0, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                {{ $pesanan->pembayaran?->status_pembayaran ?? 'Belum ada' }}
                            </td>

                            <td>
                                <span class="status {{ $statusClass }}">
                                    {{ $pesanan->status }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="11" class="empty-report">
                                Belum ada data penyewaan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
