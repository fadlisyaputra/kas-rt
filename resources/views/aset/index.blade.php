@extends('layouts.app')

@section('title', 'Aset & Inventaris RT')
@section('page_title', 'Inventaris Peralatan & Peminjaman Aset RT 01')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 style="font-size: 18px; font-weight: 700; color: #fff;">Manajemen Inventaris & Peminjaman Barang</h2>
        <p style="font-size: 13px; color: var(--text-muted);">Pinjam tenda, kursi, sound system, dan peralatan milik RT 01.</p>
    </div>

    <div style="display: flex; gap: 8px;">
        <button onclick="document.getElementById('modal-pinjam-aset').style.display='flex';" class="btn btn-primary">
            <i class="fa-solid fa-hand-holding"></i> Ajukan Pinjam Barang
        </button>
        @if(in_array(auth()->user()->role, ['superadmin', 'bendahara', 'rt']))
        <button onclick="document.getElementById('modal-tambah-aset').style.display='flex';" class="btn btn-success">
            <i class="fa-solid fa-plus"></i> Tambah Master Aset
        </button>
        @endif
    </div>
</div>

<!-- Asset Catalog -->
<div class="grid grid-3" style="margin-bottom: 30px;">
    @foreach($assets as $a)
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
            <div style="font-weight: 700; font-size: 16px; color: #fff;">{{ $a->name }}</div>
            <span class="badge badge-pending">{{ $a->asset_code }}</span>
        </div>
        <div style="font-size: 13px; color: var(--text-muted); margin-bottom: 12px;">Kategori: {{ $a->category }} &bull; Kondisi: <strong>{{ $a->condition }}</strong></div>
        <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 700; background: rgba(15, 23, 42, 0.6); padding: 10px 14px; border-radius: 8px;">
            <span>Total: {{ $a->total_qty }} Unit</span>
            <span style="color: #34d399;">Tersedia: {{ $a->available_qty }} Unit</span>
        </div>
    </div>
    @endforeach
</div>

<!-- Peminjaman Table -->
<div class="card">
    <div class="card-header">
        <div class="card-title"><i class="fa-solid fa-clock-rotate-left" style="color: #38bdf8;"></i> Catatan & Status Peminjaman Aset</div>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Peminjam</th>
                    <th>Barang Aset</th>
                    <th>Jumlah</th>
                    <th>Tgl Pinjam</th>
                    <th>Rencana Kembali</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    @if(in_array(auth()->user()->role, ['superadmin', 'bendahara', 'rt']))
                    <th>Aksi Pengurus</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $l)
                <tr>
                    <td><strong>{{ $l->user->name ?? '-' }}</strong></td>
                    <td>{{ $l->asset->name ?? '-' }}</td>
                    <td>{{ $l->qty }} Unit</td>
                    <td>{{ \Carbon\Carbon::parse($l->borrow_date)->format('d/m/Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($l->return_date_expected)->format('d/m/Y') }}</td>
                    <td>{{ $l->purpose }}</td>
                    <td>
                        @if($l->status === 'borrowed')
                            <span class="badge badge-pending">Sedang Dipinjam</span>
                        @elseif($l->status === 'returned')
                            <span class="badge badge-success">Dikembalikan</span>
                        @elseif($l->status === 'pending')
                            <span class="badge badge-pending">Pending Approval</span>
                        @else
                            <span class="badge badge-danger">Ditolak</span>
                        @endif
                    </td>
                    @if(in_array(auth()->user()->role, ['superadmin', 'bendahara', 'rt']))
                    <td>
                        @if($l->status === 'pending')
                        <form action="{{ route('aset.verify_loan', $l->id) }}" method="POST" style="display: flex; gap: 4px;">
                            @csrf
                            <button type="submit" name="action" value="approve" class="btn btn-success" style="padding: 3px 8px; font-size: 11px;">Setujui Pinjam</button>
                            <button type="submit" name="action" value="reject" class="btn btn-danger" style="padding: 3px 8px; font-size: 11px;">Tolak</button>
                        </form>
                        @elseif($l->status === 'borrowed')
                        <form action="{{ route('aset.verify_loan', $l->id) }}" method="POST">
                            @csrf
                            <button type="submit" name="action" value="return" class="btn btn-primary" style="padding: 3px 8px; font-size: 11px;">Proses Kembalikan</button>
                        </form>
                        @else
                        <small style="color: var(--text-muted);">Selesai</small>
                        @endif
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align: center; color: var(--text-muted); padding: 30px;">Belum ada riwayat peminjaman aset.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Master Aset -->
@if(in_array(auth()->user()->role, ['superadmin', 'bendahara', 'rt']))
<div id="modal-tambah-aset" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.7); backdrop-filter: blur(5px); z-index: 1000; align-items:center; justify-content:center;">
    <div class="card" style="width: 100%; max-width: 500px;">
        <div class="card-header">
            <div class="card-title">Tambah Barang Aset Inventaris Baru</div>
            <button onclick="document.getElementById('modal-tambah-aset').style.display='none';" class="btn btn-secondary" style="padding: 4px 8px;">&times;</button>
        </div>
        <form action="{{ route('aset.store_asset') }}" method="POST">
            @csrf
            <div class="grid grid-2" style="gap: 12px;">
                <div class="form-group">
                    <label>Kode Aset</label>
                    <input type="text" name="asset_code" class="form-control" placeholder="AST-003" required>
                </div>
                <div class="form-group">
                    <label>Nama Barang Aset</label>
                    <input type="text" name="name" class="form-control" placeholder="Tenda 4x6" required>
                </div>
            </div>
            <div class="grid grid-2" style="gap: 12px;">
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="category" class="form-control" required>
                        <option value="Tenda & Terpal">Tenda & Terpal</option>
                        <option value="Mebel & Kursi">Mebel & Kursi</option>
                        <option value="Audio System">Audio System</option>
                        <option value="Peralatan Kebersihan">Peralatan Kebersihan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Jumlah Total Unit</label>
                    <input type="number" name="total_qty" class="form-control" placeholder="10" required>
                </div>
            </div>
            <div class="form-group">
                <label>Kondisi Barang</label>
                <input type="text" name="condition" class="form-control" value="Baik" required>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                <button type="button" onclick="document.getElementById('modal-tambah-aset').style.display='none';" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Aset</button>
            </div>
        </form>
    </div>
</div>
@endif

<!-- Modal Pinjam Aset -->
<div id="modal-pinjam-aset" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.7); backdrop-filter: blur(5px); z-index: 1000; align-items:center; justify-content:center;">
    <div class="card" style="width: 100%; max-width: 500px;">
        <div class="card-header">
            <div class="card-title">Form Pinjam Aset RT</div>
            <button onclick="document.getElementById('modal-pinjam-aset').style.display='none';" class="btn btn-secondary" style="padding: 4px 8px;">&times;</button>
        </div>
        <form action="{{ route('aset.store_loan') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Pilih Barang Aset</label>
                <select name="aset_inventory_id" class="form-control" required>
                    @foreach($assets as $ast)
                        <option value="{{ $ast->id }}">{{ $ast->name }} (Sisa {{ $ast->available_qty }} Unit)</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Jumlah Unit Dipinjam</label>
                <input type="number" name="qty" class="form-control" value="1" min="1" required>
            </div>
            <div class="grid grid-2" style="gap: 12px;">
                <div class="form-group">
                    <label>Tanggal Pinjam</label>
                    <input type="date" name="borrow_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="form-group">
                    <label>Estimasi Kembali</label>
                    <input type="date" name="return_date_expected" class="form-control" value="{{ date('Y-m-d', strtotime('+2 days')) }}" required>
                </div>
            </div>
            <div class="form-group">
                <label>Keperluan Acara</label>
                <textarea name="purpose" class="form-control" rows="2" placeholder="Untuk acara syukuran / rapat..." required></textarea>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                <button type="button" onclick="document.getElementById('modal-pinjam-aset').style.display='none';" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">Kirim Permohonan Pinjam</button>
            </div>
        </form>
    </div>
</div>
@endsection
