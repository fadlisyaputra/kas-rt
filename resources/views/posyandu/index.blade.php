@extends('layouts.app')

@section('title', 'Posyandu Terpadu')
@section('page_title', 'Layanan Posyandu Balita & Kesehatan Lansia')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 style="font-size: 18px; font-weight: 700; color: #fff;">Catatan Kesehatan & Pertumbuhan Posyandu</h2>
        <p style="font-size: 13px; color: var(--text-muted);">Rekapitulasi data pemeriksaan Balita, Ibu Hamil, dan Lansia RT 01.</p>
    </div>

    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        {{-- Warga self-registration button --}}
        <button onclick="document.getElementById('modal-daftar-posyandu').style.display='flex';" class="btn btn-secondary" style="background: rgba(16,185,129,0.12); color: #34d399; border: 1px solid rgba(16,185,129,0.3);">
            <i class="fa-solid fa-clipboard-list"></i> Daftar Posyandu
        </button>

        @if(in_array(auth()->user()->role, ['superadmin', 'rt']))
        <button onclick="document.getElementById('modal-tambah-posyandu').style.display='flex';" class="btn btn-primary">
            <i class="fa-solid fa-notes-medical"></i> Catat Hasil Pemeriksaan
        </button>
        @endif
    </div>
</div>

@if(session('success'))
<div style="padding: 12px 16px; background: rgba(16,185,129,0.12); border: 1px solid rgba(16,185,129,0.3); border-radius: 12px; color: #34d399; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
</div>
@endif

<div class="grid grid-2">
    <!-- Rekap Balita -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-baby" style="color: #38bdf8;"></i> Catatan Pemeriksaan Balita</div>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Tgl</th>
                        <th>Nama Balita</th>
                        <th>Umur</th>
                        <th>Berat/Tinggi</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($balitaRecords as $b)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($b->checkup_date)->format('d/m/Y') }}</td>
                        <td>
                            <strong>{{ $b->patient_name }}</strong><br>
                            <small style="color: var(--text-muted);">Ortu: {{ $b->parent_or_family_name }}</small>
                        </td>
                        <td>{{ $b->age_months_or_years }} Bulan</td>
                        <td>{{ $b->weight_kg ?? '-' }} kg / {{ $b->height_cm ?? '-' }} cm</td>
                        <td>{{ $b->health_notes }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center; color: var(--text-muted); padding: 24px;">Belum ada catatan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Rekap Lansia -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-person-cane" style="color: #fde047;"></i> Catatan Kesehatan Lansia</div>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Tgl</th>
                        <th>Nama Lansia</th>
                        <th>Usia</th>
                        <th>Tekanan Darah</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lansiaRecords as $l)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($l->checkup_date)->format('d/m/Y') }}</td>
                        <td><strong>{{ $l->patient_name }}</strong></td>
                        <td>{{ $l->age_months_or_years }} Thn</td>
                        <td><span class="badge badge-pending">{{ $l->blood_pressure ?? '-' }}</span></td>
                        <td>{{ $l->health_notes }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center; color: var(--text-muted); padding: 24px;">Belum ada catatan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ===== MODAL: Daftar Posyandu (Semua Warga) ===== --}}
<div id="modal-daftar-posyandu" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.7); backdrop-filter: blur(5px); z-index: 1000; align-items:center; justify-content:center;">
    <div class="card" style="width: 100%; max-width: 540px; max-height: 90vh; overflow-y: auto;">
        <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-clipboard-list" style="color: #34d399;"></i> Pendaftaran Posyandu Mandiri</div>
            <button onclick="document.getElementById('modal-daftar-posyandu').style.display='none';" class="btn btn-secondary" style="padding: 4px 8px;">&times;</button>
        </div>

        <div style="padding: 4px 0 16px; margin-bottom: 12px; font-size: 13px; color: var(--text-muted); border-bottom: 1px solid var(--border-color);">
            <i class="fa-solid fa-circle-info" style="color: #38bdf8;"></i>
            Daftarkan diri Anda atau anggota keluarga untuk jadwal posyandu berikutnya. Kader kesehatan akan menghubungi Anda untuk konfirmasi jadwal.
        </div>

        <form action="{{ route('posyandu.register') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Kategori Posyandu</label>
                <select name="category" class="form-control" required id="reg-category" onchange="toggleRegFields(this.value)">
                    <option value="balita">🍼 Balita & Anak (0–5 tahun)</option>
                    <option value="lansia">👴 Lansia (60+ tahun)</option>
                    <option value="ibu_hamil">🤰 Ibu Hamil</option>
                </select>
            </div>

            <div class="grid grid-2" style="gap: 12px;">
                <div class="form-group">
                    <label>Nama Pasien / Peserta</label>
                    <input type="text" name="patient_name" class="form-control" placeholder="Nama lengkap" value="{{ auth()->user()->name }}" required>
                </div>
                <div class="form-group" id="reg-parent-field">
                    <label>Nama Orang Tua / Wali</label>
                    <input type="text" name="parent_or_family_name" class="form-control" placeholder="Nama kepala keluarga" value="{{ auth()->user()->name }}">
                </div>
            </div>

            <div class="grid grid-2" style="gap: 12px;">
                <div class="form-group">
                    <label id="reg-age-label">Umur (Bulan — untuk Balita)</label>
                    <input type="number" name="age_months_or_years" class="form-control" placeholder="Contoh: 18" min="0" value="{{ auth()->user()->umur ?? '' }}" required>
                </div>
                <div class="form-group">
                    <label>Tanggal Kunjungan yang Diinginkan</label>
                    <input type="date" name="checkup_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
            </div>

            <div class="grid grid-2" style="gap: 12px;" id="reg-body-fields">
                <div class="form-group">
                    <label>Berat Badan Terakhir (Kg) <small style="color:var(--text-muted);">opsional</small></label>
                    <input type="number" step="0.1" name="weight_kg" class="form-control" placeholder="Contoh: 11.5">
                </div>
                <div class="form-group">
                    <label>Tinggi Badan Terakhir (Cm) <small style="color:var(--text-muted);">opsional</small></label>
                    <input type="number" step="0.1" name="height_cm" class="form-control" placeholder="Contoh: 82.0">
                </div>
            </div>

            <div class="form-group" id="reg-bp-field" style="display: none;">
                <label>Tekanan Darah Terakhir <small style="color:var(--text-muted);">opsional</small></label>
                <input type="text" name="blood_pressure" class="form-control" placeholder="Contoh: 120/80">
            </div>

            <div class="form-group">
                <label>Keluhan / Catatan Tambahan <small style="color:var(--text-muted);">opsional</small></label>
                <textarea name="health_notes" class="form-control" rows="2" placeholder="Contoh: batuk seminggu, imunisasi rutin, dsb..."></textarea>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                <button type="button" onclick="document.getElementById('modal-daftar-posyandu').style.display='none';" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #10b981, #059669); box-shadow: 0 4px 15px rgba(16,185,129,0.3);">
                    <i class="fa-solid fa-paper-plane"></i> Kirim Pendaftaran
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ===== MODAL: Input Pemeriksaan (Admin/RT Only) ===== --}}
@if(in_array(auth()->user()->role, ['superadmin', 'rt']))
<div id="modal-tambah-posyandu" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.7); backdrop-filter: blur(5px); z-index: 1000; align-items:center; justify-content:center;">
    <div class="card" style="width: 100%; max-width: 500px;">
        <div class="card-header">
            <div class="card-title">Input Hasil Pemeriksaan Posyandu</div>
            <button onclick="document.getElementById('modal-tambah-posyandu').style.display='none';" class="btn btn-secondary" style="padding: 4px 8px;">&times;</button>
        </div>
        <form action="{{ route('posyandu.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Kategori Posyandu</label>
                <select name="category" class="form-control" required>
                    <option value="balita">Balita & Anak</option>
                    <option value="lansia">Lansia</option>
                    <option value="ibu_hamil">Ibu Hamil</option>
                </select>
            </div>
            <div class="grid grid-2" style="gap: 12px;">
                <div class="form-group">
                    <label>Nama Pasien / Warga</label>
                    <input type="text" name="patient_name" class="form-control" placeholder="Contoh: Arkan Santoso" required>
                </div>
                <div class="form-group">
                    <label>Nama Orang Tua / Keluarga</label>
                    <input type="text" name="parent_or_family_name" class="form-control" placeholder="Budi Santoso">
                </div>
            </div>
            <div class="grid grid-3" style="gap: 12px;">
                <div class="form-group">
                    <label>Umur (Bln/Thn)</label>
                    <input type="number" name="age_months_or_years" class="form-control" placeholder="18" required>
                </div>
                <div class="form-group">
                    <label>Berat (Kg)</label>
                    <input type="number" step="0.1" name="weight_kg" class="form-control" placeholder="11.2">
                </div>
                <div class="form-group">
                    <label>Tinggi (Cm)</label>
                    <input type="number" step="0.1" name="height_cm" class="form-control" placeholder="82.5">
                </div>
            </div>
            <div class="form-group">
                <label>Tensi / Tekanan Darah (Khusus Lansia/Ibu Hamil)</label>
                <input type="text" name="blood_pressure" class="form-control" placeholder="120/80">
            </div>
            <div class="form-group">
                <label>Tanggal Periksa</label>
                <input type="date" name="checkup_date" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="form-group">
                <label>Catatan Dokter / Kader Kesehatan</label>
                <textarea name="health_notes" class="form-control" rows="2"></textarea>
            </div>
            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                <button type="button" onclick="document.getElementById('modal-tambah-posyandu').style.display='none';" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Catatan</button>
            </div>
        </form>
    </div>
</div>
@endif

<script>
function toggleRegFields(category) {
    const ageLabel = document.getElementById('reg-age-label');
    const bpField  = document.getElementById('reg-bp-field');
    const parentField = document.getElementById('reg-parent-field');

    if (category === 'balita') {
        ageLabel.textContent = 'Umur (Bulan — untuk Balita)';
        bpField.style.display = 'none';
        parentField.style.display = 'block';
    } else if (category === 'lansia') {
        ageLabel.textContent = 'Usia (Tahun)';
        bpField.style.display = 'block';
        parentField.style.display = 'none';
    } else {
        ageLabel.textContent = 'Usia Kehamilan (Minggu)';
        bpField.style.display = 'block';
        parentField.style.display = 'block';
    }
}
</script>

@endsection

