@extends('layouts.app')

@section('title', 'Koperasi Warga')
@section('page_title', 'Koperasi & Tabungan Simpan Pinjam Warga')

@section('content')
<div class="grid grid-2" style="margin-bottom: 24px;">
    <div class="card metric-card">
        <div class="metric-icon" style="background: var(--gradient-emerald);">
            <i class="fa-solid fa-piggy-bank"></i>
        </div>
        <div class="metric-value" style="color: #34d399;">Rp {{ number_format($totalSimpanan, 0, ',', '.') }}</div>
        <div class="metric-sub">Total Akumulasi Simpanan Koperasi Warga</div>
    </div>

    <div class="card metric-card">
        <div class="metric-icon" style="background: var(--gradient-accent);">
            <i class="fa-solid fa-hand-holding-dollar"></i>
        </div>
        <div class="metric-value" style="color: #818cf8;">Rp {{ number_format($totalPinjamanActive, 0, ',', '.') }}</div>
        <div class="metric-sub">Total Pinjaman Aktif Disalurkan</div>
    </div>
</div>

<div style="display: flex; gap: 12px; margin-bottom: 24px;">
    @if(auth()->user()->isWarga())
    <button onclick="document.getElementById('modal-pinjaman').style.display='flex';" class="btn btn-primary">
        <i class="fa-solid fa-hand-holding-medical"></i> Ajukan Pinjaman Koperasi
    </button>
    @endif

    @if(in_array(auth()->user()->role, ['superadmin', 'bendahara']))
    <button onclick="document.getElementById('modal-simpanan').style.display='flex';" class="btn btn-success">
        <i class="fa-solid fa-circle-plus"></i> Catat Setoran Simpanan Warga
    </button>
    @endif
</div>

<div class="grid grid-2">
    <!-- Simpanan Table -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-vault" style="color: #34d399;"></i> Catatan Simpanan Warga</div>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Tgl</th>
                        <th>Warga</th>
                        <th>Jenis</th>
                        <th>Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($savings as $s)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($s->transaction_date)->format('d/m/Y') }}</td>
                        <td>{{ $s->user->name ?? '-' }}</td>
                        <td><span class="badge badge-success">{{ strtoupper(str_replace('_', ' ', $s->type)) }}</span></td>
                        <td style="font-weight: 700; color: #34d399;">Rp {{ number_format($s->amount, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pinjaman Table -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-file-invoice-dollar" style="color: #818cf8;"></i> Daftar Pengajuan Pinjaman</div>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Warga</th>
                        <th>Pinjaman</th>
                        <th>Angsuran/Bln</th>
                        <th>Status</th>
                        @if(in_array(auth()->user()->role, ['superadmin', 'bendahara']))
                        <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($loans as $l)
                    <tr>
                        <td>
                            <strong>{{ $l->user->name ?? '-' }}</strong><br>
                            <small style="color: var(--text-muted);">Tenor {{ $l->tenor_months }} Bln</small>
                        </td>
                        <td>Rp {{ number_format($l->amount, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($l->monthly_installment, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $l->status === 'approved' ? 'badge-success' : ($l->status === 'pending' ? 'badge-pending' : 'badge-danger') }}">
                                {{ strtoupper($l->status) }}
                            </span>
                        </td>
                        @if(in_array(auth()->user()->role, ['superadmin', 'bendahara']))
                        <td>
                            @if($l->status === 'pending')
                            <form action="{{ route('koperasi.verify_loan', $l->id) }}" method="POST" style="display: flex; gap: 4px;">
                                @csrf
                                <button type="submit" name="action" value="approve" class="btn btn-success" style="padding: 4px 8px; font-size: 11px;">Setujui</button>
                                <button type="submit" name="action" value="reject" class="btn btn-danger" style="padding: 4px 8px; font-size: 11px;">Tolak</button>
                            </form>
                            @else
                            <small style="color: var(--text-muted);">Selesai</small>
                            @endif
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Simpanan -->
@if(in_array(auth()->user()->role, ['superadmin', 'bendahara']))
<div id="modal-simpanan" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.7); backdrop-filter: blur(5px); z-index: 1000; align-items:center; justify-content:center;">
    <div class="card" style="width: 100%; max-width: 500px;">
        <div class="card-header">
            <div class="card-title">Catat Setoran Simpanan Koperasi</div>
            <button onclick="document.getElementById('modal-simpanan').style.display='none';" class="btn btn-secondary" style="padding: 4px 8px;">&times;</button>
        </div>
        <form action="{{ route('koperasi.store_saving') }}" method="POST">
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
                <label>Jenis Simpanan</label>
                <select name="type" class="form-control" required>
                    <option value="simpanan_wajib">Simpanan Wajib</option>
                    <option value="simpanan_sukarela">Simpanan Sukarela</option>
                    <option value="simpanan_pokok">Simpanan Pokok</option>
                </select>
            </div>
            <div class="form-group">
                <label>Nominal Setoran (Rp)</label>
                <input type="number" name="amount" class="form-control" placeholder="25000" required>
            </div>
            <div class="form-group">
                <label>Tanggal Setor</label>
                <input type="date" name="transaction_date" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                <button type="button" onclick="document.getElementById('modal-simpanan').style.display='none';" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-success">Simpan Setoran</button>
            </div>
        </form>
    </div>
</div>
@endif

<!-- Modal Pinjaman -->
<div id="modal-pinjaman" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.7); backdrop-filter: blur(5px); z-index: 1000; align-items:center; justify-content:center;">
    <div class="card" style="width: 100%; max-width: 500px;">
        <div class="card-header">
            <div class="card-title">Form Pengajuan Pinjaman Koperasi</div>
            <button onclick="document.getElementById('modal-pinjaman').style.display='none';" class="btn btn-secondary" style="padding: 4px 8px;">&times;</button>
        </div>
        <form action="{{ route('koperasi.store_loan') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Jumlah Pinjaman (Rp)</label>
                <input type="number" name="amount" class="form-control" placeholder="1000000" required>
            </div>
            <div class="form-group">
                <label>Tenor Angsuran (Bulan)</label>
                <select name="tenor_months" class="form-control" required>
                    <option value="3">3 Bulan</option>
                    <option value="6" selected>6 Bulan</option>
                    <option value="12">12 Bulan</option>
                </select>
            </div>
            <div class="form-group">
                <label>Tujuan / Alasan Pinjaman</label>
                <textarea name="reason" class="form-control" rows="3" placeholder="Untuk modal usaha / pendidikan / darurat..." required></textarea>
            </div>
            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                <button type="button" onclick="document.getElementById('modal-pinjaman').style.display='none';" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">Kirim Pengajuan</button>
            </div>
        </form>
    </div>
</div>
@endsection
