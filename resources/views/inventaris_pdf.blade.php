<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dokumen Resmi Laporan Stok ARGHOST TCG</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #222; }
        .kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 16px; }
        .kop-surat h2 { margin: 0; font-size: 17px; text-transform: uppercase; }
        .kop-surat h4 { margin: 4px 0; font-size: 13px; font-weight: normal; }
        .kop-surat p { margin: 2px 0; font-size: 10px; color: #555; }
        .meta-info { width: 100%; margin-bottom: 12px; }
        .meta-info td { padding: 3px 0; border: none; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .data-table th, .data-table td { border: 1px solid #333; padding: 7px; text-align: left; }
        .data-table th { background-color: #111827; color: #ffffff; text-align: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .total-row { background-color: #f2f2f2; font-weight: bold; }
        .ttd-table { width: 100%; margin-top: 32px; }
        .ttd-table td { border: none; text-align: center; width: 50%; vertical-align: top; }
        .ruang-ttd { height: 60px; }
    </style>
</head>
<body>
    <!-- KOP SURAT INSTANSI / TOKO -->
    <div class="kop-surat">
        <h2>ARGHOST TCG STORE &amp; INVENTORY</h2>
        <h4>Laporan Rekapitulasi Stok Kartu &amp; Produk Yu-Gi-Oh! TCG</h4>
        <p>Tangerang Selatan | Website: https://cardghost.my.id | Email: admin@arghost-tcg.id</p>
    </div>

    <!-- INFORMASI LAPORAN -->
    <table class="meta-info">
        <tr>
            <td style="width: 18%;"><b>Filter Kategori</b></td>
            <td style="width: 32%;">: {{ $kategori_aktif }}</td>
            <td style="width: 18%;"><b>Tanggal Cetak</b></td>
            <td style="width: 32%;">: {{ $tanggal_cetak }}</td>
        </tr>
        <tr>
            <td><b>Filter Kondisi</b></td>
            <td>: {{ $kondisi_aktif }}</td>
            <td><b>Status Dokumen</b></td>
            <td>: Resmi (Sistem Inventaris ARGHOST TCG)</td>
        </tr>
    </table>

    <!-- TABEL DATA UTAMA -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 11%;">Kode</th>
                <th style="width: 23%;">Nama Produk</th>
                <th style="width: 11%;">Kategori</th>
                <th style="width: 13%;">Set / Booster</th>
                <th style="width: 12%;">Kondisi</th>
                <th style="width: 6%;">Stok</th>
                <th style="width: 10%;">Harga</th>
                <th style="width: 10%;">Total Nilai</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($inventaris as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $item['kode'] }}</td>
                    <td>{{ $item['nama'] }}</td>
                    <td class="text-center">{{ $item['kategori'] }}</td>
                    <td class="text-center">{{ $item['set_booster'] }}</td>
                    <td class="text-center">{{ $item['kondisi'] }}</td>
                    <td class="text-center">{{ $item['jumlah'] }}</td>
                    <td class="text-right">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item['jumlah'] * $item['harga'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data produk yang sesuai filter.</td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="6" class="text-right">Total Unit Stok (Prima: {{ $rekap['unit_baik'] }} | LP/Damaged: {{ $rekap['unit_bermasalah'] }})</td>
                <td class="text-center">{{ $rekap['total_unit'] }}</td>
                <td class="text-right">TOTAL ASET</td>
                <td class="text-right">Rp {{ number_format($rekap['total_nilai'], 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <!-- KOLOM TANDA TANGAN PENGESAHAN -->
    <table class="ttd-table">
        <tr>
            <td>
                Mengetahui,<br>
                <b>Owner ARGHOST TCG</b>
                <div class="ruang-ttd"></div>
                <u><b>( ........................................ )</b></u>
            </td>
            <td>
                Tangerang Selatan, {{ $tanggal_cetak }}<br>
                <b>Admin Gudang &amp; Stok</b>
                <div class="ruang-ttd"></div>
                <u><b>( ........................................ )</b></u>
            </td>
        </tr>
    </table>
</body>
</html>
