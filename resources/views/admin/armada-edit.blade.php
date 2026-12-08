@extends('layouts.admin')

@section('title', 'Edit Armada')
@section('page-heading', 'Edit Armada')

@push('styles')
<style>
    .edit-fleet-page { max-width: 1120px; margin: 0 auto; }
    .edit-fleet-heading { display:flex; align-items:flex-end; justify-content:space-between; gap:20px; margin-bottom:24px; }
    .edit-fleet-heading h1 { margin:0 0 7px; color:#202A35; font-size:30px; font-weight:800; letter-spacing:-.8px; }
    .edit-fleet-heading p { margin:0; color:#6B7280; font-size:14px; }
    .edit-fleet-card { padding:28px; border:1px solid #E5E7EB; border-radius:18px; background:#fff; box-shadow:0 8px 24px rgba(32,42,53,.06); }
    .edit-fleet-card-header { display:flex; align-items:center; gap:13px; margin-bottom:24px; padding-bottom:18px; border-bottom:1px solid #F0F0F0; }
    .edit-fleet-icon { display:grid; width:44px; height:44px; place-items:center; border-radius:12px; background:linear-gradient(135deg,#FFF0DF,#FFD6E2); color:#F28C28; font-size:21px; }
    .edit-fleet-card-header h2 { margin:0 0 4px; color:#202A35; font-size:18px; }
    .edit-fleet-card-header p { margin:0; color:#6B7280; font-size:12px; }
    .edit-fleet-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:18px; }
    .edit-fleet-field { display:flex; flex-direction:column; gap:7px; min-width:0; }
    .edit-fleet-field.span-2 { grid-column:span 2; }
    .edit-fleet-field label { color:#202A35; font-size:13px; font-weight:700; }
    .edit-fleet-field input, .edit-fleet-field select, .edit-fleet-field textarea { width:100%; min-height:44px; padding:10px 13px; border:1px solid #E5E7EB; border-radius:10px; background:#fff; color:#202A35; font:inherit; font-size:13px; outline:none; transition:border-color .2s,box-shadow .2s; }
    .edit-fleet-field textarea { min-height:96px; resize:vertical; }
    .edit-fleet-field input:focus, .edit-fleet-field select:focus, .edit-fleet-field textarea:focus { border-color:#F28C28; box-shadow:0 0 0 3px rgba(242,140,40,.14); }
    .edit-fleet-help { color:#6B7280; font-size:11px; }
    .edit-fleet-actions { display:flex; justify-content:flex-end; gap:10px; margin-top:26px; padding-top:20px; border-top:1px solid #E5E7EB; }
    .edit-fleet-actions a, .edit-fleet-actions button { display:inline-flex; min-height:44px; align-items:center; justify-content:center; padding:0 20px; border:0; border-radius:10px; font:inherit; font-size:13px; font-weight:700; text-decoration:none; cursor:pointer; }
    .edit-fleet-actions a { background:#FFF0DF; color:#D97706; }
    .edit-fleet-actions button { background:linear-gradient(135deg,#F7A04A,#F5817A 55%,#EE6A93); color:#fff; box-shadow:0 8px 18px rgba(238,106,147,.24); }
    .edit-fleet-error { margin-bottom:18px; padding:13px 15px; border:1px solid #FECACA; border-radius:10px; background:#FEF2F2; color:#991B1B; font-size:13px; }
    @media(max-width:800px) { .edit-fleet-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } .edit-fleet-field.span-2 { grid-column:span 2; } }
    @media(max-width:600px) { .edit-fleet-heading { align-items:flex-start; flex-direction:column; } .edit-fleet-card { padding:18px; } .edit-fleet-grid { grid-template-columns:1fr; } .edit-fleet-field.span-2 { grid-column:span 1; } .edit-fleet-actions { align-items:stretch; flex-direction:column-reverse; } }
</style>
@endpush

@section('content')
<div class="edit-fleet-page">
    @if($errors->any())
        <div class="edit-fleet-error">⚠️ {{ $errors->first() }}</div>
    @endif

    <div class="edit-fleet-heading">
        <div>
            <h1>Edit Unit Armada</h1>
            <p>Perbarui informasi kendaraan <strong>{{ $armada->nama_kendaraan }}</strong>.</p>
        </div>
        <a href="{{ route('admin.armada') }}" class="edit-fleet-actions" style="margin:0;padding:0;border:0;">
            <span style="display:inline-flex;min-height:44px;align-items:center;padding:0 20px;border-radius:10px;background:#FFF0DF;color:#D97706;font-weight:700;">← Kembali</span>
        </a>
    </div>

    <section class="edit-fleet-card">
        <div class="edit-fleet-card-header">
            <div class="edit-fleet-icon">✎</div>
            <div>
                <h2>Informasi Unit Kendaraan</h2>
                <p>ID Unit #{{ $armada->id_armada }} · Plat {{ $armada->plat_nomor }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.armada.update', $armada) }}">
            @csrf
            @method('PUT')
            <div class="edit-fleet-grid">
                <div class="edit-fleet-field"><label>Nama kendaraan *</label><input name="nama_kendaraan" value="{{ old('nama_kendaraan', $armada->nama_kendaraan) }}" required maxlength="120"></div>
                <div class="edit-fleet-field"><label>Tipe kendaraan *</label><select name="tipe" required>@foreach(['Motor','Mobil','HiAce'] as $tipe)<option value="{{ $tipe }}" @selected(old('tipe', $armada->tipe) === $tipe)>{{ $tipe }}</option>@endforeach</select></div>
                <div class="edit-fleet-field"><label>Plat nomor *</label><input name="plat_nomor" value="{{ old('plat_nomor', $armada->plat_nomor) }}" required maxlength="20" style="text-transform:uppercase"></div>
                <div class="edit-fleet-field"><label>Transmisi *</label><input name="transmisi" value="{{ old('transmisi', $armada->transmisi) }}" required maxlength="40"></div>
                <div class="edit-fleet-field"><label>Warna unit *</label><input name="warna" value="{{ old('warna', $armada->warna) }}" required maxlength="30"></div>
                <div class="edit-fleet-field"><label>Tahun kendaraan *</label><input type="number" name="tahun_kendaraan" value="{{ old('tahun_kendaraan', $armada->tahun_kendaraan) }}" min="1950" max="{{ date('Y') }}" required></div>
                <div class="edit-fleet-field"><label>Kapasitas (Orang) *</label><input type="number" name="estimasi_kapasitas" value="{{ old('estimasi_kapasitas', $armada->estimasi_kapasitas) }}" min="1" max="50" required></div>
                <div class="edit-fleet-field"><label>Harga sewa per hari (Rp) *</label><input type="number" name="harga_sewa" value="{{ old('harga_sewa', $armada->harga_sewa) }}" min="0" step="1000" required></div>
                <div class="edit-fleet-field"><label>Status *</label><select name="status_ketersediaan" required>@foreach(['tersedia'=>'Tersedia','disewa'=>'Disewa','perawatan'=>'Perawatan'] as $value=>$label)<option value="{{ $value }}" @selected(old('status_ketersediaan', $armada->status_ketersediaan) === $value)>{{ $label }}</option>@endforeach</select></div>
                <div class="edit-fleet-field span-2"><label>Catatan kendaraan</label><textarea name="catatan" rows="3" placeholder="Catatan servis atau kondisi unit">{{ old('catatan', $armada->catatan) }}</textarea></div>
                <div class="edit-fleet-field span-2"><label>Link Gambar</label><input name="gambar" value="{{ old('gambar', $armada->gambar) }}" maxlength="1000"></div>
            </div>
            <div class="edit-fleet-actions">
                <a href="{{ route('admin.armada') }}">Batal</a>
                <button type="submit">Simpan Perubahan</button>
            </div>
        </form>
    </section>
</div>
@endsection
