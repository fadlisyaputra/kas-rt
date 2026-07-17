@extends('layouts.app')

@section('title', 'Layanan Surat Menyurat')
@section('page_title', 'Layanan Online Surat Pengantar RT')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 style="font-size: 18px; font-weight: 700; color: #fff;">Pengajuan & Penerbitan Surat Pengantar</h2>
        <p style="font-size: 13px; color: var(--text-muted);">Buat dan kelola permohonan surat pengantar administrasi warga.</p>
    </div>

    <button onclick="document.getElementById('modal-request-surat').style.display='flex';" class="btn btn-primary">
        <i class="fa-solid fa-file-circle-plus"></i> Buat Pengajuan Surat Online
    </button>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title"><i class="fa-solid fa-list-check" style="color: var(--primary);"></i> Daftar Permohonan Surat Pengantar</div>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Nama Pemohon</th>
                    <th>Jenis Surat</th>
                    <th>Keperluan / Alasan</th>
                    <th>Nomor Resmi Surat</th>
                    <th>Status</th>
                    <th>Tgl Pengajuan</th>
                    @if(in_array(auth()->user()->role, ['superadmin', 'rt']))
                    <th>Aksi Pengurus</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $s)
                <tr>
                    <td>#{{ $s->id }}</td>
                    <td>
                        <strong>{{ $s->user->name ?? '-' }}</strong><br>
                        <small style="color: var(--text-muted);">{{ $s->user->address }}</small>
                    </td>
                    <td><strong>{{ $s->letter_type }}</strong></td>
                    <td>{{ $s->purpose }}</td>
                    <td>
                        @if($s->letter_number)
                            <span class="badge badge-success">{{ $s->letter_number }}</span>
                        @else
                            <small style="color: var(--text-muted);">-</small>
                        @endif
                    </td>
                    <td>
                        @if($s->status === 'approved')
                            <span class="badge badge-success">Disetujui</span>
                        @elseif($s->status === 'pending')
                            <span class="badge badge-pending">Pending Approval</span>
                        @else
                            <span class="badge badge-danger">Ditolak</span>
                        @endif
                    </td>
                    <td>{{ $s->created_at->format('d/m/Y H:i') }}</td>
                    @if(in_array(auth()->user()->role, ['superadmin', 'rt']))
                    <td>
                        @if($s->status === 'pending')
                        <form action="{{ route('surat.verify', $s->id) }}" method="POST" style="display: flex; gap: 4px;">
                            @csrf
                            <button type="submit" name="action" value="approve" class="btn btn-success" style="padding: 4px 8px; font-size: 11px;">Tanda Tangan & Setujui</button>
                            <button type="submit" name="action" value="reject" class="btn btn-danger" style="padding: 4px 8px; font-size: 11px;">Tolak</button>
                        </form>
                        @else
                        <small style="color: var(--text-muted);">Terverifikasi</small>
                        @endif
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align: center; color: var(--text-muted); padding: 30px;">Belum ada permohonan surat pengantar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Request Surat -->
<div id="modal-request-surat" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.7); backdrop-filter: blur(5px); z-index: 1000; align-items:center; justify-content:center;">
    <div class="card" style="width: 100%; max-width: 500px;">
        <div class="card-header">
            <div class="card-title">Form Permohonan Surat Pengantar</div>
            <button onclick="document.getElementById('modal-request-surat').style.display='none';" class="btn btn-secondary" style="padding: 4px 8px;">&times;</button>
        </div>
        <form action="{{ route('surat.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Jenis Surat Pengantar</label>
                <select name="letter_type" class="form-control" required>
                    <option value="Surat Pengantar KTP / KK">Surat Pengantar KTP / KK</option>
                    <option value="Surat Keterangan Domisili">Surat Keterangan Domisili Tempat Tinggal</option>
                    <option value="Surat Keterangan Kurang Mampu (SKTM)">Surat Keterangan Kurang Mampu (SKTM)</option>
                    <option value="Surat Pengantar Pengurusan SKCK">Surat Pengantar Pengurusan SKCK</option>
                    <option value="Surat Keterangan Kematian">Surat Keterangan Kematian</option>
                </select>
            </div>
            <div class="form-group">
                <label>Rincian Keperluan / Alasan</label>
                <textarea name="purpose" class="form-control" rows="4" placeholder="Jelaskan untuk peruntukan dokumen apa..." required></textarea>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                <button type="button" onclick="document.getElementById('modal-request-surat').style.display='none';" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">Kirim Permohonan</button>
            </div>
        </form>
    </div>
</div>
@endsection
