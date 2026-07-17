@extends('layouts.app')

@section('title', 'Struktur Pengurus RT')
@section('page_title', 'Struktur Organisasi & Pengurus RT 01')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 style="font-size: 18px; font-weight: 700; color: #fff;">Struktur Kepengurusan RT 01 / RW 05</h2>
        <p style="font-size: 13px; color: var(--text-muted);">Daftar pejabat pengurus RT dan Surat Keputusan (SK) penugasan.</p>
    </div>

    @if(in_array(auth()->user()->role, ['superadmin', 'rt']))
    <button onclick="document.getElementById('modal-tambah-pengurus').style.display='flex';" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Tambah Pengurus Baru
    </button>
    @endif
</div>

<div class="grid grid-3" style="margin-bottom: 30px;">
    @foreach($pengurusList as $p)
    <div class="card" style="border-top: 4px solid var(--primary); text-align: center;">
        @if($p->user->avatar)
            <img src="{{ asset($p->user->avatar) }}" alt="{{ $p->user->name }}" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover; margin: 0 auto 12px; border: 2px solid var(--primary); display: block; box-shadow: 0 4px 10px rgba(0,0,0,0.15);">
        @else
            <div class="user-avatar" style="width: 60px; height: 60px; margin: 0 auto 12px; font-size: 20px;">
                {{ strtoupper(substr($p->user->name, 0, 2)) }}
            </div>
        @endif
        <h3 style="font-size: 16px; font-weight: 800; color: #fff; margin-bottom: 4px;">{{ $p->user->name }}</h3>
        <div class="badge badge-success" style="margin-bottom: 12px;">{{ $p->jabatan }}</div>
        <p style="font-size: 12px; color: var(--text-muted); line-height: 1.5;">
            <i class="fa-solid fa-file-contract"></i> {{ $p->sk_number ?? 'SK/RW05/2025/01' }}<br>
            <i class="fa-solid fa-calendar"></i> Tmt: {{ \Carbon\Carbon::parse($p->periode_mulai)->format('d M Y') }}
        </p>

        @if(in_array(auth()->user()->role, ['superadmin', 'rt']))
        <form action="{{ route('pengurus.destroy', $p->id) }}" method="POST" style="margin-top: 14px;" onsubmit="return confirm('Hapus pengurus ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" style="padding: 4px 10px; font-size: 11px;">
                <i class="fa-solid fa-trash"></i> Hapus Jabatan
            </button>
        </form>
        @endif
    </div>
    @endforeach
</div>

@if(in_array(auth()->user()->role, ['superadmin', 'rt']))
<div id="modal-tambah-pengurus" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.7); backdrop-filter: blur(5px); z-index: 1000; align-items:center; justify-content:center;">
    <div class="card" style="width: 100%; max-width: 500px;">
        <div class="card-header">
            <div class="card-title">Tambah Pengurus RT Baru</div>
            <button onclick="document.getElementById('modal-tambah-pengurus').style.display='none';" class="btn btn-secondary" style="padding: 4px 8px;">&times;</button>
        </div>

        <form action="{{ route('pengurus.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Pilih Warga</label>
                <select name="user_id" class="form-control" required>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->address }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Jabatan Pengurus</label>
                <input type="text" name="jabatan" class="form-control" placeholder="Contoh: Ketua RT, Bendahara, Sie Keamanan" required>
            </div>
            <div class="form-group">
                <label>Nomor SK RW/RT</label>
                <input type="text" name="sk_number" class="form-control" placeholder="SK/RW05/2025/03">
            </div>
            <div class="form-group">
                <label>Tanggal Mulai Periode</label>
                <input type="date" name="periode_mulai" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                <button type="button" onclick="document.getElementById('modal-tambah-pengurus').style.display='none';" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Pengurus</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
