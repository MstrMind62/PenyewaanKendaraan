@extends('layouts.app')

@section('title', 'Kelola Armada')
@section('page-heading', 'Kelola Armada')

@section('content')

<style>
    .fleet-page {
        display: flex;
        flex-direction: column;
        gap: 26px;
        color: #202A35;
    }

    .fleet-page * {
        box-sizing: border-box;
    }

    .fleet-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .fleet-heading h1 {
        font-size: clamp(24px, 3vw, 30px);
        font-weight: 800;
        letter-spacing: -0.8px;
        margin: 0 0 6px;
        color: #202A35;
    }

    .fleet-heading p {
        color: #6B7280;
        font-size: 14px;
        margin: 0;
    }

    .fleet-count {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border: 1px solid #FFE0C2;
        background: linear-gradient(135deg, #FFF0DF, #FFD3E0);
        color: #D97706;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
    }

    .fleet-alert {
        padding: 14px 18px;
        border-radius: 14px;
        font-size: 13px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .fleet-alert.success {
        background: linear-gradient(135deg, #ECFDF5, #F0FFF4);
        color: #166534;
        border: 1px solid #BBF7D0;
    }

    .fleet-alert.error {
        background: linear-gradient(135deg, #FEF2F2, #FFEEF3);
        color: #991B1B;
        border: 1px solid #FECACA;
    }

    .fleet-panel {
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 8px 24px rgba(32, 42, 53, 0.05);
    }

    .fleet-panel-header {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 24px;
    }

    .fleet-panel-icon {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: linear-gradient(135deg, #FFF0DF, #FFD6E2);
        color: #F28C28;
        font-size: 21px;
        font-weight: 800;
    }

    .fleet-panel-header h2 {
        margin: 0 0 4px;
        font-size: 18px;
        font-weight: 800;
        color: #202A35;
    }

    .fleet-panel-header p {
        margin: 0;
        color: #6B7280;
        font-size: 13px;
    }

    .fleet-form-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .fleet-field {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 0;
    }

    .fleet-field label {
        color: #202A35;
        font-size: 13px;
        font-weight: 700;
    }

    .fleet-field input,
    .fleet-field select {
        width: 100%;
        min-height: 44px;
        padding: 10px 13px;
        color: #202A35;
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 10px;
        outline: none;
        font-family: inherit;
        font-size: 13px;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .fleet-field input::placeholder {
        color: #9CA3AF;
    }

    .fleet-field input:focus,
    .fleet-field select:focus {
        border-color: #F28C28;
        box-shadow: 0 0 0 3px rgba(242, 140, 40, 0.14);
    }

    .fleet-field select option {
        background: #FFFFFF;
        color: #202A35;
    }

    .fleet-help {
        color: #6B7280;
        font-size: 11px;
        line-height: 1.5;
    }

    .fleet-form-footer {
        display: flex;
        justify-content: flex-end;
        margin-top: 22px;
        padding-top: 20px;
        border-top: 1px solid #E5E7EB;
    }

    .fleet-btn-add,
    .fleet-btn-save,
    .fleet-btn-delete {
        border: none;
        cursor: pointer;
        font-family: inherit;
        font-weight: 700;
        transition: background-position 0.4s ease, transform 0.15s ease, box-shadow 0.2s ease, background 0.2s ease, color 0.2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        white-space: nowrap;
    }

    .fleet-btn-add {
        min-height: 44px;
        padding: 0 22px;
        border-radius: 10px;
        color: #FFFFFF;
        background: linear-gradient(135deg, #F7A04A 0%, #F5817A 55%, #EE6A93 100%);
        background-size: 200% 200%;
        background-position: 0% 50%;
        font-size: 13px;
        box-shadow: 0 8px 20px rgba(238, 106, 147, 0.28);
    }

    .fleet-btn-add:hover,
    .fleet-btn-save:hover {
        background-position: 100% 50%;
        transform: translateY(-2px);
        box-shadow: 0 12px 24px rgba(238, 106, 147, 0.36);
    }

    .fleet-btn-add:active,
    .fleet-btn-save:active,
    .fleet-btn-delete:active {
        transform: scale(0.96);
    }

    .fleet-list-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }

    .fleet-list-heading h2 {
        margin: 0 0 5px;
        font-size: 21px;
        font-weight: 800;
        letter-spacing: -0.4px;
        color: #202A35;
    }

    .fleet-list-heading p {
        margin: 0;
        color: #6B7280;
        font-size: 13px;
    }

    .fleet-table-card {
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(32, 42, 53, 0.05);
    }

    .fleet-table-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 19px 24px;
        border-bottom: 1px solid #E5E7EB;
    }

    .fleet-table-top strong {
        color: #202A35;
        font-size: 15px;
        font-weight: 800;
    }

    .fleet-table-top span {
        color: #6B7280;
        font-size: 12px;
        font-weight: 600;
    }

    .fleet-table-scroll {
        width: 100%;
        overflow-x: auto;
    }

    .fleet-table {
        width: 100%;
        min-width: 950px;
        border-collapse: collapse;
        text-align: left;
    }

    .fleet-table thead {
        background: linear-gradient(180deg, #F8F7FA 0%, #FFF5F8 100%);
    }

    .fleet-table th {
        padding: 15px 18px;
        color: #6B7280;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .6px;
        white-space: nowrap;
        border-bottom: 1px solid #E5E7EB;
    }

    .fleet-table td {
        padding: 17px 18px;
        border-bottom: 1px solid #E5E7EB;
        color: #202A35;
        font-size: 13px;
        vertical-align: middle;
    }

    .fleet-table tbody tr {
        transition: background .2s ease;
    }

    .fleet-table tbody tr:hover {
        background: #FFF9FB;
    }

    .fleet-table tbody tr:last-child td {
        border-bottom: none;
    }

    .fleet-vehicle {
        display: flex;
        flex-direction: column;
        gap: 5px;
        min-width: 150px;
    }

    .fleet-vehicle strong {
        color: #202A35;
        font-size: 14px;
        font-weight: 700;
    }

    .fleet-vehicle small {
        color: #6B7280;
        font-size: 11px;
    }

    .fleet-type {
        display: inline-flex;
        padding: 6px 12px;
        background: linear-gradient(135deg, #FFF0DF, #FFDCE6);
        color: #D97706;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .fleet-plate {
        display: inline-flex;
        align-items: center;
        padding: 6px 11px;
        background: #F3F4F6;
        border: 1px solid #D1D5DB;
        border-radius: 8px;
        color: #111827;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.4px;
        white-space: nowrap;
    }

    .fleet-specs {
        display: flex;
        flex-direction: column;
        gap: 4px;
        font-size: 12px;
        color: #4B5563;
        min-width: 150px;
    }

    .fleet-specs span strong {
        color: #202A35;
        font-weight: 700;
    }

    .fleet-price {
        background: linear-gradient(100deg, #F28C28, #EE6A93);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        color: #F28C28;
        font-weight: 800;
        white-space: nowrap;
    }

    .fleet-status-form {
        display: flex;
        flex-direction: column;
        gap: 7px;
        min-width: 155px;
    }

    .fleet-status-select {
        width: 100%;
        padding: 9px 10px;
        color: #202A35;
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 9px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .fleet-status-select:focus {
        border-color: #F28C28;
        box-shadow: 0 0 0 3px rgba(242, 140, 40, 0.14);
    }

    .fleet-btn-save {
        min-height: 36px;
        padding: 0 13px;
        color: #FFFFFF;
        background: linear-gradient(135deg, #F7A04A 0%, #F5817A 55%, #EE6A93 100%);
        background-size: 200% 200%;
        background-position: 0% 50%;
        border-radius: 9px;
        font-size: 12px;
        box-shadow: 0 6px 14px rgba(238, 106, 147, 0.24);
    }

    .fleet-btn-delete {
        min-height: 36px;
        padding: 0 13px;
        color: #BE123C;
        background: #FFF1F5;
        border: 1px solid #FECDD3;
        border-radius: 9px;
        font-size: 12px;
    }

    .fleet-btn-delete:hover {
        color: #FFFFFF;
        background: #DC3545;
        border-color: #DC3545;
    }

    .fleet-empty {
        padding: 55px 20px;
        text-align: center;
        color: #6B7280;
    }

    .fleet-empty-icon {
        font-size: 32px;
        margin-bottom: 12px;
    }

    .fleet-empty strong {
        display: block;
        color: #202A35;
        font-size: 15px;
        margin-bottom: 6px;
    }

    .fleet-empty p {
        margin: 0;
        font-size: 13px;
    }

    @media (max-width: 900px) {
        .fleet-form-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .fleet-page {
            gap: 20px;
        }

        .fleet-heading h1 {
            font-size: 22px;
        }

        .fleet-panel {
            padding: 18px;
        }

        .fleet-form-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .fleet-form-footer {
            justify-content: stretch;
        }

        .fleet-btn-add {
            width: 100%;
        }

        .fleet-list-heading h2 {
            font-size: 19px;
        }

        .fleet-table-top {
            padding: 16px;
        }
    }
</style>

<div class="fleet-page">

    {{-- HEADER --}}
    <div class="fleet-heading">
        <div>
            <h1>Kelola Armada</h1>
            <p>Kelola setiap unit kendaraan fisik beserta atribut dan status operasionalnya.</p>
        </div>

        <div class="fleet-count">
            <span>▦</span>
            {{ $armadas->count() }} Unit Armada
        </div>
    </div>

    {{-- ALERTS --}}
    @if (session('success'))
        <div class="fleet-alert success">
            ✅ {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="fleet-alert error">
            ⚠️ {{ $errors->first() }}
        </div>
    @endif

    {{-- FORM TAMBAH ARMADA --}}
    <section class="fleet-panel">

        <div class="fleet-panel-header">
            <div class="fleet-panel-icon">＋</div>

            <div>
                <h2>Tambah Unit Armada</h2>
                <p>Setiap entri mewakili satu unit fisik kendaraan dengan plat nomor unik.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.armada.store') }}">
            @csrf

            <div class="fleet-form-grid">

                <div class="fleet-field">
                    <label>Nama kendaraan *</label>
                    <input
                        type="text"
                        name="nama_kendaraan"
                        value="{{ old('nama_kendaraan') }}"
                        placeholder="Contoh: Toyota Avanza"
                        required
                        maxlength="120"
                    >
                </div>

                <div class="fleet-field">
                    <label>Tipe kendaraan *</label>
                    <select name="tipe" required>
                        @foreach (['Motor', 'Mobil', 'Shuttle/Travel'] as $tipe)
                            <option value="{{ $tipe }}"
                                @selected(old('tipe') === $tipe)>
                                {{ $tipe }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="fleet-field">
                    <label>Plat nomor *</label>
                    <input
                        type="text"
                        name="plat_nomor"
                        value="{{ old('plat_nomor') }}"
                        placeholder="Contoh: AB 1234 XY"
                        required
                        maxlength="20"
                        style="text-transform: uppercase;"
                    >
                </div>

                <div class="fleet-field">
                    <label>Transmisi *</label>
                    <input
                        type="text"
                        name="transmisi"
                        list="transmisi-options"
                        value="{{ old('transmisi') }}"
                        placeholder="Manual / Automatic"
                        required
                        maxlength="40"
                    >
                    <datalist id="transmisi-options">
                        <option value="Manual">
                        <option value="Automatic">
                    </datalist>
                </div>

                <div class="fleet-field">
                    <label>Warna unit *</label>
                    <input
                        type="text"
                        name="warna"
                        value="{{ old('warna') }}"
                        placeholder="Contoh: Hitam Metalik"
                        required
                        maxlength="30"
                    >
                </div>

                <div class="fleet-field">
                    <label>Estimasi kapasitas (Orang) *</label>
                    <input
                        type="number"
                        name="estimasi_kapasitas"
                        min="1"
                        max="50"
                        value="{{ old('estimasi_kapasitas') }}"
                        placeholder="Contoh: 7"
                        required
                    >
                </div>

                <div class="fleet-field">
                    <label>Tahun kendaraan *</label>
                    <input
                        type="number"
                        name="tahun_kendaraan"
                        min="1950"
                        max="{{ date('Y') }}"
                        value="{{ old('tahun_kendaraan') }}"
                        placeholder="Contoh: 2022"
                        required
                    >
                </div>

                <div class="fleet-field span-2">
                    <label>Catatan kendaraan</label>
                    <textarea name="catatan" rows="2" placeholder="Contoh: Servis rutin, kondisi interior, atau catatan lain">{{ old('catatan') }}</textarea>
                </div>

                <div class="fleet-field">
                    <label>Harga sewa per hari (Rp) *</label>
                    <input
                        type="number"
                        name="harga_sewa"
                        min="0"
                        step="1000"
                        value="{{ old('harga_sewa') }}"
                        placeholder="Contoh: 350000"
                        required
                    >
                </div>

                <div class="fleet-field">
                    <label>Status ketersediaan *</label>
                    <select name="status_ketersediaan" required>
                        <option value="tersedia" @selected(old('status_ketersediaan', 'tersedia') === 'tersedia')>
                            Tersedia
                        </option>
                        <option value="disewa" @selected(old('status_ketersediaan') === 'disewa')>
                            Disewa
                        </option>
                        <option value="perawatan" @selected(old('status_ketersediaan') === 'perawatan')>
                            Perawatan
                        </option>
                    </select>
                </div>

                <div class="fleet-field">
                    <label>Link Gambar (Google Drive)</label>
                    <input
                        type="text"
                        name="gambar"
                        value="{{ old('gambar') }}"
                        placeholder="https://drive.google.com/file/d/..."
                        maxlength="1000"
                    >
                    <small class="fleet-help">
                        Tempel tautan gambar Google Drive yang sudah disetel publik.
                    </small>
                </div>

            </div>

            <div class="fleet-form-footer">
                <button class="fleet-btn-add" type="submit">
                    ＋ Tambahkan Unit Armada
                </button>
            </div>
        </form>
    </section>

    {{-- HEADER DAFTAR --}}
    <div class="fleet-list-heading">
        <div>
            <h2>Daftar Unit Kendaraan</h2>
            <p>Rincian atribut fisik dan status operasional seluruh unit armada.</p>
        </div>
    </div>

    {{-- TABEL ARMADA --}}
    <section class="fleet-table-card">

        <div class="fleet-table-top">
            <strong>Data Unit Armada</strong>
            <span>{{ $armadas->count() }} unit tersimpan</span>
        </div>

        <div class="fleet-table-scroll">
            <table class="fleet-table">

                <thead>
                    <tr>
                        <th>Informasi Kendaraan</th>
                        <th>Plat Nomor</th>
                        <th>Tipe</th>
                        <th>Atribut Unit</th>
                        <th>Harga / Hari</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($armadas as $a)

                        <tr>

                            {{-- NAMA KENDARAAN --}}
                            <td>
                                <div class="fleet-vehicle">
                                    <strong>{{ $a->nama_kendaraan }}</strong>
                                    <small>ID Unit #{{ $a->id_armada }}</small>
                                </div>
                            </td>

                            {{-- PLAT NOMOR --}}
                            <td>
                                <span class="fleet-plate">
                                    {{ $a->plat_nomor ?? 'Belum diisi' }}
                                </span>
                            </td>

                            {{-- TIPE --}}
                            <td>
                                <span class="fleet-type">
                                    {{ $a->tipe }}
                                </span>
                            </td>

                            {{-- ATRIBUT UNIT --}}
                            <td>
                                <div class="fleet-specs">
                                    <span>Transmisi: <strong>{{ $a->transmisi ?? '-' }}</strong></span>
                                    <span>Warna: <strong>{{ $a->warna ?? '-' }}</strong></span>
                                    <span>Tahun: <strong>{{ $a->tahun_kendaraan ?? '-' }}</strong></span>
                                    <span>Kapasitas: <strong>{{ $a->estimasi_kapasitas ? $a->estimasi_kapasitas . ' Orang' : '-' }}</strong></span>
                                    @if($a->catatan)
                                        <span>Catatan: <strong>{{ $a->catatan }}</strong></span>
                                    @endif
                                </div>
                            </td>

                            {{-- HARGA --}}
                            <td>
                                <span class="fleet-price">
                                    Rp{{ number_format($a->harga_sewa, 0, ',', '.') }}
                                </span>
                            </td>

                            {{-- STATUS --}}
                            <td>
                                <form
                                    method="POST"
                                    action="{{ route('admin.armada.status', $a) }}"
                                    class="fleet-status-form"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <select
                                        name="status_ketersediaan"
                                        class="fleet-status-select"
                                    >
                                        <option value="tersedia"
                                            @selected($a->status_ketersediaan === 'tersedia')>
                                            Tersedia
                                        </option>

                                        <option value="disewa"
                                            @selected($a->status_ketersediaan === 'disewa')>
                                            Disewa
                                        </option>

                                        <option value="perawatan"
                                            @selected($a->status_ketersediaan === 'perawatan')>
                                            Perawatan
                                        </option>
                                    </select>

                                    <button type="submit" class="fleet-btn-save" style="width:100%;">
                                        Simpan Status
                                    </button>
                                </form>
                            </td>

                            {{-- AKSI --}}
                            <td>
                                <a href="{{ route('admin.armada.edit', $a) }}" class="fleet-btn-save" style="display:inline-flex;text-decoration:none;margin-right:6px;">Edit</a>
                                <form
                                    method="POST"
                                    action="{{ route('admin.armada.delete', $a) }}"
                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus unit {{ $a->nama_kendaraan }} ({{ $a->plat_nomor }})?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button class="fleet-btn-delete" type="submit">
                                        Hapus
                                    </button>
                                </form>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="fleet-empty">
                                    <div class="fleet-empty-icon">▦</div>
                                    <strong>Belum Ada Unit Kendaraan</strong>
                                    <p>Tambahkan unit armada pertama untuk mulai mengelola kendaraan.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>
    </section>

</div>

@endsection