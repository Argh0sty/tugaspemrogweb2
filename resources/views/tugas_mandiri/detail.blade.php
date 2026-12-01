@extends('tugas_mandiri.layout')

@section('title', 'Detail Produk TCG - ARGHOST Admin')

@section('head')
<style>
    .detail-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; margin-top: 14px; }
    .detail-item { background: #f8fafc; padding: 14px; border-radius: 8px; border: 1px solid #e2e8f0; }
    .detail-item span { display: block; font-size: 12px; color: #64748b; margin-bottom: 4px; }
    .detail-item b { font-size: 15px; color: #0f172a; }
    .alert-warning-box { background: #fef2f2; border-left: 4px solid #dc2626; color: #991b1b; padding: 14px 16px; border-radius: 8px; margin-bottom: 18px; font-size: 14px; }
    .alert-ok-box { background: #ecfdf5; border-left: 4px solid #16a34a; color: #166534; padding: 14px 16px; border-radius: 8px; margin-top: 18px; font-size: 14px; }
    .btn-back { display: inline-block; margin-top: 18px; padding: 9px 16px; background: #1e293b; color: white; text-decoration: none; border-radius: 8px; font-size: 13px; font-weight: 600; }
</style>
@endsection

@section('content')
<div class="page-header">
    <h1>Detail Produk TCG: {{ $item->kode }}</h1>
    <p>Informasi lengkap kartu/produk, perhitungan total nilai stok, dan penanganan error</p>
</div>

<div class="card">
    @if ($pesan_error)
        <div class="alert-warning-box">
            <b>Peringatan Sistem (Tertangkap Blok Try-Catch):</b><br>
            {{ $pesan_error }}
        </div>
    @endif

    <div class="detail-grid">
        <div class="detail-item">
            <span>Kode Kartu / Produk</span>
            <b>{{ $item->kode }}</b>
        </div>
        <div class="detail-item">
            <span>Nama Produk</span>
            <b>{{ $item->nama }}</b>
        </div>
        <div class="detail-item">
            <span>Kategori</span>
            <b>{{ $item->kategori }}</b>
        </div>
        <div class="detail-item">
            <span>Set / Booster</span>
            <b>{{ $item->set_booster ?? '-' }}</b>
        </div>
        <div class="detail-item">
            <span>Rarity &amp; Tipe</span>
            <b>{{ $item->rarity ?? '-' }} ({{ $item->tipe_kartu ?? '-' }})</b>
        </div>
        <div class="detail-item">
            <span>Kondisi</span>
            <b>{{ $item->kondisi }}</b>
        </div>
        <div class="detail-item">
            <span>Stok Tersedia</span>
            <b>{{ $item->stok }} Unit</b>
        </div>
        <div class="detail-item">
            <span>Harga Satuan</span>
            <b>Rp {{ number_format($item->harga, 0, ',', '.') }}</b>
        </div>
    </div>

    @if (!$pesan_error)
        <div class="alert-ok-box">
            <b>Total Nilai Stok Produk Ini:</b> Rp {{ number_format($total_nilai, 0, ',', '.') }}
        </div>
    @endif

    <a href="{{ url('/inventaris/admin/stok') }}" class="btn-back">&laquo; Kembali ke Produk &amp; Stok</a>
</div>
@endsection
