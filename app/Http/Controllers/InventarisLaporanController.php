<?php

namespace App\Http\Controllers;

use App\Models\InventarisItem;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InventarisLaporanController extends Controller
{
    /**
     * Ambil data inventaris dari MySQL berdasarkan filter kategori & kondisi.
     */
    private function ambilDataInventaris($kategori = 'Semua', $kondisi = 'Semua')
    {
        $query = InventarisItem::query()->orderBy('kode');

        if ($kategori !== 'Semua') {
            $query->where('kategori', $kategori);
        }

        if ($kondisi !== 'Semua') {
            $query->where('kondisi', $kondisi);
        }

        return $query->get()->map(function ($item) {
            return [
                'kode' => $item->kode,
                'nama' => $item->nama,
                'kategori' => $item->kategori,
                'supplier' => $item->supplier ?? '-',
                'kondisi' => $item->kondisi,
                'jumlah' => $item->stok,
                'harga' => $item->harga,
            ];
        })->all();
    }

    /**
     * Hitung ringkasan total unit, total nilai aset, dan total per kondisi.
     */
    private function hitungRekap(array $inventaris)
    {
        $total_unit = 0;
        $total_nilai = 0;
        $unit_baik = 0;
        $unit_bermasalah = 0;

        foreach ($inventaris as $item) {
            $subtotal = $item['jumlah'] * $item['harga'];
            $total_unit += $item['jumlah'];
            $total_nilai += $subtotal;

            if ($item['kondisi'] === 'Baik') {
                $unit_baik += $item['jumlah'];
            } else {
                $unit_bermasalah += $item['jumlah'];
            }
        }

        return [
            'total_jenis' => count($inventaris),
            'total_unit' => $total_unit,
            'total_nilai' => $total_nilai,
            'unit_baik' => $unit_baik,
            'unit_bermasalah' => $unit_bermasalah,
        ];
    }

    // 1. Halaman Utama Laporan Inventaris (/tugas-mandiri/admin/laporan)
    public function index(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $kondisi = $request->query('kondisi', 'Semua');

        $inventaris = $this->ambilDataInventaris($kategori, $kondisi);
        $rekap = $this->hitungRekap($inventaris);

        return view('tugas_mandiri.laporan', [
            'inventaris' => $inventaris,
            'kategori_aktif' => $kategori,
            'kondisi_aktif' => $kondisi,
            'rekap' => $rekap,
        ]);
    }

    // 2. Export PDF Dokumen Resmi (/tugas-mandiri/admin/laporan/pdf)
    public function exportPdf(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $kondisi = $request->query('kondisi', 'Semua');
        $mode = $request->query('mode', 'download');

        $inventaris = $this->ambilDataInventaris($kategori, $kondisi);
        $rekap = $this->hitungRekap($inventaris);

        $pdf = Pdf::loadView('inventaris_pdf', [
            'inventaris' => $inventaris,
            'kategori_aktif' => $kategori,
            'kondisi_aktif' => $kondisi,
            'rekap' => $rekap,
            'tanggal_cetak' => date('d F Y'),
        ])->setPaper('a4', 'landscape');

        $nama_file = 'Laporan-Inventaris-Lab-' . date('Ymd') . '.pdf';

        if ($mode === 'stream') {
            return $pdf->stream($nama_file);
        }

        return $pdf->download($nama_file);
    }

    // 3. Export Excel / CSV UTF-8 BOM (/tugas-mandiri/admin/laporan/excel)
    public function exportExcel(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $kondisi = $request->query('kondisi', 'Semua');

        $inventaris = $this->ambilDataInventaris($kategori, $kondisi);
        $rekap = $this->hitungRekap($inventaris);

        $nama_file = 'Laporan-Inventaris-Lab-' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$nama_file\"",
        ];

        return response()->streamDownload(function () use ($inventaris, $rekap) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM agar Excel membaca karakter dengan rapi
            fwrite($handle, "\xEF\xBB\xBF");

            // Header Kolom
            fputcsv($handle, [
                'No',
                'Kode Aset',
                'Nama Barang',
                'Kategori',
                'Supplier',
                'Kondisi',
                'Jumlah (Unit)',
                'Harga Satuan (Rp)',
                'Total Nilai (Rp)',
            ], ';');

            // Isi Data
            $no = 1;
            foreach ($inventaris as $row) {
                fputcsv($handle, [
                    $no++,
                    $row['kode'],
                    $row['nama'],
                    $row['kategori'],
                    $row['supplier'],
                    $row['kondisi'],
                    $row['jumlah'],
                    $row['harga'],
                    $row['jumlah'] * $row['harga'],
                ], ';');
            }

            // Rekapitulasi Total
            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', 'TOTAL JENIS BARANG', '', '', '', $rekap['total_jenis'], '', ''], ';');
            fputcsv($handle, ['', '', 'TOTAL UNIT KESELURUHAN', '', '', '', $rekap['total_unit'], '', ''], ';');
            fputcsv($handle, ['', '', 'UNIT KONDISI BAIK', '', '', '', $rekap['unit_baik'], '', ''], ';');
            fputcsv($handle, ['', '', 'UNIT PERLU PERBAIKAN / RUSAK', '', '', '', $rekap['unit_bermasalah'], '', ''], ';');
            fputcsv($handle, ['', '', 'TOTAL NILAI ASET (Rp)', '', '', '', '', '', $rekap['total_nilai']], ';');

            fclose($handle);
        }, $nama_file, $headers);
    }
}
