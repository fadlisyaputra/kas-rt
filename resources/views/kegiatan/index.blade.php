@extends('layouts.app')

@section('title', 'Kegiatan & Event RT')
@section('page_title', 'Agenda Kegiatan & Kerja Bakti RT 01')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 style="font-size: 18px; font-weight: 700; color: var(--text-heading);">Agenda & Program Kegiatan Lingkungan</h2>
        <p style="font-size: 13px; color: var(--text-muted);">Jadwal kerja bakti, rapat warga, dan acara peringatan hari besar.</p>
    </div>

    @if(in_array(auth()->user()->role, ['superadmin', 'rt']))
    <button onclick="document.getElementById('modal-tambah-kegiatan').style.display='flex';" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Buat Agenda Kegiatan Baru
    </button>
    @endif
</div>

<div class="grid grid-2">
    @forelse($events as $e)
    <div class="card" style="border-left: 4px solid var(--primary);">
        <div class="card-header" style="margin-bottom: 10px;">
            <span class="badge badge-pending">{{ $e->category }}</span>
            <span class="badge {{ $e->status === 'completed' ? 'badge-success' : 'badge-pending' }}">{{ strtoupper($e->status) }}</span>
        </div>

        <h3 style="font-size: 18px; font-weight: 800; color: var(--text-heading); margin-bottom: 8px;">{{ $e->event_name }}</h3>
        <p style="font-size: 13px; color: var(--text-main); line-height: 1.5; margin-bottom: 14px;">{{ $e->description }}</p>

        <div style="background: var(--bg-input); border: 1px solid var(--border-color); padding: 12px; border-radius: 10px; font-size: 12px; color: var(--text-muted); display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
            <div><i class="fa-solid fa-clock" style="color: var(--primary);"></i> {{ \Carbon\Carbon::parse($e->event_datetime)->format('d M Y H:i') }} WIB</div>
            <div><i class="fa-solid fa-location-dot" style="color: var(--danger);"></i> {{ $e->location }}</div>
            <div><i class="fa-solid fa-wallet" style="color: var(--success);"></i> Anggaran: Rp {{ number_format($e->budget, 0, ',', '.') }}</div>
            <div><i class="fa-solid fa-user" style="color: var(--warning);"></i> Oleh: {{ $e->creator->name ?? 'Pengurus' }}</div>
        </div>
    </div>
    @empty
    <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 40px; color: var(--text-muted);">
        <p>Belum ada agenda kegiatan dibuat.</p>
    </div>
    @endforelse
</div>

<!-- Modal Create Kegiatan -->
@if(in_array(auth()->user()->role, ['superadmin', 'rt']))
<div id="modal-tambah-kegiatan" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.7); backdrop-filter: blur(5px); z-index: 1000; align-items:center; justify-content:center;">
    <div class="card" style="width: 100%; max-width: 500px;">
        <div class="card-header">
            <div class="card-title">Buat Agenda Kegiatan RT Baru</div>
            <button onclick="document.getElementById('modal-tambah-kegiatan').style.display='none';" class="btn btn-secondary" style="padding: 4px 8px;">&times;</button>
        </div>
        <form action="{{ route('kegiatan.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Kegiatan</label>
                <input type="text" name="event_name" class="form-control" placeholder="Contoh: Kerja Bakti Gotong Royong" required>
            </div>
            <div class="grid grid-2" style="gap: 12px;">
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="category" class="form-control" required>
                        <option value="Kerja Bakti">Kerja Bakti</option>
                        <option value="Rapat Warga">Rapat Warga</option>
                        <option value="Senam Bersama">Senam Bersama</option>
                        <option value="Peringatan HUT RI">Peringatan HUT RI</option>
                        <option value="Keagamaan">Keagamaan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Estimasi Anggaran (Rp)</label>
                    <input type="number" name="budget" class="form-control" placeholder="150000">
                </div>
            </div>
            <div class="grid grid-2" style="gap: 12px;">
                <div class="form-group">
                    <label>Waktu & Tanggal</label>
                    <input type="datetime-local" name="event_datetime" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Lokasi Pelaksanaan</label>
                    <input type="text" name="location" class="form-control" placeholder="Pos Ronda / Lapangan" required>
                </div>
            </div>
            <div class="form-group">
                <label>Deskripsi & Instruksi Kegiatan</label>
                <textarea name="description" class="form-control" rows="3" required></textarea>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                <button type="button" onclick="document.getElementById('modal-tambah-kegiatan').style.display='none';" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">Publikasikan Agenda</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
