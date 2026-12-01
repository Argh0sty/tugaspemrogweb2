@extends('tugas_mandiri.layout')

@section('title', 'Produk & Stok - Inventory System')

@section('head')
<style>
    .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; margin-bottom: 14px; }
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

    .inline-input { width: 95px; padding: 6px 8px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 13px; }
    .inline-select { padding: 6px 8px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 12px; }
    .btn-save { background: #1e293b; color: white; border: none; padding: 6px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; }
    .btn-del { background: #dc2626; color: white; border: none; padding: 6px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; }
    .badge { padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600; display: inline-block; }
    .bg-baik { background: #dcfce7; color: #166534; }
    .bg-perbaikan { background: #fef3c7; color: #92400e; }
    .bg-rusak { background: #fee2e2; color: #991b1b; }
</style>
@endsection

@section('content')
<div class="page-header">
    <h1>Produk &amp; Stok Inventaris</h1>
    <p>Tambah, perbarui stok/harga/kondisi, atau hapus data barang inventaris di MySQL</p>
</div>

<div class="card">
    <h2 style="margin-top:0; font-size:17px; margin-bottom:16px;">+ Tambah Barang Baru</h2>
    <form method="POST" action="{{ url('/inventaris/admin/stok') }}">
        @csrf
        <div class="form-grid">
            <div class="form-group">
                <label>Nama Barang *</label>
                <input type="text" name="nama" placeholder="Contoh: Monitor LG 24 Inch" required>
            </div>
            <div class="form-group">
                <label>Kode Aset *</label>
                <input type="text" name="kode" placeholder="Contoh: INV-LAB-009" required>
            </div>
            <div class="form-group">
                <label>Kategori *</label>
                <select name="kategori" required>
                    <option value="Perangkat Keras">Perangkat Keras</option>
                    <option value="Jaringan">Jaringan</option>
                    <option value="Aksesoris">Aksesoris</option>
                </select>
            </div>
            <div class="form-group">
                <label>Supplier</label>
                <input type="text" name="supplier" placeholder="Contoh: PT Nusantara Komputer">
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label>Kondisi *</label>
                <select name="kondisi" required>
                    <option value="Baik">Baik</option>
                    <option value="Perlu Perbaikan">Perlu Perbaikan</option>
                    <option value="Rusak">Rusak</option>
                </select>
            </div>
            <div class="form-group">
                <label>Harga Satuan (Rp) *</label>
                <input type="number" name="harga" min="0" value="100000" required>
            </div>
            <div class="form-group">
                <label>Stok Awal *</label>
                <input type="number" name="stok" min="0" value="1" required>
            </div>
        </div>

        <div class="form-group" style="margin-bottom:14px;">
            <label>Deskripsi Barang (Opsional)</label>
            <textarea name="deskripsi" rows="2" placeholder="Isi keterangan atau lokasi penempatan barang..."></textarea>
        </div>

        <button type="submit" class="btn-add">+ Tambah Barang</button>
    </form>
</div>

<div class="card">
    <div class="table-header">
        <h2>Daftar Barang Inventaris</h2>
        <div class="table-meta">
            Total: <b>{{ $items->count() }} barang</b> | Stok habis: <b style="color:#dc2626;">{{ $totalStokHabis }}</b>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Barang</th>
                <th>Kategori &amp; Supplier</th>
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
                        <small style="color:#6b7280;">{{ $item->kode }}</small>
                        &middot; <a href="{{ url('/inventaris/admin/stok/' . $item->kode) }}" style="font-size:12px; color:#2563eb; text-decoration:none; font-weight:600;">Detail</a>
                        @if ($item->deskripsi)
                            <div style="font-size:12px; color:#6b7280; margin-top:4px;">{{ $item->deskripsi }}</div>
                        @endif
                    </td>
                    <td>
                        {{ $item->kategori }}<br>
                        <small style="color:#6b7280;">{{ $item->supplier ?? '-' }}</small>
                    </td>
                    <td>
                        <form method="POST" action="{{ url('/inventaris/admin/stok/' . $item->id) }}" id="update-{{ $item->id }}">
                            @csrf
                            @method('PUT')
                            <select name="kondisi" class="inline-select">
                                <option value="Baik" {{ $item->kondisi == 'Baik' ? 'selected' : '' }}>Baik</option>
                                <option value="Perlu Perbaikan" {{ $item->kondisi == 'Perlu Perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                                <option value="Rusak" {{ $item->kondisi == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                            </select>
                    </td>
                    <td>
                            <input type="number" name="harga" value="{{ $item->harga }}" min="0" class="inline-input">
                    </td>
                    <td>
                            <input type="number" name="stok" value="{{ $item->stok }}" min="0" class="inline-input" style="width:70px;">
                    </td>
                    <td>
                        @if ($item->stok > 0 && $item->kondisi === 'Baik')
                            <span class="badge bg-baik">Tersedia</span>
                        @elseif ($item->kondisi === 'Perlu Perbaikan')
                            <span class="badge bg-perbaikan">Perlu Perbaikan</span>
                        @else
                            <span class="badge bg-rusak">Bermasalah</span>
                        @endif
                    </td>
                    <td style="white-space:nowrap;">
                            <button type="submit" class="btn-save">Save</button>
                        </form>
                        <form method="POST" action="{{ url('/inventaris/admin/stok/' . $item->id) }}" style="display:inline;" onsubmit="return confirm('Hapus barang {{ $item->kode }}?')">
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
