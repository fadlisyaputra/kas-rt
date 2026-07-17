@extends('layouts.app')

@section('title', 'Aspirasi & Keluhan Warga')
@section('page_title', 'Kotak Aspirasi, Masukan & Aduan Warga')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 style="font-size: 18px; font-weight: 700; color: #fff;">Forum Suara & Keluhan Warga</h2>
        <p style="font-size: 13px; color: var(--text-muted);">Sampaikan kritik, saran, laporan fasilitas, demi perbaikan RT 01 bersama.</p>
    </div>

    <button onclick="document.getElementById('modal-tambah-aspirasi').style.display='flex';" class="btn btn-primary">
        <i class="fa-solid fa-paper-plane"></i> Kirim Aspirasi / Laporan
    </button>
</div>

<div class="grid grid-2">
    @forelse($complaints as $c)
    <div class="card">
        <div class="card-header" style="margin-bottom: 8px;">
            <span class="badge badge-pending">{{ $c->category }}</span>
            <span class="badge {{ $c->status === 'resolved' ? 'badge-success' : 'badge-pending' }}">{{ strtoupper($c->status) }}</span>
        </div>

        <h3 style="font-size: 16px; font-weight: 800; color: #fff; margin-bottom: 6px;">{{ $c->title }}</h3>
        <p style="font-size: 13px; color: #cbd5e1; line-height: 1.5; margin-bottom: 12px;">{{ $c->content }}</p>

        <div style="font-size: 11px; color: var(--text-muted); margin-bottom: 12px;">
            Oleh: <strong>{{ $c->user->name ?? 'Warga' }}</strong> &bull; {{ $c->created_at->diffForHumans() }}
        </div>

        @if($c->response_notes)
        <div style="background: rgba(15, 23, 42, 0.7); border-left: 3px solid #34d399; padding: 10px 14px; border-radius: 8px; font-size: 12px; margin-top: 10px;">
            <strong style="color: #34d399;"><i class="fa-solid fa-reply"></i> Tanggapan Pengurus ({{ $c->responder->name ?? 'RT' }}):</strong>
            <p style="color: #e2e8f0; margin-top: 4px;">{{ $c->response_notes }}</p>
        </div>
        @elseif(in_array(auth()->user()->role, ['superadmin', 'rt']))
        <form action="{{ route('aspirasi.respond', $c->id) }}" method="POST" style="margin-top: 12px;">
            @csrf
            <div style="display: flex; gap: 8px;">
                <input type="text" name="response_notes" class="form-control" style="font-size: 12px;" placeholder="Ketik tindak lanjut pengurus..." required>
                <select name="status" class="form-control" style="width: auto; font-size: 11px;">
                    <option value="resolved">Selesai</option>
                    <option value="in_progress">Diproses</option>
                </select>
                <button type="submit" class="btn btn-success" style="padding: 4px 10px; font-size: 11px;">Kirim</button>
            </div>
        </form>
        @endif
    </div>
    @empty
    <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 40px; color: var(--text-muted);">
        <p>Belum ada aspirasi terdaftar.</p>
    </div>
    @endforelse
</div>

<!-- Modal Aspirasi -->
<div id="modal-tambah-aspirasi" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.7); backdrop-filter: blur(5px); z-index: 1000; align-items:center; justify-content:center;">
    <div class="card" style="width: 100%; max-width: 500px;">
        <div class="card-header">
            <div class="card-title">Kirim Aspirasi / Laporan Masukan</div>
            <button onclick="document.getElementById('modal-tambah-aspirasi').style.display='none';" class="btn btn-secondary" style="padding: 4px 8px;">&times;</button>
        </div>
        <form action="{{ route('aspirasi.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Judul Laporan / Aspirasi</label>
                <input type="text" name="title" class="form-control" placeholder="Contoh: Perbaikan Lampu Jalan Gang 3" required>
            </div>
            <div class="form-group">
                <label>Kategori Masukan</label>
                <select name="category" class="form-control" required>
                    <option value="Fasilitas Umum">Fasilitas Umum</option>
                    <option value="Kebersihan">Kebersihan & Sampah</option>
                    <option value="Keamanan">Keamanan & Ronda</option>
                    <option value="Usulan Warga">Usulan / Program Warga</option>
                </select>
            </div>
            <div class="form-group">
                <label>Rincian Isi Aspirasi</label>
                <textarea name="content" class="form-control" rows="4" placeholder="Jelaskan secara detail..." required></textarea>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                <button type="button" onclick="document.getElementById('modal-tambah-aspirasi').style.display='none';" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">Kirim Aspirasi</button>
            </div>
        </form>
    </div>
</div>
@endsection
