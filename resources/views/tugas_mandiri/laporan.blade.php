@extends('tugas_mandiri.layout')

@section('title', 'Laporan & Export - Inventory System')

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
    .bg-baik { background: #dcfce7; color: #166534; }
    .bg-perbaikan { background: #fef3c7; color: #92400e; }
    .bg-rusak { background: #fee2e2; color: #991b1b; }

    .summary-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; margin-top: 20px; }
    .summary-card { background: #f0f9ff; border-left: 4px solid #0284c7; padding: 14px; border-radius: 8px; }
    .summary-card span { display: block; font-size: 12px; color: #475569; }
    .summary-card b { font-size: 16px; color: #0f172a; }
</style>
@endsection

@section('content')
<div class="page-header">
    <h1>Laporan Inventaris Aset Laboratorium</h1>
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
                <option value="Perangkat Keras" {{ $kategori_aktif == 'Perangkat Keras' ? 'selected' : '' }}>Perangkat Keras</option>
                <option value="Jaringan" {{ $kategori_aktif == 'Jaringan' ? 'selected' : '' }}>Jaringan</option>
                <option value="Aksesoris" {{ $kategori_aktif == 'Aksesoris' ? 'selected' : '' }}>Aksesoris</option>
            </select>

            <label><b>Kondisi:</b></label>
            <select name="kondisi">
                <option value="Semua" {{ $kondisi_aktif == 'Semua' ? 'selected' : '' }}>Semua Kondisi</option>
                <option value="Baik" {{ $kondisi_aktif == 'Baik' ? 'selected' : '' }}>Baik</option>
                <option value="Perlu Perbaikan" {{ $kondisi_aktif == 'Perlu Perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                <option value="Rusak" {{ $kondisi_aktif == 'Rusak' ? 'selected' : '' }}>Rusak</option>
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
                <th>Kode Aset</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Supplier</th>
                <th class="text-center">Kondisi</th>
                <th class="text-center">Jumlah</th>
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
                    <td>{{ $item['supplier'] }}</td>
                    <td class="text-center">
                        @if ($item['kondisi'] === 'Baik')
                            <span class="badge bg-baik">Baik</span>
                        @elseif ($item['kondisi'] === 'Perlu Perbaikan')
                            <span class="badge bg-perbaikan">Perlu Perbaikan</span>
                        @else
                            <span class="badge bg-rusak">Rusak</span>
                        @endif
                    </td>
                    <td class="text-center">{{ $item['jumlah'] }} Unit</td>
                    <td class="text-right">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item['jumlah'] * $item['harga'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data inventaris yang sesuai dengan filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary-grid">
        <div class="summary-card">
            <span>Total Jenis Barang</span>
            <b>{{ $rekap['total_jenis'] }} Jenis</b>
        </div>
        <div class="summary-card">
            <span>Total Unit Keseluruhan</span>
            <b>{{ $rekap['total_unit'] }} Unit</b>
        </div>
        <div class="summary-card">
            <span>Unit Kondisi Baik / Bermasalah</span>
            <b>{{ $rekap['unit_baik'] }} Baik / {{ $rekap['unit_bermasalah'] }} Bermasalah</b>
        </div>
        <div class="summary-card">
            <span>Total Nilai Aset</span>
            <b>Rp {{ number_format($rekap['total_nilai'], 0, ',', '.') }}</b>
        </div>
    </div>
</div>
@endsection
