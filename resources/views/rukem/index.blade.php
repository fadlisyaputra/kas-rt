@extends('layouts.app')

@section('title', 'Rukem & Dana Sosial')
@section('page_title', 'Rukun Kematian & Bantuan Duka Cita Warga')

@section('content')
<div class="grid grid-2" style="margin-bottom: 24px;">
    <div class="card metric-card">
        <div class="metric-icon" style="background: var(--gradient-accent);">
            <i class="fa-solid fa-hand-holding-heart"></i>
        </div>
        <div class="metric-value" style="color: #818cf8;">Rp {{ number_format($totalDanaRukem, 0, ',', '.') }}</div>
        <div class="metric-sub">Saldo Kas Rukun Kematian (Rukem) RT 01</div>
    </div>
</div>

@if(in_array(auth()->user()->role, ['superadmin', 'bendahara', 'rt', 'warga']))
<div style="margin-bottom: 20px;">
    <button onclick="document.getElementById('modal-tambah-rukem').style.display='flex';" class="btn btn-primary">
        @if(auth()->user()->role == 'warga')
            <i class="fa-solid fa-hand-holding-heart"></i> Beri Uang Santunan / Iuran Duka
        @else
            <i class="fa-solid fa-plus"></i> Catat Iuran / Disbursment Duka Cita
        @endif
    </button>
</div>
@endif

<div class="card">
    <div class="card-header">
        <div class="card-title"><i class="fa-solid fa-receipt" style="color: var(--primary);"></i> Transaksi Mutasi Dana Rukem</div>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Jenis Transaksi</th>
                    <th>Almarhum / Penyetor</th>
                    <th>Nominal</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($iuranDuka as $idk)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($idk->transaction_date)->format('d/m/Y') }}</td>
                    <td><span class="badge badge-success">Iuran Duka (+)</span></td>
                    <td>{{ $idk->user->name ?? 'Warga' }}</td>
                    <td style="font-weight: 700; color: #34d399;">+ Rp {{ number_format($idk->amount, 0, ',', '.') }}</td>
                    <td>{{ $idk->description }}</td>
                </tr>
                @endforeach

                @foreach($santunan as $snt)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($snt->transaction_date)->format('d/m/Y') }}</td>
                    <td><span class="badge badge-danger">Santunan Disalurkan (-)</span></td>
                    <td><strong>{{ $snt->deceased_name }}</strong></td>
                    <td style="font-weight: 700; color: #f87171;">- Rp {{ number_format($snt->amount, 0, ',', '.') }}</td>
                    <td>{{ $snt->description }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Input Rukem -->
@if(in_array(auth()->user()->role, ['superadmin', 'bendahara', 'rt', 'warga']))
<div id="modal-tambah-rukem" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.7); backdrop-filter: blur(5px); z-index: 1000; align-items:center; justify-content:center;">
    <div class="card" style="width: 100%; max-width: 500px;">
        <div class="card-header">
            <div class="card-title">Input Transaksi Kas Rukem</div>
            <button onclick="document.getElementById('modal-tambah-rukem').style.display='none';" class="btn btn-secondary" style="padding: 4px 8px;">&times;</button>
        </div>
        <form action="{{ route('rukem.store') }}" method="POST">
            @csrf
            @if(auth()->user()->role == 'warga')
                <input type="hidden" name="type" value="iuran_duka">
                <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                <div class="form-group">
                    <label>Jenis Transaksi</label>
                    <input type="text" class="form-control" value="Memberikan Uang Santunan / Iuran Duka" readonly>
                </div>
            @else
                <div class="form-group">
                    <label>Jenis Mutasi</label>
                    <select name="type" class="form-control" required>
                        <option value="iuran_duka">Pemasukan Iuran Duka (+)</option>
                        <option value="santunan_disalurkan">Penyaluran Santunan Duka Cita (-)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Pilih Warga Penyetor (Jika Iuran)</label>
                    <select name="user_id" class="form-control">
                        <option value="">-- Kosongkan Jika Santunan --</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Nama Almarhum / Almarhumah (Jika Santunan)</label>
                    <input type="text" name="deceased_name" class="form-control" placeholder="Contoh: Alm. Bpk. Sastro">
                </div>
            @endif
            <div class="grid grid-2" style="gap: 12px;">
                <div class="form-group">
                    <label>Nominal (Rp)</label>
                    <input type="number" name="amount" class="form-control" placeholder="20000" required>
                </div>
                <div class="form-group">
                    <label>Tanggal Transaksi</label>
                    <input type="date" name="transaction_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
            </div>
            <div class="form-group">
                <label>Keterangan Uraian</label>
                <textarea name="description" class="form-control" rows="2" required></textarea>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                <button type="button" onclick="document.getElementById('modal-tambah-rukem').style.display='none';" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
