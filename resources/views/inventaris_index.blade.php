<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas 17 - Laporan Inventaris Lab Komputer</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; padding: 30px; color: #2d3748; }
        .container { max-width: 1060px; margin: auto; background: white; padding: 28px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; color: #1a365d; border-bottom: 3px solid #2b6cb0; padding-bottom: 12px; }
        .subtitle { color: #4a5568; margin-top: -6px; margin-bottom: 18px; font-size: 14px; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px; background: #f7fafc; padding: 15px; border-radius: 8px; border: 1px solid #e2e8f0; }
        .filter-group { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; }
        select { padding: 8px 12px; border-radius: 6px; border: 1px solid #cbd5e0; background: white; }
        .btn { padding: 8px 14px; border-radius: 6px; text-decoration: none; color: white; font-size: 13px; font-weight: 600; border: none; cursor: pointer; display: inline-block; }
        .btn-home { background: #718096; margin-bottom: 12px; }
        .btn-filter { background: #2d3748; }
        .btn-preview { background: #dd6b20; }
        .btn-pdf { background: #e53e3e; }
        .btn-excel { background: #2f855a; }
        .btn-print { background: #3182ce; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 11px 12px; border: 1px solid #e2e8f0; text-align: left; }
        th { background: #1a365d; color: white; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .badge { padding: 4px 10px; border-radius: 12px; color: white; font-size: 12px; font-weight: 600; display: inline-block; }
        .bg-baik { background: #38a169; }
        .bg-perbaikan { background: #d69e2e; }
        .bg-rusak { background: #e53e3e; }
        .summary-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 12px; margin-top: 22px; }
        .summary-card { background: #ebf8ff; border-left: 4px solid #2b6cb0; padding: 14px; border-radius: 6px; }
        .summary-card span { display: block; font-size: 12px; color: #4a5568; }
        .summary-card b { font-size: 17px; color: #1a365d; }

        @media print {
            .no-print { display: none !important; }
            body { background: white; padding: 0; }
            .container { box-shadow: none; max-width: 100%; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="no-print">
            <a href="{{ url('/') }}" class="btn btn-home">&larr; Kembali ke Menu</a>
        </div>

        <h2>Laporan Inventaris Aset Laboratorium Komputer</h2>
        <p class="subtitle">
            Filter Aktif &mdash; Kategori: <b>{{ $kategori_aktif }}</b> | Kondisi: <b>{{ $kondisi_aktif }}</b>
        </p>

        @php
            $queryParams = http_build_query([
                'kategori' => $kategori_aktif,
                'kondisi' => $kondisi_aktif,
            ]);
        @endphp

        <div class="toolbar no-print">
            <form method="GET" action="{{ url('/inventaris-laporan') }}" class="filter-group">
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
                <a href="{{ url('/inventaris-laporan/pdf?' . $queryParams . '&mode=stream') }}" target="_blank" class="btn btn-preview">Preview PDF</a>
                <a href="{{ url('/inventaris-laporan/pdf?' . $queryParams . '&mode=download') }}" class="btn btn-pdf">Download PDF</a>
                <a href="{{ url('/inventaris-laporan/excel?' . $queryParams) }}" class="btn btn-excel">Export Excel (CSV)</a>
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
                        <td colspan="8" class="text-center">Tidak ada data inventaris yang sesuai dengan filter.</td>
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
</body>
</html>
