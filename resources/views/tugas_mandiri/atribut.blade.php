@extends('tugas_mandiri.layout')

@section('title', 'Kategori, Set & Rarity - ARGHOST TCG Admin')

@section('head')
<style>
    .attr-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; align-items: start; }
    .attr-card { background: white; border-radius: 12px; padding: 20px; border: 1px solid #e5e7eb; box-shadow: 0 2px 10px rgba(0,0,0,0.03); }
    .attr-card h2 { margin: 0 0 14px; font-size: 16px; color: #111827; padding-bottom: 10px; border-bottom: 1px solid #f3f4f6; }
    .add-row { display: flex; gap: 8px; margin-bottom: 16px; }
    .add-row input { flex: 1; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 13px; background: #f9fafb; }
    .btn-add-sm { padding: 9px 14px; background: #facc15; color: #111827; border: none; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; white-space: nowrap; }
    .btn-add-sm:hover { background: #eab308; }
    .attr-list { list-style: none; padding: 0; margin: 0; max-height: 360px; overflow-y: auto; }
    .attr-item { display: flex; justify-content: space-between; align-items: center; padding: 9px 4px; border-bottom: 1px solid #f3f4f6; font-size: 13px; color: #374151; }
    .attr-item:last-child { border-bottom: none; }
    .btn-del-sm { background: transparent; border: none; color: #ef4444; font-size: 12px; font-weight: 600; cursor: pointer; padding: 4px 8px; border-radius: 6px; }
    .btn-del-sm:hover { background: #fef2f2; }
</style>
@endsection

@section('content')
<div class="page-header">
    <h1>Kategori, Set &amp; Rarity</h1>
    <p>Tambah atau hapus pilihan Kategori, Set / Booster, dan Rarity yang dipakai di Produk &amp; Filter Laporan</p>
</div>

<div class="attr-grid">
    <!-- Kolom 1: Kategori Produk -->
    <div class="attr-card">
        <h2>Kategori Produk</h2>
        <form method="POST" action="{{ url('/inventaris/admin/atribut') }}" class="add-row">
            @csrf
            <input type="hidden" name="type" value="kategori">
            <input type="text" name="name" placeholder="Tambah kategori baru..." required>
            <button type="submit" class="btn-add-sm">+ Tambah</button>
        </form>
        <ul class="attr-list">
            @foreach ($kategoris as $item)
                <li class="attr-item">
                    <span>{{ $item->name }}</span>
                    <form method="POST" action="{{ url('/inventaris/admin/atribut/' . $item->id) }}" onsubmit="return confirm('Hapus kategori {{ $item->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-del-sm">Hapus</button>
                    </form>
                </li>
            @endforeach
        </ul>
    </div>

    <!-- Kolom 2: Set / Booster -->
    <div class="attr-card">
        <h2>Set / Booster</h2>
        <form method="POST" action="{{ url('/inventaris/admin/atribut') }}" class="add-row">
            @csrf
            <input type="hidden" name="type" value="set_booster">
            <input type="text" name="name" placeholder="Contoh: Rarity Collection 3" required>
            <button type="submit" class="btn-add-sm">+ Tambah</button>
        </form>
        <ul class="attr-list">
            @foreach ($sets as $item)
                <li class="attr-item">
                    <span>{{ $item->name }}</span>
                    <form method="POST" action="{{ url('/inventaris/admin/atribut/' . $item->id) }}" onsubmit="return confirm('Hapus set {{ $item->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-del-sm">Hapus</button>
                    </form>
                </li>
            @endforeach
        </ul>
    </div>

    <!-- Kolom 3: Rarity Kartu -->
    <div class="attr-card">
        <h2>Rarity Kartu</h2>
        <form method="POST" action="{{ url('/inventaris/admin/atribut') }}" class="add-row">
            @csrf
            <input type="hidden" name="type" value="rarity">
            <input type="text" name="name" placeholder="Tambah rarity baru..." required>
            <button type="submit" class="btn-add-sm">+ Tambah</button>
        </form>
        <ul class="attr-list">
            @foreach ($rarities as $item)
                <li class="attr-item">
                    <span>{{ $item->name }}</span>
                    <form method="POST" action="{{ url('/inventaris/admin/atribut/' . $item->id) }}" onsubmit="return confirm('Hapus rarity {{ $item->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-del-sm">Hapus</button>
                    </form>
                </li>
            @endforeach
        </ul>
    </div>
</div>
@endsection
