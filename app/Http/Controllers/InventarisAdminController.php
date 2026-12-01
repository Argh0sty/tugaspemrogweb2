<?php

namespace App\Http\Controllers;

use App\Models\InventarisItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class InventarisAdminController extends Controller
{
    public function dashboard()
    {
        $items = InventarisItem::latest()->get();

        $totalJenis = $items->count();
        $totalUnit = $items->sum('stok');
        $totalNilaiAset = $items->sum(fn ($item) => $item->stok * $item->harga);
        $perluPerhatian = $items->filter(fn ($item) => $item->kondisi !== 'Baik' || $item->stok <= 3)->count();

        $kategoriRingkasan = $items->groupBy('kategori')->map(function ($group, $kategori) {
            return [
                'kategori' => $kategori,
                'jenis' => $group->count(),
                'unit' => $group->sum('stok'),
                'nilai' => $group->sum(fn ($item) => $item->stok * $item->harga),
            ];
        })->values();

        return view('tugas_mandiri.dashboard', [
            'totalJenis' => $totalJenis,
            'totalUnit' => $totalUnit,
            'totalNilaiAset' => $totalNilaiAset,
            'perluPerhatian' => $perluPerhatian,
            'recentItems' => $items->take(5),
            'kategoriRingkasan' => $kategoriRingkasan,
        ]);
    }

    public function index()
    {
        $items = InventarisItem::latest()->get();

        return view('tugas_mandiri.inventaris', [
            'items' => $items,
            'totalStokHabis' => $items->where('stok', '<=', 0)->count(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:50', 'unique:inventaris_items,kode'],
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'supplier' => ['nullable', 'string', 'max:150'],
            'kondisi' => ['required', 'in:Baik,Perlu Perbaikan,Rusak'],
            'stok' => ['required', 'integer', 'min:0'],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        InventarisItem::create($validated);

        return redirect('/inventaris/admin/stok')
            ->with('success', 'Barang inventaris berhasil ditambahkan ke database.');
    }

    public function update(Request $request, InventarisItem $item)
    {
        $validated = $request->validate([
            'kondisi' => ['required', 'in:Baik,Perlu Perbaikan,Rusak'],
            'stok' => ['required', 'integer', 'min:0'],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $item->update($validated);

        return redirect('/inventaris/admin/stok')
            ->with('success', "Data barang {$item->kode} berhasil diperbarui.");
    }

    public function destroy(InventarisItem $item)
    {
        $kode = $item->kode;
        $item->delete();

        return redirect('/inventaris/admin/stok')
            ->with('success', "Barang {$kode} berhasil dihapus.");
    }

    public function show(Request $request, string $kode)
    {
        $item = InventarisItem::where('kode', $kode)->first();

        if (!$item) {
            Log::warning("Percobaan akses kode inventaris tidak terdaftar: {$kode}");
            abort(404, "Barang dengan kode {$kode} tidak ditemukan di database inventaris.");
        }

        if ($request->query('debug') === '1') {
            dd([
                'INFO_DEBUG' => 'Memeriksa data inventaris sebelum perhitungan aset',
                'kode' => $kode,
                'item' => $item->toArray(),
            ]);
        }

        try {
            if ($item->stok <= 0 || $item->harga <= 0) {
                throw new \Exception("Stok atau harga barang {$item->kode} bernilai 0. Total nilai aset tidak dapat dihitung.");
            }

            $total_nilai = $item->stok * $item->harga;

            Log::info("Berhasil menghitung nilai aset inventaris {$kode}", [
                'stok' => $item->stok,
                'total_nilai' => $total_nilai,
            ]);

            return view('tugas_mandiri.detail', [
                'item' => $item,
                'total_nilai' => $total_nilai,
                'pesan_error' => null,
            ]);
        } catch (\Throwable $e) {
            Log::error("Error perhitungan aset inventaris {$kode}: " . $e->getMessage(), [
                'file' => $e->getFile(),
                'baris' => $e->getLine(),
            ]);

            return view('tugas_mandiri.detail', [
                'item' => $item,
                'total_nilai' => 0,
                'pesan_error' => $e->getMessage(),
            ]);
        }
    }
}
