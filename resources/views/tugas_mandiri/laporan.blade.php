@extends('tugas_mandiri.layout')

@section('title', 'Laporan & Export - ARGHOST TCG Admin')

@section('head')
<style>
    .toolbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 18px; background: #f8fafc; padding: 14px; border-radius: 10px; border: 1px solid #e2e8f0; }
    .filter-group { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; }
    select { padding: 8px 12px; border-radius: 6px; border: 1px solid #cbd5e1; background: white; font-size: 13px; }
    .btn { padding: 8px 14px; border-radius: 6px; text-decoration: none; color: white; font-size: 13px; font-weight: 600; border: none; cursor: pointer; display: inline-block; }
    .btn-filter { background: #1e293b; }
    .btn-preview { background: #dd6b20; }
    .btn-pdf { background: #dc2626; }
    .btn-excel { background: #16a34a; }
    .btn-print { background: #2563eb; }

    table { width: 100%; border-collapse: collapse; font-size: 13px; }
    th, td { padding: 11px 12px; border: 1px solid #e2e8f0; text-align: left; }
    th { background: #111827; color: white; }
    .text-center { text-align: center; }
    .text-right { text-align: right; }

    .badge { padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600; display: inline-block; }
    .bg-prima { background: #dcfce7; color: #166534; }
    .bg-lp { background: #fef3c7; color: #92400e; }
    .bg-damaged { background: #fee2e2; color: #991b1b; }

    .summary-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; margin-top: 20px; }
    .summary-card { background: #f0f9ff; border-left: 4px solid #0284c7; padding: 14px; border-radius: 8px; }
    .summary-card span { display: block; font-size: 12px; color: #475569; }
    .summary-card b { font-size: 16px; color: #0f172a; }
</style>
@endsection

@section('content')
<div class="page-header">
    <h1>Laporan Stok &amp; Aset ARGHOST TCG</h1>
    <p>Filter aktif &mdash; Kategori: <b>{{ $kategori_aktif }}</b> | Kondisi: <b>{{ $kondisi_aktif }}</b></p>
</div>

@php
    $queryParams = http_build_query([
        'kategori' => $kategori_aktif,
        'kondisi' => $kondisi_aktif,
    ]);
@endphp

<div class="card">
    <div class="toolbar no-print">
        <form method="GET" action="{{ url('/inventaris/admin/laporan') }}" class="filter-group">
            <label><b>Kategori:</b></label>
            <select name="kategori">
                <option value="Semua" {{ $kategori_aktif == 'Semua' ? 'selected' : '' }}>Semua Kategori</option>
                <option value="Singles" {{ $kategori_aktif == 'Singles' ? 'selected' : '' }}>Singles</option>
                <option value="Sealed Box" {{ $kategori_aktif == 'Sealed Box' ? 'selected' : '' }}>Sealed Box</option>
                <option value="Booster Pack" {{ $kategori_aktif == 'Booster Pack' ? 'selected' : '' }}>Booster Pack</option>
                <option value="Core Deck" {{ $kategori_aktif == 'Core Deck' ? 'selected' : '' }}>Core Deck</option>
                <option value="Accessories" {{ $kategori_aktif == 'Accessories' ? 'selected' : '' }}>Accessories</option>
            </select>

            <label><b>Kondisi:</b></label>
            <select name="kondisi">
                <option value="Semua" {{ $kondisi_aktif == 'Semua' ? 'selected' : '' }}>Semua Kondisi</option>
                <option value="Near Mint" {{ $kondisi_aktif == 'Near Mint' ? 'selected' : '' }}>Near Mint</option>
                <option value="Lightly Played" {{ $kondisi_aktif == 'Lightly Played' ? 'selected' : '' }}>Lightly Played</option>
                <option value="Brand New Sealed" {{ $kondisi_aktif == 'Brand New Sealed' ? 'selected' : '' }}>Brand New Sealed</option>
                <option value="Damaged" {{ $kondisi_aktif == 'Damaged' ? 'selected' : '' }}>Damaged</option>
            </select>

            <button type="submit" class="btn btn-filter">Terapkan Filter</button>
        </form>

        <div class="filter-group">
            <a href="{{ url('/inventaris/admin/laporan/pdf?' . $queryParams . '&mode=stream') }}" target="_blank" class="btn btn-preview">Preview PDF</a>
            <a href="{{ url('/inventaris/admin/laporan/pdf?' . $queryParams . '&mode=download') }}" class="btn btn-pdf">Download PDF</a>
            <a href="{{ url('/inventaris/admin/laporan/excel?' . $queryParams) }}" class="btn btn-excel">Export Excel (CSV)</a>
            <button onclick="window.print()" class="btn btn-print">Cetak Langsung</button>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Kode Kartu</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Set / Booster</th>
                <th>Rarity</th>
                <th class="text-center">Kondisi</th>
                <th class="text-center">Stok</th>
                <th class="text-right">Harga Satuan</th>
                <th class="text-right">Total Nilai</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($inventaris as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td><b>{{ $item['kode'] }}</b></td>
                    <td>{{ $item['nama'] }}</td>
                    <td>{{ $item['kategori'] }}</td>
                    <td>{{ $item['set_booster'] }}</td>
                    <td>{{ $item['rarity'] }}</td>
                    <td class="text-center">
                        @if (in_array($item['kondisi'], ['Near Mint', 'Brand New Sealed']))
                            <span class="badge bg-prima">{{ $item['kondisi'] }}</span>
                        @elseif ($item['kondisi'] === 'Lightly Played')
                            <span class="badge bg-lp">{{ $item['kondisi'] }}</span>
                        @else
                            <span class="badge bg-damaged">{{ $item['kondisi'] }}</span>
                        @endif
                    </td>
                    <td class="text-center">{{ $item['jumlah'] }} Unit</td>
                    <td class="text-right">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item['jumlah'] * $item['harga'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center">Tidak ada data produk yang sesuai dengan filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary-grid">
        <div class="summary-card">
            <span>Total Jenis Produk</span>
            <b>{{ $rekap['total_jenis'] }} Produk</b>
        </div>
        <div class="summary-card">
            <span>Total Unit Stok</span>
            <b>{{ $rekap['total_unit'] }} Unit</b>
        </div>
        <div class="summary-card">
            <span>Stok Prima (NM/Sealed) / Lainnya</span>
            <b>{{ $rekap['unit_baik'] }} Prima / {{ $rekap['unit_bermasalah'] }} LP-Dmg</b>
        </div>
        <div class="summary-card">
            <span>Total Nilai Aset Stok</span>
            <b>Rp {{ number_format($rekap['total_nilai'], 0, ',', '.') }}</b>
        </div>
    </div>
</div>
@endsection
