@extends('tugas_mandiri.layout')

@section('title', 'Dashboard - Inventory System')

@section('head')
<style>
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-bottom: 24px; }
    .stat-card { background: white; border-radius: 12px; padding: 18px 20px; border: 1px solid #e5e7eb; border-left: 4px solid #f59e0b; box-shadow: 0 2px 8px rgba(0,0,0,0.03); }
    .stat-card.green { border-left-color: #10b981; }
    .stat-card.red { border-left-color: #ef4444; }
    .stat-card.blue { border-left-color: #3b82f6; }
    .stat-val { font-size: 24px; font-weight: 800; color: #111827; margin-bottom: 4px; }
    .stat-label { font-size: 13px; color: #6b7280; }

    .card-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; }
    .card-head h2 { margin: 0; font-size: 17px; color: #111827; }
    .card-head a { color: #2563eb; text-decoration: none; font-size: 13px; font-weight: 600; }

    table { width: 100%; border-collapse: collapse; font-size: 14px; }
    th { text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #6b7280; padding: 10px 12px; border-bottom: 1px solid #e5e7eb; }
    td { padding: 12px; border-bottom: 1px solid #f3f4f6; color: #1f2937; }
    .badge { padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600; display: inline-block; }
    .bg-baik { background: #dcfce7; color: #166534; }
    .bg-perbaikan { background: #fef3c7; color: #92400e; }
    .bg-rusak { background: #fee2e2; color: #991b1b; }
    .text-right { text-align: right; }
</style>
@endsection

@section('content')
<div class="page-header">
    <h1>Dashboard</h1>
    <p>Ringkasan inventaris aset Laboratorium Komputer (Database MySQL)</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-val">{{ $totalJenis }}</div>
        <div class="stat-label">Total Jenis Barang</div>
    </div>
    <div class="stat-card green">
        <div class="stat-val">Rp {{ number_format($totalNilaiAset, 0, ',', '.') }}</div>
        <div class="stat-label">Total Nilai Aset</div>
    </div>
    <div class="stat-card red">
        <div class="stat-val">{{ $perluPerhatian }}</div>
        <div class="stat-label">Perlu Perbaikan / Stok Menipis</div>
    </div>
    <div class="stat-card blue">
        <div class="stat-val">{{ $totalUnit }} Unit</div>
        <div class="stat-label">Total Unit Tersedia</div>
    </div>
</div>

<div class="card">
    <div class="card-head">
        <h2>Barang Inventaris Terbaru</h2>
        <a href="{{ url('/inventaris/admin/stok') }}">Kelola Semua &rarr;</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Supplier</th>
                <th>Stok</th>
                <th>Kondisi</th>
                <th class="text-right">Total Nilai</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($recentItems as $item)
                <tr>
                    <td><b>{{ $item->kode }}</b></td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->supplier ?? '-' }}</td>
                    <td>{{ $item->stok }} Unit</td>
                    <td>
                        @if ($item->kondisi === 'Baik')
                            <span class="badge bg-baik">Baik</span>
                        @elseif ($item->kondisi === 'Perlu Perbaikan')
                            <span class="badge bg-perbaikan">Perlu Perbaikan</span>
                        @else
                            <span class="badge bg-rusak">Rusak</span>
                        @endif
                    </td>
                    <td class="text-right"><b>Rp {{ number_format($item->stok * $item->harga, 0, ',', '.') }}</b></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="card">
    <div class="card-head">
        <h2>Ringkasan per Kategori</h2>
        <a href="{{ url('/inventaris/admin/laporan') }}">Buka Laporan &amp; Export &rarr;</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Kategori</th>
                <th>Jumlah Jenis</th>
                <th>Total Unit</th>
                <th class="text-right">Total Nilai Aset</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kategoriRingkasan as $kat)
                <tr>
                    <td><b>{{ $kat['kategori'] }}</b></td>
                    <td>{{ $kat['jenis'] }} Jenis</td>
                    <td>{{ $kat['unit'] }} Unit</td>
                    <td class="text-right">Rp {{ number_format($kat['nilai'], 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
