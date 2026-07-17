@extends('layouts.app')

@section('title', 'Data Warga & Kartu Keluarga')
@section('page_title', 'Direktori Kependudukan & Kartu Keluarga RT 01')

@section('content')
<!-- Header & Action Row -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 style="font-size: 18px; font-weight: 700; color: #fff;">Direktori Keluarga RT 01</h2>
        <p style="font-size: 13px; color: var(--text-muted);">Manajemen data kependudukan per Rukun Tetangga berbasis KK (Kartu Keluarga).</p>
    </div>

    @if(in_array(auth()->user()->role, ['superadmin', 'rt', 'sekretaris', 'bendahara']))
    <button onclick="document.getElementById('modal-tambah-user').style.display='flex';" class="btn btn-primary">
        <i class="fa-solid fa-user-plus"></i> Tambah Anggota / Warga Baru
    </button>
    @endif
</div>

@if(in_array(auth()->user()->role, ['superadmin', 'rt']) && $pendingUsers->count() > 0)
<div class="card" style="border-left: 4px solid var(--warning); margin-bottom: 24px;">
    <div class="card-header" style="margin-bottom: 12px;">
        <div class="card-title" style="color: var(--warning);">
            <i class="fa-solid fa-user-clock"></i> Menunggu Persetujuan Pendaftaran ({{ $pendingUsers->count() }})
        </div>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email / No. HP</th>
                    <th>No. KK / Alamat</th>
                    <th>Foto KTP</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendingUsers as $pu)
                <tr>
                    <td>
                        <strong style="font-size: 14px; color: var(--text-heading);">{{ $pu->name }}</strong>
                        <div style="font-size: 11px; color: var(--text-muted); margin-top: 2px;">
                            Umur: {{ $pu->umur ?? '-' }} Thn &bull; {{ $pu->jenis_kelamin ?? '-' }} &bull; {{ $pu->agama ?? '-' }}
                        </div>
                    </td>
                    <td>
                        <div>{{ $pu->email }}</div>
                        <div style="font-size: 11px; color: var(--text-muted); margin-top: 2px;">{{ $pu->phone ?? '-' }}</div>
                    </td>
                    <td>
                        <div style="font-family: monospace; font-weight: 700;">{{ $pu->no_kk }}</div>
                        <div style="font-size: 11px; color: var(--text-muted); margin-top: 2px;">{{ $pu->address }} &bull; {{ $pu->status_warga }} ({{ $pu->status_kk }})</div>
                    </td>
                    <td>
                        @if($pu->foto_ktp)
                            <a href="{{ asset($pu->foto_ktp) }}" target="_blank" class="btn" style="padding: 4px 8px; font-size: 11px; background: rgba(99, 102, 241, 0.15); color: var(--primary); border: 1px solid rgba(99, 102, 241, 0.3); border-radius: 6px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                                <i class="fa-solid fa-address-card"></i> Lihat KTP
                            </a>
                        @else
                            <span class="badge badge-danger">Tidak ada KTP</span>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; gap: 8px; justify-content: flex-end;">
                            <form action="{{ route('warga.approve', $pu->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success" style="padding: 6px 12px; font-size: 11px; border-radius: 6px; display: inline-flex; align-items: center; gap: 4px;">
                                    <i class="fa-solid fa-check"></i> Setujui
                                </button>
                            </form>
                            <form action="{{ route('warga.reject', $pu->id) }}" method="POST" onsubmit="return confirm('Tolak dan hapus pendaftaran {{ $pu->name }}?');">
                                @csrf
                                <button type="submit" class="btn btn-danger" style="padding: 6px 12px; font-size: 11px; border-radius: 6px; background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.3); display: inline-flex; align-items: center; gap: 4px;">
                                    <i class="fa-solid fa-xmark"></i> Tolak
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<!-- Aggregated Resident Stats -->
<div class="grid grid-4" style="margin-bottom: 24px;">
    <div class="card metric-card" style="border-left: 4px solid var(--primary);">
        <div class="metric-icon" style="background: var(--gradient-accent);">
            <i class="fa-solid fa-users"></i>
        </div>
        <div class="metric-value">{{ $totalWarga }}</div>
        <div class="metric-sub">Total Warga Terdaftar</div>
    </div>

    <div class="card metric-card" style="border-left: 4px solid var(--secondary);">
        <div class="metric-icon" style="background: var(--gradient-sky);">
            <i class="fa-solid fa-address-card"></i>
        </div>
        <div class="metric-value">{{ $totalKk }}</div>
        <div class="metric-sub">Total Kartu Keluarga (KK)</div>
    </div>

    <div class="card metric-card" style="border-left: 4px solid var(--success);">
        <div class="metric-icon" style="background: var(--gradient-emerald);">
            <i class="fa-solid fa-house-chimney"></i>
        </div>
        <div class="metric-value" style="color: #34d399;">{{ $wargaTetap }}</div>
        <div class="metric-sub">Warga Tinggal Tetap</div>
    </div>

    <div class="card metric-card" style="border-left: 4px solid var(--warning);">
        <div class="metric-icon" style="background: var(--gradient-amber);">
            <i class="fa-solid fa-house-laptop"></i>
        </div>
        <div class="metric-value" style="color: #fbbf24;">{{ $wargaKontrak }}</div>
        <div class="metric-sub">Warga Kontrak / Sewa</div>
    </div>
</div>

<!-- Search & Filter Bar -->
<div class="card" style="margin-bottom: 24px;">
    <form action="{{ route('warga.index') }}" method="GET" style="display: flex; gap: 12px; flex-wrap: wrap;">
        <input type="text" name="search" class="form-control" style="max-width: 300px;" placeholder="Cari KK, nama, alamat..." value="{{ request('search') }}">

        <select name="role" class="form-control" style="width: auto;">
            <option value="">-- Semua Role --</option>
            <option value="superadmin" {{ request('role') == 'superadmin' ? 'selected' : '' }}>Superadmin</option>
            <option value="bendahara" {{ request('role') == 'bendahara' ? 'selected' : '' }}>Bendahara</option>
            <option value="rt" {{ request('role') == 'rt' ? 'selected' : '' }}>Ketua RT</option>
            <option value="warga" {{ request('role') == 'warga' ? 'selected' : '' }}>Warga</option>
        </select>

        <button type="submit" class="btn btn-secondary">
            <i class="fa-solid fa-magnifying-glass"></i> Cari Data
        </button>
        @if(request()->has('search') || request()->has('role'))
            <a href="{{ route('warga.index') }}" class="btn btn-secondary" style="background: none; border: 1px solid var(--border-color); color: var(--text-muted);">Reset</a>
        @endif
    </form>
</div>

<!-- Family Cards Grid -->
<div class="grid grid-2" style="margin-bottom: 24px; gap: 24px;">
    @forelse($paginatedKk as $kk)
        @php
            $members = $allMembers->get($kk->no_kk) ?? collect();
            $kepalaKeluarga = $members->first(); // The first member by sorting is Kepala Keluarga or admin/rt
        @endphp
        <div class="card" style="border-top: 4px solid var(--primary); display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <!-- Family Card Header -->
                <div style="display: flex; justify-content: space-between; align-items: start; border-bottom: 1px solid var(--border-color); padding-bottom: 12px; margin-bottom: 16px;">
                    <div>
                        <span style="font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">No. Kartu Keluarga</span>
                        <h3 style="font-size: 16px; font-weight: 800; color: #fff; font-family: monospace; letter-spacing: 0.5px; margin-top: 2px;">{{ $kk->no_kk }}</h3>
                        <div style="font-size: 12px; color: var(--text-muted); display: flex; align-items: center; gap: 6px; margin-top: 4px;">
                            <i class="fa-solid fa-location-dot" style="color: var(--primary);"></i>
                            <span>{{ $kk->address }}</span>
                        </div>
                    </div>
                    <div style="width: 42px; height: 42px; border-radius: 10px; background: rgba(99, 102, 241, 0.12); display: flex; align-items: center; justify-content: center; font-size: 20px; color: var(--primary);">
                        <i class="fa-solid fa-people-roof"></i>
                    </div>
                </div>

                <!-- Family Members List -->
                <div style="display: flex; flex-direction: column; gap: 14px; margin-bottom: 20px;">
                    @foreach($members as $m)
                        <div style="display: flex; justify-content: space-between; align-items: center; background: rgba(255,255,255,0.02); padding: 8px 12px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.04);">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                @if($m->avatar)
                                    <img src="{{ asset($m->avatar) }}" alt="{{ $m->name }}" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 1.5px solid var(--primary);">
                                @else
                                    <div class="user-avatar" style="width: 32px; height: 32px; font-size: 11px; font-weight: 800;">
                                        {{ strtoupper(substr($m->name, 0, 2)) }}
                                    </div>
                                @endif
                                <div>
                                    <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                        <span style="font-size: 13px; font-weight: 700; color: var(--text-heading);">{{ $m->name }}</span>
                                        
                                        @if($m->status_kk === 'Kepala Keluarga')
                                            <span class="badge" style="font-size: 9px; padding: 1px 6px; background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3);">Kepala Keluarga</span>
                                        @elseif($m->status_kk === 'Istri')
                                            <span class="badge" style="font-size: 9px; padding: 1px 6px; background: rgba(244, 63, 94, 0.15); color: #fb7185; border: 1px solid rgba(244, 63, 94, 0.3);">Istri</span>
                                        @elseif($m->status_kk === 'Anak')
                                            <span class="badge" style="font-size: 9px; padding: 1px 6px; background: rgba(14, 165, 233, 0.15); color: #7dd3fc; border: 1px solid rgba(14, 165, 233, 0.3);">Anak</span>
                                        @elseif($m->status_kk)
                                            <span class="badge" style="font-size: 9px; padding: 1px 6px; background: rgba(255,255,255,0.05); color: var(--text-muted); border: 1px solid var(--border-color);">{{ $m->status_kk }}</span>
                                        @endif
                                    </div>
                                    <div style="font-size: 11px; color: var(--text-muted); margin-top: 3px; display: flex; flex-wrap: wrap; gap: 6px; align-items: center;">
                                        <span>JK: <strong>{{ $m->jenis_kelamin ?? '-' }}</strong></span>
                                        <span>&bull;</span>
                                        <span>Umur: <strong>{{ $m->umur ?? '-' }} Thn</strong></span>
                                        <span>&bull;</span>
                                        <span>Agama: <strong>{{ $m->agama ?? '-' }}</strong></span>
                                    </div>
                                    <div style="font-size: 10px; color: var(--text-muted); margin-top: 2px;">
                                        {{ $m->phone ?? 'Tidak ada HP' }} &bull; {{ $m->email }}
                                    </div>
                                    @if($m->foto_ktp)
                                        <div style="margin-top: 6px;">
                                            <a href="{{ asset($m->foto_ktp) }}" target="_blank" class="btn" style="padding: 2px 8px; font-size: 11px; background: rgba(99, 102, 241, 0.15); color: var(--primary); border: 1px solid rgba(99, 102, 241, 0.3); border-radius: 6px; display: inline-flex; align-items: center; gap: 4px; text-decoration: none;">
                                                <i class="fa-solid fa-address-card"></i> Lihat KTP
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span class="badge {{ $m->status_warga === 'tetap' ? 'badge-success' : 'badge-pending' }}" style="font-size: 9px;">
                                    {{ strtoupper($m->status_warga) }}
                                </span>
                                @if(in_array(auth()->user()->role, ['superadmin', 'rt']) && $m->id !== auth()->id())
                                    <form action="{{ route('warga.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Hapus anggota {{ $m->name }} dari KK ini?');" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background: none; border: none; color: var(--danger); cursor: pointer; font-size: 12px; padding: 4px;" title="Keluarkan Anggota">
                                            <i class="fa-solid fa-user-minus"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Family Card Footer -->
            <div style="border-top: 1px solid var(--border-color); padding-top: 12px; display: flex; justify-content: space-between; align-items: center; font-size: 12px; color: var(--text-muted);">
                <div>
                    <i class="fa-solid fa-users" style="margin-right: 4px;"></i>
                    <strong>{{ $members->count() }}</strong> Anggota Keluarga
                </div>
                <div>
                    Status RT: <span style="font-weight: 700; color: var(--text-heading);">{{ $kepalaKeluarga->rt_rw ?? 'RT 01 / RW 05' }}</span>
                </div>
            </div>
        </div>
    @empty
        <div class="card" style="grid-column: span 2; text-align: center; color: var(--text-muted); padding: 40px;">
            <i class="fa-solid fa-folder-open" style="font-size: 40px; color: var(--border-color); margin-bottom: 12px;"></i>
            <p>Tidak ada data Kartu Keluarga ditemukan.</p>
        </div>
    @endforelse
</div>

<!-- Pagination Link -->
<div class="card" style="padding: 16px 24px;">
    @if($paginatedKk->hasPages())
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <!-- Info text -->
        <div style="font-size: 13px; color: var(--text-muted);">
            Menampilkan <strong>{{ $paginatedKk->firstItem() }}</strong> sampai <strong>{{ $paginatedKk->lastItem() }}</strong> dari <strong>{{ $paginatedKk->total() }}</strong> keluarga
        </div>

        <!-- Navigation buttons -->
        <div style="display: flex; align-items: center; gap: 8px;">
            @if($paginatedKk->onFirstPage())
                <span style="display: inline-flex; align-items: center; gap: 6px; padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; background: rgba(255,255,255,0.03); color: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.05); cursor: not-allowed;">
                    <i class="fa-solid fa-chevron-left"></i> Sebelumnya
                </span>
            @else
                <a href="{{ $paginatedKk->appends(request()->query())->previousPageUrl() }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; background: var(--bg-body); color: var(--text-main); border: 1px solid var(--border-color); text-decoration: none; transition: all 0.3s ease;" class="pagination-btn">
                    <i class="fa-solid fa-chevron-left" style="color: var(--primary);"></i> Sebelumnya
                </a>
            @endif

            <!-- Page indicator -->
            <span style="font-size: 13px; color: var(--text-muted); padding: 0 10px; font-weight: 600;">
                Halaman <strong style="color: var(--text-heading);">{{ $paginatedKk->currentPage() }}</strong> dari <strong style="color: var(--text-heading);">{{ $paginatedKk->lastPage() }}</strong>
            </span>

            @if($paginatedKk->hasMorePages())
                <a href="{{ $paginatedKk->appends(request()->query())->nextPageUrl() }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; background: var(--bg-body); color: var(--text-main); border: 1px solid var(--border-color); text-decoration: none; transition: all 0.3s ease;" class="pagination-btn">
                    Berikutnya <i class="fa-solid fa-chevron-right" style="color: var(--primary);"></i>
                </a>
            @else
                <span style="display: inline-flex; align-items: center; gap: 6px; padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; background: rgba(255,255,255,0.03); color: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.05); cursor: not-allowed;">
                    Berikutnya <i class="fa-solid fa-chevron-right"></i>
                </span>
            @endif
        </div>
    </div>

    <style>
        .pagination-btn:hover {
            background: var(--nav-active-bg) !important;
            color: var(--primary) !important;
            border-color: var(--primary) !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.15);
        }
    </style>
    @else
    <div style="font-size: 13px; color: var(--text-muted); text-align: center;">
        Menampilkan <strong>{{ $paginatedKk->total() }}</strong> keluarga
    </div>
    @endif
</div>

<!-- Modal Create User -->
@if(in_array(auth()->user()->role, ['superadmin', 'rt', 'sekretaris', 'bendahara']))
<div id="modal-tambah-user" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.7); backdrop-filter: blur(5px); z-index: 1000; align-items:center; justify-content:center;">
    <div class="card" style="width: 100%; max-width: 550px;">
        <div class="card-header">
            <div class="card-title">Tambah Anggota / Warga Baru</div>
            <button onclick="document.getElementById('modal-tambah-user').style.display='none';" class="btn btn-secondary" style="padding: 4px 8px;">&times;</button>
        </div>

        <form action="{{ route('warga.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" placeholder="Contoh: Ahmad Subagyo" required>
            </div>

            <div class="grid grid-2" style="gap: 12px;">
                <div class="form-group">
                    <label>Email (Username)</label>
                    <input type="email" name="email" class="form-control" placeholder="ahmad@kasrt.local" required>
                </div>
                <div class="form-group">
                    <label>Kata Sandi</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>

            <div class="grid grid-2" style="gap: 12px;">
                <div class="form-group">
                    <label>Role Otoritas</label>
                    <select name="role" class="form-control" required>
                        <option value="warga" selected>Warga</option>
                        <option value="rt">Ketua RT</option>
                        <option value="bendahara">Bendahara</option>
                        <option value="sekretaris">Sekretaris</option>
                        @if(auth()->user()->role === 'superadmin')
                        <option value="superadmin">Superadmin</option>
                        @endif
                    </select>
                </div>
                <div class="form-group">
                    <label>Nomor Kartu Keluarga (KK)</label>
                    <input type="text" name="no_kk" class="form-control" placeholder="16 Digit Nomor KK" required>
                </div>
            </div>

            <div class="grid grid-2" style="gap: 12px;">
                <div class="form-group">
                    <label>Alamat Rumah (No. Blok)</label>
                    <input type="text" name="address" class="form-control" placeholder="Blok C3 No. 05" required>
                </div>
                <div class="form-group">
                    <label>Status Warga</label>
                    <select name="status_warga" class="form-control" required>
                        <option value="tetap">Warga Tetap</option>
                        <option value="kontrak">Warga Kontrak</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-2" style="gap: 12px;">
                <div class="form-group">
                    <label>Nomor RT / RW</label>
                    <input type="text" name="rt_rw" class="form-control" value="RT 01 / RW 05" required>
                </div>
                <div class="form-group">
                    <label>No. HP / WhatsApp</label>
                    <input type="text" name="phone" class="form-control" placeholder="08123456789">
                </div>
            </div>

            <div class="grid grid-2" style="gap: 12px;">
                <div class="form-group">
                    <label>Umur (Tahun)</label>
                    <input type="number" name="umur" class="form-control" placeholder="Contoh: 35" min="0" max="150" required>
                </div>
                <div class="form-group">
                    <label>Status Hubungan KK</label>
                    <select name="status_kk" class="form-control" required>
                        <option value="Kepala Keluarga">Kepala Keluarga</option>
                        <option value="Istri">Istri</option>
                        <option value="Anak">Anak</option>
                        <option value="Orang Tua">Orang Tua</option>
                        <option value="Anggota Keluarga Lain">Anggota Keluarga Lain</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-2" style="gap: 12px;">
                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-control" required>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Agama</label>
                    <select name="agama" class="form-control" required>
                        <option value="Islam">Islam</option>
                        <option value="Protestan">Protestan</option>
                        <option value="Katolik">Katolik</option>
                        <option value="Hindu">Hindu</option>
                        <option value="Buddha">Buddha</option>
                        <option value="Khonghucu">Khonghucu</option>
                    </select>
                </div>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                <button type="button" onclick="document.getElementById('modal-tambah-user').style.display='none';" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan User</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
