@extends('layouts.app')

@section('title', 'Bank Sampah RT')
@section('page_title', 'Bank Sampah & Tabungan Lingkungan Warga')

@section('content')
<div class="grid grid-2" style="margin-bottom: 24px;">
    <div class="card metric-card">
        <div class="metric-icon" style="background: var(--gradient-emerald);">
            <i class="fa-solid fa-recycle"></i>
        </div>
        <div class="metric-value" style="color: #34d399;">Rp {{ number_format($myBalance, 0, ',', '.') }}</div>
        <div class="metric-sub">{{ auth()->user()->isWarga() ? 'Total Tabungan Sampah Saya' : 'Total Saldo Bank Sampah Seluruh Warga' }}</div>
    </div>

    <div class="card metric-card">
        <div class="metric-icon" style="background: var(--gradient-amber);">
            <i class="fa-solid fa-scale-unbalanced"></i>
        </div>
        <div class="metric-value" style="color: #fbbf24;">{{ number_format($myWeight, 1, ',', '.') }} Kg</div>
        <div class="metric-sub">{{ auth()->user()->isWarga() ? 'Total Berat Sampah Disetor' : 'Total Daur Ulang Terkumpul' }}</div>
    </div>
</div>

@if(in_array(auth()->user()->role, ['superadmin', 'bendahara']))
<div style="margin-bottom: 20px;">
    <button onclick="document.getElementById('modal-setor-sampah').style.display='flex';" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Catat Penimbangan / Setoran Sampah
    </button>
</div>
@endif

<div class="card">
    <div class="card-header">
        <div class="card-title"><i class="fa-solid fa-list" style="color: #34d399;"></i> Riwayat Setoran Penimbangan Sampah</div>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Nama Warga</th>
                    <th>Jenis Sampah</th>
                    <th>Berat (Kg)</th>
                    <th>Harga / Kg</th>
                    <th>Total Kredit (Rp)</th>
                    <th>Petugas Timbang</th>
                </tr>
            </thead>
            <tbody>
                @forelse($entries as $e)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($e->entry_date)->format('d/m/Y') }}</td>
                    <td><strong>{{ $e->user->name ?? '-' }}</strong></td>
                    <td><span class="badge badge-success">{{ $e->waste_type }}</span></td>
                    <td>{{ number_format($e->weight_kg, 1, ',', '.') }} Kg</td>
                    <td>Rp {{ number_format($e->price_per_kg, 0, ',', '.') }}</td>
                    <td style="font-weight: 800; color: #34d399;">+ Rp {{ number_format($e->total_amount, 0, ',', '.') }}</td>
                    <td>{{ $e->recorder->name ?? 'Petugas' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 30px;">Belum ada catatan setoran bank sampah.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Input Bank Sampah -->
@if(in_array(auth()->user()->role, ['superadmin', 'bendahara']))
<div id="modal-setor-sampah" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.7); backdrop-filter: blur(5px); z-index: 1000; align-items:center; justify-content:center;">
    <div class="card" style="width: 100%; max-width: 500px;">
        <div class="card-header">
            <div class="card-title">Input Penimbangan Bank Sampah</div>
            <button onclick="document.getElementById('modal-setor-sampah').style.display='none';" class="btn btn-secondary" style="padding: 4px 8px;">&times;</button>
        </div>
        <form action="{{ route('bank_sampah.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Pilih Warga Penyetor</label>
                <select name="user_id" class="form-control" required>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->address }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Kategori Jenis Sampah</label>
                <select name="waste_type" class="form-control" required>
                    <option value="Plastik & Botol">Plastik & Botol (Rp 3.000 / kg)</option>
                    <option value="Kardus & Kertas">Kardus & Kertas (Rp 2.000 / kg)</option>
                    <option value="Besi & Logam">Besi & Logam (Rp 5.000 / kg)</option>
                    <option value="Minyak Jelantah">Minyak Jelantah (Rp 6.000 / kg)</option>
                </select>
            </div>
            <div class="grid grid-2" style="gap: 12px;">
                <div class="form-group">
                    <label>Berat (Kg)</label>
                    <input type="number" step="0.1" name="weight_kg" class="form-control" placeholder="2.5" required>
                </div>
                <div class="form-group">
                    <label>Harga per Kg (Rp)</label>
                    <input type="number" name="price_per_kg" class="form-control" value="3000" required>
                </div>
            </div>
            <div class="form-group">
                <label>Tanggal Timbang</label>
                <input type="date" name="entry_date" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                <button type="button" onclick="document.getElementById('modal-setor-sampah').style.display='none';" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Setoran</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
