<?php

namespace App\Http\Controllers;

use App\Models\InventarisItem;
use App\Models\TcgAttribute;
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
        $perluPerhatian = $items->filter(fn ($item) => $item->kondisi === 'Damaged' || $item->stok <= 3)->count();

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
            'kategoris' => TcgAttribute::where('type', 'kategori')->orderBy('id')->pluck('name'),
            'sets' => TcgAttribute::where('type', 'set_booster')->orderBy('id')->pluck('name'),
            'rarities' => TcgAttribute::where('type', 'rarity')->orderBy('id')->pluck('name'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:50', 'unique:inventaris_items,kode'],
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'set_booster' => ['nullable', 'string', 'max:120'],
            'rarity' => ['nullable', 'string', 'max:100'],
            'tipe_kartu' => ['nullable', 'string', 'max:80'],
            'supplier' => ['nullable', 'string', 'max:150'],
            'kondisi' => ['required', 'in:Near Mint,Lightly Played,Brand New Sealed,Damaged'],
            'stok' => ['required', 'integer', 'min:0'],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        InventarisItem::create($validated);

        return redirect('/inventaris/admin/stok')
            ->with('success', 'Produk TCG berhasil ditambahkan ke database.');
    }

    public function update(Request $request, InventarisItem $item)
    {
        $validated = $request->validate([
            'kondisi' => ['required', 'in:Near Mint,Lightly Played,Brand New Sealed,Damaged'],
            'stok' => ['required', 'integer', 'min:0'],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $item->update($validated);

        return redirect('/inventaris/admin/stok')
            ->with('success', "Data produk {$item->kode} berhasil diperbarui.");
    }

    public function destroy(InventarisItem $item)
    {
        $kode = $item->kode;
        $item->delete();

        return redirect('/inventaris/admin/stok')
            ->with('success', "Produk {$kode} berhasil dihapus.");
    }

    public function show(Request $request, string $kode)
    {
        $item = InventarisItem::where('kode', $kode)->first();

        if (!$item) {
            Log::warning("Percobaan akses kode kartu/produk tidak terdaftar: {$kode}");
            abort(404, "Produk TCG dengan kode {$kode} tidak ditemukan di database.");
        }

        if ($request->query('debug') === '1') {
            dd([
                'INFO_DEBUG' => 'Memeriksa data produk TCG sebelum perhitungan nilai stok',
                'kode' => $kode,
                'item' => $item->toArray(),
            ]);
        }

        try {
            if ($item->stok <= 0 || $item->harga <= 0) {
                throw new \Exception("Stok atau harga produk {$item->kode} bernilai 0. Total nilai stok tidak dapat dihitung.");
            }

            $total_nilai = $item->stok * $item->harga;

            Log::info("Berhasil menghitung nilai stok produk {$kode}", [
                'stok' => $item->stok,
                'total_nilai' => $total_nilai,
            ]);

            return view('tugas_mandiri.detail', [
                'item' => $item,
                'total_nilai' => $total_nilai,
                'pesan_error' => null,
            ]);
        } catch (\Throwable $e) {
            Log::error("Error perhitungan nilai stok {$kode}: " . $e->getMessage(), [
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

    public function attributesIndex()
    {
        return view('tugas_mandiri.atribut', [
            'kategoris' => TcgAttribute::where('type', 'kategori')->orderBy('id')->get(),
            'sets' => TcgAttribute::where('type', 'set_booster')->orderBy('id')->get(),
            'rarities' => TcgAttribute::where('type', 'rarity')->orderBy('id')->get(),
        ]);
    }

    public function attributesStore(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:kategori,set_booster,rarity'],
            'name' => ['required', 'string', 'max:100'],
        ]);

        $exists = TcgAttribute::where('type', $validated['type'])
            ->where('name', $validated['name'])
            ->exists();

        if ($exists) {
            return redirect('/inventaris/admin/atribut')
                ->withErrors(['name' => "Data '{$validated['name']}' sudah ada."]);
        }

        TcgAttribute::create($validated);

        return redirect('/inventaris/admin/atribut')
            ->with('success', "Berhasil menambahkan '{$validated['name']}'.");
    }

    public function attributesDestroy(TcgAttribute $attribute)
    {
        $name = $attribute->name;
        $attribute->delete();

        return redirect('/inventaris/admin/atribut')
            ->with('success', "Berhasil menghapus '{$name}'.");
    }
}
