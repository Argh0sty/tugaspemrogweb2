@extends('tugas_mandiri.layout')

@section('title', 'Produk & Stok - ARGHOST TCG Admin')

@section('head')
<style>
    .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 14px; margin-bottom: 14px; }
    .form-group label { display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 6px; }
    .form-group input, .form-group select, .form-group textarea {
        width: 100%; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 13px; background: #f9fafb;
    }
    .btn-add {
        width: 100%; padding: 12px; background: #facc15; color: #111827; border: none; border-radius: 8px;
        font-size: 14px; font-weight: 700; cursor: pointer;
    }
    .btn-add:hover { background: #eab308; }

    .table-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; }
    .table-header h2 { margin: 0; font-size: 17px; }
    .table-meta { font-size: 13px; color: #6b7280; }

    table { width: 100%; border-collapse: collapse; font-size: 13px; }
    th { text-align: left; font-size: 11px; text-transform: uppercase; color: #6b7280; padding: 10px; border-bottom: 1px solid #e5e7eb; }
    td { padding: 12px 10px; border-bottom: 1px solid #f3f4f6; vertical-align: top; }

    .inline-input { width: 92px; padding: 6px 8px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 13px; }
    .inline-select { padding: 6px 8px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 12px; }
    .btn-save { background: #1e293b; color: white; border: none; padding: 6px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; }
    .btn-del { background: #dc2626; color: white; border: none; padding: 6px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; }
    .badge { padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600; display: inline-block; }
    .bg-prima { background: #dcfce7; color: #166534; }
    .bg-lp { background: #fef3c7; color: #92400e; }
    .bg-damaged { background: #fee2e2; color: #991b1b; }
</style>
@endsection

@section('content')
<div class="page-header">
    <h1>Produk &amp; Stok</h1>
    <p>Pantau stok dan kelola data kartu serta produk TCG di database MySQL</p>
</div>

<div class="card">
    <h2 style="margin-top:0; font-size:17px; margin-bottom:16px;">+ Tambah Produk Baru</h2>
    <form method="POST" action="{{ url('/inventaris/admin/stok') }}">
        @csrf
        <div class="form-grid">
            <div class="form-group">
                <label>Nama Produk *</label>
                <input type="text" name="nama" placeholder="Contoh: Dark Magician Girl" required>
            </div>
            <div class="form-group">
                <label>Kode Kartu *</label>
                <input type="text" name="kode" placeholder="Contoh: RA01-EN001" required>
            </div>
            <div class="form-group">
                <label>Kategori *</label>
                <select name="kategori" required>
                    <option value="Singles">Singles</option>
                    <option value="Sealed Box">Sealed Box</option>
                    <option value="Booster Pack">Booster Pack</option>
                    <option value="Core Deck">Core Deck</option>
                    <option value="Accessories">Accessories</option>
                </select>
            </div>
            <div class="form-group">
                <label>Set / Booster</label>
                <select name="set_booster">
                    <option value="Chaos Origin AE">Chaos Origin AE</option>
                    <option value="Buster Protocol">Buster Protocol</option>
                    <option value="Rarity Collection 2">Rarity Collection 2</option>
                    <option value="Accessories">Accessories</option>
                </select>
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label>Rarity</label>
                <select name="rarity">
                    <option value="Normal">Normal</option>
                    <option value="Rare">Rare</option>
                    <option value="Super Rare">Super Rare</option>
                    <option value="Ultra Rare">Ultra Rare</option>
                    <option value="Secret Rare">Secret Rare</option>
                    <option value="Ultimate Rare">Ultimate Rare</option>
                    <option value="Collector Rare">Collector Rare</option>
                    <option value="Quarter Century Secret Rare">Quarter Century Secret Rare</option>
                </select>
            </div>
            <div class="form-group">
                <label>Tipe Kartu</label>
                <select name="tipe_kartu">
                    <option value="Monster">Monster</option>
                    <option value="Spell">Spell</option>
                    <option value="Trap">Trap</option>
                    <option value="Sealed">Sealed</option>
                    <option value="Accessories">Accessories</option>
                </select>
            </div>
            <div class="form-group">
                <label>Kondisi *</label>
                <select name="kondisi" required>
                    <option value="Near Mint">Near Mint</option>
                    <option value="Lightly Played">Lightly Played</option>
                    <option value="Brand New Sealed">Brand New Sealed</option>
                    <option value="Damaged">Damaged</option>
                </select>
            </div>
            <div class="form-group">
                <label>Harga (Rp) *</label>
                <input type="number" name="harga" min="0" value="25000" required>
            </div>
            <div class="form-group">
                <label>Stok Awal *</label>
                <input type="number" name="stok" min="0" value="1" required>
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label>Supplier / Sumber</label>
                <input type="text" name="supplier" placeholder="Contoh: PT Hobby Nusantara">
            </div>
            <div class="form-group" style="grid-column: span 2;">
                <label>Deskripsi Produk (Opsional)</label>
                <textarea name="deskripsi" rows="1" placeholder="Isi deskripsi atau efek kartu di sini..."></textarea>
            </div>
        </div>

        <button type="submit" class="btn-add">+ Tambah Produk</button>
    </form>
</div>

<div class="card">
    <div class="table-header">
        <h2>Daftar Produk</h2>
        <div class="table-meta">
            Total: <b>{{ $items->count() }} produk</b> | Stok habis: <b style="color:#dc2626;">{{ $totalStokHabis }}</b>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Produk</th>
                <th>Kategori &amp; Set</th>
                <th>Kondisi</th>
                <th>Harga (Rp)</th>
                <th>Stok</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <b>{{ $item->nama }}</b><br>
                        <small style="color:#6b7280;">{{ $item->kode }} &bull; {{ $item->rarity ?? '-' }}</small>
                        &middot; <a href="{{ url('/inventaris/admin/stok/' . $item->kode) }}" style="font-size:12px; color:#2563eb; text-decoration:none; font-weight:600;">Detail</a>
                        @if ($item->deskripsi)
                            <div style="font-size:12px; color:#6b7280; margin-top:4px;">{{ $item->deskripsi }}</div>
                        @endif
                    </td>
                    <td>
                        {{ $item->kategori }}<br>
                        <small style="color:#6b7280;">{{ $item->set_booster ?? '-' }}</small>
                    </td>
                    <td>
                        <form method="POST" action="{{ url('/inventaris/admin/stok/' . $item->id) }}" id="update-{{ $item->id }}">
                            @csrf
                            @method('PUT')
                            <select name="kondisi" class="inline-select">
                                <option value="Near Mint" {{ $item->kondisi == 'Near Mint' ? 'selected' : '' }}>Near Mint</option>
                                <option value="Lightly Played" {{ $item->kondisi == 'Lightly Played' ? 'selected' : '' }}>Lightly Played</option>
                                <option value="Brand New Sealed" {{ $item->kondisi == 'Brand New Sealed' ? 'selected' : '' }}>Brand New Sealed</option>
                                <option value="Damaged" {{ $item->kondisi == 'Damaged' ? 'selected' : '' }}>Damaged</option>
                            </select>
                    </td>
                    <td>
                            <input type="number" name="harga" value="{{ $item->harga }}" min="0" class="inline-input">
                    </td>
                    <td>
                            <input type="number" name="stok" value="{{ $item->stok }}" min="0" class="inline-input" style="width:66px;">
                    </td>
                    <td>
                        @if ($item->stok > 0 && in_array($item->kondisi, ['Near Mint', 'Brand New Sealed']))
                            <span class="badge bg-prima">Tersedia</span>
                        @elseif ($item->stok > 0 && $item->kondisi === 'Lightly Played')
                            <span class="badge bg-lp">Stok LP</span>
                        @else
                            <span class="badge bg-damaged">Perhatian</span>
                        @endif
                    </td>
                    <td style="white-space:nowrap;">
                            <button type="submit" class="btn-save">Save</button>
                        </form>
                        <form method="POST" action="{{ url('/inventaris/admin/stok/' . $item->id) }}" style="display:inline;" onsubmit="return confirm('Hapus produk {{ $item->kode }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-del">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
