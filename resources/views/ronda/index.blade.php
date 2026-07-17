@extends('layouts.app')
@section('title', 'Keamanan & Ronda RT')
@section('page_title', 'Sistem Keamanan & Ronda Lingkungan RT 01')

@section('content')
<style>
/* ===== TABS ===== */
.ronda-tabs { display: flex; gap: 4px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 16px; padding: 6px; margin-bottom: 24px; flex-wrap: wrap; }
.ronda-tab { flex: 1; min-width: 120px; display: flex; align-items: center; justify-content: center; gap: 7px; padding: 10px 14px; border-radius: 10px; font-size: 12px; font-weight: 700; color: var(--text-muted); cursor: pointer; transition: all 0.2s; border: none; background: none; text-align: center; }
.ronda-tab:hover { color: var(--text-heading); background: rgba(255,255,255,0.05); }
.ronda-tab.active { background: var(--gradient-accent); color: #fff; box-shadow: 0 4px 12px rgba(99,102,241,0.3); }
.ronda-panel { display: none; }
.ronda-panel.active { display: block; }

/* ===== STATUS BADGES ===== */
.badge-hadir { background: rgba(16,185,129,0.15); color: #34d399; border: 1px solid rgba(16,185,129,0.3); }
.badge-izin { background: rgba(245,158,11,0.15); color: #fbbf24; border: 1px solid rgba(245,158,11,0.3); }
.badge-sakit { background: rgba(14,165,233,0.15); color: #38bdf8; border: 1px solid rgba(14,165,233,0.3); }
.badge-tidak_hadir { background: rgba(239,68,68,0.15); color: #f87171; border: 1px solid rgba(239,68,68,0.3); }
.badge-scheduled { background: rgba(99,102,241,0.15); color: #818cf8; border: 1px solid rgba(99,102,241,0.3); }

/* ===== KONDISI BADGES ===== */
.badge-aman { background: rgba(16,185,129,0.15); color: #34d399; border: 1px solid rgba(16,185,129,0.3); }
.badge-waspada { background: rgba(245,158,11,0.15); color: #fbbf24; border: 1px solid rgba(245,158,11,0.3); }
.badge-darurat { background: rgba(239,68,68,0.15); color: #f87171; border: 1px solid rgba(239,68,68,0.3); }

/* ===== SCHEDULE CARD ===== */
.schedule-card { border: 1px solid var(--border-color); border-radius: 14px; overflow: hidden; background: var(--bg-card); transition: all 0.2s; }
.schedule-card:hover { border-color: rgba(99,102,241,0.4); transform: translateY(-1px); box-shadow: 0 8px 24px rgba(0,0,0,0.15); }
.schedule-header { padding: 14px 18px; border-bottom: 1px solid var(--border-color); display: flex; align-items: center; justify-content: space-between; }
.schedule-date-box { display: flex; flex-direction: column; align-items: center; justify-content: center; width: 54px; height: 54px; border-radius: 12px; background: var(--gradient-accent); color: #fff; flex-shrink: 0; }
.schedule-date-box .day-num { font-size: 22px; font-weight: 800; line-height: 1; }
.schedule-date-box .month-abbr { font-size: 9px; font-weight: 700; text-transform: uppercase; opacity: 0.9; }
.schedule-body { padding: 14px 18px; }
.member-chip { display: inline-flex; align-items: center; gap: 6px; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; background: rgba(255,255,255,0.05); border: 1px solid var(--border-color); color: var(--text-muted); margin: 2px; }
.member-chip.hadir { background: rgba(16,185,129,0.1); border-color: rgba(16,185,129,0.3); color: #34d399; }
.member-chip.izin { background: rgba(245,158,11,0.1); border-color: rgba(245,158,11,0.3); color: #fbbf24; }
.member-chip.sakit { background: rgba(14,165,233,0.1); border-color: rgba(14,165,233,0.3); color: #38bdf8; }
.member-chip.tidak_hadir { background: rgba(239,68,68,0.1); border-color: rgba(239,68,68,0.3); color: #f87171; }

/* ===== REPORT CARD ===== */
.report-card { border: 1px solid var(--border-color); border-radius: 12px; padding: 16px; background: var(--bg-card); margin-bottom: 12px; }
.report-card.aman { border-left: 4px solid #34d399; }
.report-card.waspada { border-left: 4px solid #fbbf24; }
.report-card.darurat { border-left: 4px solid #f87171; }

/* ===== REKAP PROGRESS ===== */
.progress-bar-wrap { height: 8px; background: rgba(255,255,255,0.06); border-radius: 10px; overflow: hidden; margin-top: 6px; }
.progress-bar { height: 100%; border-radius: 10px; transition: width 0.6s ease; }

/* ===== MOBILE RESPONSIVE SAAS STYLES ===== */
@media (max-width: 768px) {
    /* Header layout stack */
    .ronda-header-wrap {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 16px !important;
        text-align: center;
    }
    .ronda-header-wrap button {
        width: 100% !important;
        justify-content: center !important;
        padding: 12px !important;
        font-size: 14px !important;
    }

    /* Scrollable Horizontal Tabs */
    .ronda-tabs {
        flex-wrap: nowrap !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch !important;
        scrollbar-width: none !important; /* Firefox */
        padding: 4px !important;
        gap: 6px !important;
        border-radius: 12px !important;
    }
    .ronda-tabs::-webkit-scrollbar {
        display: none !important; /* Safari and Chrome */
    }
    .ronda-tab {
        flex: 0 0 auto !important;
        min-width: max-content !important;
        padding: 8px 16px !important;
        font-size: 13px !important;
    }

    /* Stats Grid */
    .ronda-stats-grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 12px !important;
    }
    .ronda-stats-grid .metric-card {
        padding: 14px !important;
        border-radius: 12px !important;
    }
    .ronda-stats-grid .metric-icon {
        width: 36px !important;
        height: 36px !important;
        font-size: 15px !important;
    }
    .ronda-stats-grid .metric-value {
        font-size: 20px !important;
        margin: 6px 0 2px !important;
    }
    .ronda-stats-grid .metric-label {
        font-size: 11px !important;
    }

    /* Mobile bottom sheet modal look */
    .ronda-modal {
        align-items: flex-end !important;
        padding: 0 !important;
    }
    .ronda-modal .card {
        border-radius: 24px 24px 0 0 !important;
        max-height: 88vh !important;
        width: 100% !important;
        margin: 0 !important;
        border-bottom: none !important;
        animation: slideUpModal 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }
    @keyframes slideUpModal {
        from { transform: translateY(100%); }
        to { transform: translateY(0); }
    }

    /* Table into Beautiful Native Mobile Cards list */
    .mobile-card-view thead {
        display: none !important;
    }
    .mobile-card-view tbody tr {
        display: block !important;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        margin-bottom: 12px;
        padding: 16px;
    }
    .mobile-card-view tbody tr:hover td {
        background: none !important;
    }
    .mobile-card-view tbody td {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        padding: 10px 0 !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
        text-align: right !important;
        font-size: 13px !important;
    }
    .mobile-card-view tbody td:last-child {
        border-bottom: none !important;
    }
    .mobile-card-view tbody td::before {
        content: attr(data-label) !important;
        font-weight: 700 !important;
        font-size: 11px !important;
        color: var(--text-muted) !important;
        text-transform: uppercase !important;
        text-align: left !important;
        margin-right: 12px !important;
    }
}
</style>

{{-- ===== HEADER ===== --}}
<div class="ronda-header-wrap" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
    <div>
        <h2 style="font-size: 18px; font-weight: 700; color: var(--text-heading);">Sistem Keamanan & Ronda RT 01</h2>
        <p style="font-size: 13px; color: var(--text-muted);">Kelola jadwal, absensi, petugas pengganti, laporan, dan rekap ronda lingkungan.</p>
    </div>
    @if($isAdmin)
    <button onclick="document.getElementById('modal-jadwal').className='ronda-modal'; document.getElementById('modal-jadwal').style.display='flex';" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Buat Jadwal Ronda
    </button>
    @endif
</div>

{{-- ===== STAT CARDS (BULAN INI) ===== --}}
<div class="grid grid-4 ronda-stats-grid" style="margin-bottom: 24px;">
    <div class="card metric-card" style="border-left: 4px solid var(--success);">
        <div class="metric-icon" style="background: rgba(16,185,129,0.15); color: #34d399;"><i class="fa-solid fa-circle-check"></i></div>
        <div class="metric-label">Hadir</div>
        <div class="metric-value" style="color: #34d399;">{{ $rekap['hadir'] }}</div>
    </div>
    <div class="card metric-card" style="border-left: 4px solid var(--warning);">
        <div class="metric-icon" style="background: rgba(245,158,11,0.15); color: #fbbf24;"><i class="fa-solid fa-clock"></i></div>
        <div class="metric-label">Izin</div>
        <div class="metric-value" style="color: #fbbf24;">{{ $rekap['izin'] }}</div>
    </div>
    <div class="card metric-card" style="border-left: 4px solid var(--info, #38bdf8);">
        <div class="metric-icon" style="background: rgba(14,165,233,0.15); color: #38bdf8;"><i class="fa-solid fa-kit-medical"></i></div>
        <div class="metric-label">Sakit</div>
        <div class="metric-value" style="color: #38bdf8;">{{ $rekap['sakit'] }}</div>
    </div>
    <div class="card metric-card" style="border-left: 4px solid var(--danger);">
        <div class="metric-icon" style="background: rgba(239,68,68,0.15); color: #f87171;"><i class="fa-solid fa-circle-xmark"></i></div>
        <div class="metric-label">Tidak Hadir</div>
        <div class="metric-value" style="color: #f87171;">{{ $rekap['tidak_hadir'] }}</div>
    </div>
</div>

{{-- ===== TABS ===== --}}
<div class="ronda-tabs" id="ronda-tab-bar">
    <button class="ronda-tab active" onclick="switchTab('jadwal')"><i class="fa-solid fa-calendar-days"></i> Jadwal Ronda</button>
    @if($isAdmin)
    <button class="ronda-tab" onclick="switchTab('petugas')"><i class="fa-solid fa-user-shield"></i> Daftar Petugas</button>
    @endif
    <button class="ronda-tab" onclick="switchTab('absensi')"><i class="fa-solid fa-clipboard-check"></i> Absensi</button>
    <button class="ronda-tab" onclick="switchTab('laporan')"><i class="fa-solid fa-file-lines"></i> Laporan Kegiatan</button>
    @if($isAdmin)
    <button class="ronda-tab" onclick="switchTab('rekap')"><i class="fa-solid fa-chart-bar"></i> Rekap Kehadiran</button>
    @endif
</div>

{{-- ============================================================= --}}
{{-- TAB 1: JADWAL RONDA --}}
{{-- ============================================================= --}}
<div id="panel-jadwal" class="ronda-panel active">
    @if($schedules->isEmpty())
        <div class="card" style="text-align: center; padding: 48px; color: var(--text-muted);">
            <i class="fa-solid fa-calendar-xmark" style="font-size: 48px; color: var(--border-color); margin-bottom: 16px; display: block;"></i>
            <p style="font-size: 15px; font-weight: 700;">Belum ada jadwal ronda bulan ini.</p>
            @if($isAdmin)<p style="font-size: 13px;">Klik tombol "Buat Jadwal Ronda" untuk menambahkan.</p>@else<p style="font-size: 13px;">Anda belum memiliki tugas ronda bulan ini.</p>@endif
        </div>
    @else
    <div class="grid grid-2" style="gap: 16px;">
        @foreach($schedules as $s)
        @php
            $todayClass = $s->isToday() ? 'box-shadow: 0 0 0 2px var(--primary);' : '';
        @endphp
        <div class="schedule-card" style="{{ $todayClass }}">
            <div class="schedule-header">
                <div style="display: flex; gap: 14px; align-items: center;">
                    <div class="schedule-date-box">
                        <span class="day-num">{{ $s->schedule_date->format('d') }}</span>
                        <span class="month-abbr">{{ $s->schedule_date->translatedFormat('M') }}</span>
                    </div>
                    <div>
                        <div style="font-size: 15px; font-weight: 800; color: var(--text-heading);">{{ $s->day_name }}</div>
                        <div style="font-size: 12px; color: var(--text-muted);">
                            <i class="fa-solid fa-clock" style="margin-right: 4px;"></i>{{ substr($s->start_time, 0, 5) }} – {{ substr($s->end_time, 0, 5) }}
                        </div>
                        <div style="font-size: 12px; color: var(--primary); font-weight: 700; margin-top: 2px;">
                            <i class="fa-solid fa-layer-group" style="margin-right: 4px;"></i>{{ $s->shift_group }}
                        </div>
                    </div>
                </div>
                <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 4px;">
                    @if($s->isToday())
                        <span style="font-size: 10px; padding: 3px 8px; border-radius: 20px; font-weight: 800; background: rgba(99,102,241,0.2); color: var(--primary); border: 1px solid rgba(99,102,241,0.3);">HARI INI</span>
                    @elseif($s->isUpcoming())
                        <span style="font-size: 10px; padding: 3px 8px; border-radius: 20px; font-weight: 800; background: rgba(16,185,129,0.1); color: #34d399; border: 1px solid rgba(16,185,129,0.2);">MENDATANG</span>
                    @else
                        <span style="font-size: 10px; padding: 3px 8px; border-radius: 20px; font-weight: 800; background: rgba(255,255,255,0.04); color: var(--text-muted); border: 1px solid var(--border-color);">SELESAI</span>
                    @endif
                    @if($isAdmin)
                    <form action="{{ route('ronda.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Hapus jadwal ini?');">
                        @csrf @method('DELETE')
                        <button type="submit" style="background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 13px;" title="Hapus Jadwal">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>
                    @endif
                </div>
            </div>
            <div class="schedule-body">
                {{-- Daftar petugas dengan status absensi --}}
                <div style="margin-bottom: 10px;">
                    <span style="font-size: 10px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Petugas ({{ $s->members->count() }} orang)</span>
                    <div style="margin-top: 6px; flex-wrap: wrap; display: flex; gap: 4px;">
                        @foreach($s->members as $m)
                        @php
                            $att = $s->attendanceFor($m->id);
                            $chipClass = $att ? $att->status : 'scheduled';
                        @endphp
                        <span class="member-chip {{ $chipClass }}" title="{{ $att ? RondaAttendance::$statusLabels[$att->status] : 'Belum Absen' }}">
                            <i class="fa-solid {{ $att ? ($att->status === 'hadir' ? 'fa-check' : ($att->status === 'izin' ? 'fa-clock' : ($att->status === 'sakit' ? 'fa-kit-medical' : 'fa-xmark'))) : 'fa-circle-dot' }}"></i>
                            {{ explode(' ', $m->name)[0] }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @if($s->notes)
                <div style="font-size: 11px; color: var(--text-muted); border-top: 1px solid var(--border-color); padding-top: 8px; margin-top: 4px;">
                    <i class="fa-solid fa-note-sticky" style="margin-right: 4px;"></i>{{ $s->notes }}
                </div>
                @endif
                {{-- Laporan count --}}
                @if($s->reports->count() > 0)
                <div style="font-size: 11px; color: #34d399; margin-top: 6px;">
                    <i class="fa-solid fa-file-circle-check" style="margin-right: 4px;"></i>{{ $s->reports->count() }} laporan kegiatan tersedia
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

{{-- ============================================================= --}}
{{-- TAB 2: DAFTAR PETUGAS (Admin only) --}}
{{-- ============================================================= --}}
@if($isAdmin)
<div id="panel-petugas" class="ronda-panel">
    @if(empty($petugasData))
        <div class="card" style="text-align: center; padding: 48px; color: var(--text-muted);">
            <i class="fa-solid fa-user-clock" style="font-size: 48px; color: var(--border-color); margin-bottom: 16px; display: block;"></i>
            <p>Belum ada petugas ronda yang terdaftar bulan ini.</p>
        </div>
    @else
    <div class="card">
        <div class="card-header"><div class="card-title"><i class="fa-solid fa-user-shield"></i> Daftar Petugas Ronda Bulan Ini</div></div>
        <div class="table-responsive">
            <table class="mobile-card-view">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Petugas</th>
                        <th>Alamat</th>
                        <th>Jadwal Tugas</th>
                        <th>Kelompok</th>
                        <th>Status Absensi</th>
                        <th>Pengganti</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($petugasData as $i => $item)
                    <tr>
                        <td data-label="#" style="color: var(--text-muted); font-size: 12px;">{{ $i + 1 }}</td>
                        <td data-label="Nama Petugas">
                            <div style="font-weight: 700; color: var(--text-heading);">{{ $item['user']->name }}</div>
                            <div style="font-size: 11px; color: var(--text-muted);">{{ $item['user']->phone ?? '-' }}</div>
                        </td>
                        <td data-label="Alamat" style="font-size: 12px; color: var(--text-muted);">{{ $item['user']->address ?? '-' }}</td>
                        <td data-label="Jadwal Tugas">
                            <div style="font-weight: 700; color: var(--text-heading);">{{ $item['schedule']->day_name }}</div>
                            <div style="font-size: 11px; color: var(--text-muted);">{{ $item['schedule']->schedule_date->format('d/m/Y') }} &bull; {{ substr($item['schedule']->start_time,0,5) }}–{{ substr($item['schedule']->end_time,0,5) }}</div>
                        </td>
                        <td data-label="Kelompok"><span style="font-size: 11px; font-weight: 700; color: var(--primary);">{{ $item['schedule']->shift_group }}</span></td>
                        <td data-label="Status Absensi">
                            @if($item['attendance'])
                            <span class="badge badge-{{ $item['attendance']->status }}" style="font-size: 11px; padding: 3px 8px;">
                                {{ \App\Models\RondaAttendance::$statusLabels[$item['attendance']->status] }}
                            </span>
                            @else
                            <span style="font-size: 11px; color: var(--text-muted);">Belum absen</span>
                            @endif
                        </td>
                        <td data-label="Pengganti">
                            @if($item['attendance'] && $item['attendance']->substituteUser)
                            <span style="font-size: 12px; color: #fbbf24;"><i class="fa-solid fa-arrows-rotate" style="margin-right: 4px;"></i>{{ $item['attendance']->substituteUser->name }}</span>
                            @else
                            <span style="color: var(--border-color);">—</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endif

{{-- ============================================================= --}}
{{-- TAB 3: ABSENSI --}}
{{-- ============================================================= --}}
<div id="panel-absensi" class="ronda-panel">
    @php
        $mySchedules = $schedules->filter(fn($s) => $s->members->contains('id', $user->id) || $isAdmin);
    @endphp

    @if($mySchedules->isEmpty())
        <div class="card" style="text-align: center; padding: 48px; color: var(--text-muted);">
            <i class="fa-solid fa-clipboard-question" style="font-size: 48px; color: var(--border-color); margin-bottom: 16px; display: block;"></i>
            <p>Tidak ada jadwal ronda untuk diabsensi.</p>
        </div>
    @else
    <div style="display: flex; flex-direction: column; gap: 16px;">
        @foreach($mySchedules as $s)
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fa-solid fa-calendar-check"></i>
                    {{ $s->day_name }}, {{ $s->schedule_date->format('d M Y') }}
                    <span style="font-size: 12px; font-weight: 600; color: var(--text-muted); margin-left: 8px;">{{ $s->shift_group }}</span>
                </div>
                <span style="font-size: 12px; color: var(--text-muted);">{{ substr($s->start_time,0,5) }} – {{ substr($s->end_time,0,5) }}</span>
            </div>
            <div style="padding: 16px;">
                {{-- Daftar absensi per petugas --}}
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    @foreach($s->members as $m)
                    @php
                        $att = $s->attendanceFor($m->id);
                        $canFill = $isAdmin || $m->id === $user->id;
                    @endphp
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 14px; border-radius: 10px; background: rgba(255,255,255,0.02); border: 1px solid var(--border-color); flex-wrap: wrap; gap: 10px;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div class="user-avatar" style="width: 34px; height: 34px; font-size: 11px;">{{ strtoupper(substr($m->name, 0, 2)) }}</div>
                            <div>
                                <div style="font-weight: 700; color: var(--text-heading); font-size: 13px;">{{ $m->name }}</div>
                                <div style="font-size: 11px; color: var(--text-muted);">{{ $m->address ?? '-' }}</div>
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                            @if($att)
                            <span class="badge badge-{{ $att->status }}" style="font-size: 11px; padding: 3px 10px;">
                                {{ \App\Models\RondaAttendance::$statusLabels[$att->status] }}
                                @if($att->attendance_time) <small style="opacity: 0.8;">&bull; {{ $att->attendance_time->format('H:i') }}</small>@endif
                            </span>
                            @if($att->substituteUser)
                            <span style="font-size: 11px; color: #fbbf24;"><i class="fa-solid fa-arrows-rotate"></i> {{ $att->substituteUser->name }}</span>
                            @endif
                            @else
                            <span style="font-size: 11px; color: var(--text-muted);">Belum absen</span>
                            @endif

                            @if($canFill)
                            <button onclick="openAbsensiModal({{ $s->id }}, {{ $m->id }}, '{{ addslashes($m->name) }}', '{{ $att ? $att->status : '' }}', '{{ addslashes($att->notes ?? '') }}', {{ $att && $att->substitute_user_id ? $att->substitute_user_id : 'null' }}, '{{ addslashes($att->substitute_reason ?? '') }}')"
                                class="btn" style="padding: 4px 10px; font-size: 11px; border-radius: 8px; border: 1px solid var(--border-color); background: none; color: var(--text-muted);">
                                <i class="fa-solid fa-pen-to-square"></i> {{ $att ? 'Ubah' : 'Isi Absensi' }}
                            </button>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Tombol Buat Laporan --}}
                <div style="margin-top: 12px; padding-top: 12px; border-top: 1px solid var(--border-color);">
                    <button onclick="openLaporanModal({{ $s->id }}, '{{ addslashes($s->day_name . ' ' . $s->schedule_date->format('d M Y')) }}')"
                        class="btn" style="padding: 6px 12px; font-size: 12px; border: 1px solid rgba(99,102,241,0.3); background: rgba(99,102,241,0.1); color: var(--primary); border-radius: 8px;">
                        <i class="fa-solid fa-file-pen"></i> Buat Laporan Kegiatan
                    </button>
                    @if($s->reports->count() > 0)
                    <span style="font-size: 12px; color: #34d399; margin-left: 10px;"><i class="fa-solid fa-check-double"></i> {{ $s->reports->count() }} laporan</span>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

{{-- ============================================================= --}}
{{-- TAB 4: LAPORAN KEGIATAN --}}
{{-- ============================================================= --}}
<div id="panel-laporan" class="ronda-panel">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 12px;">
        <h3 style="font-size: 15px; font-weight: 700; color: var(--text-heading);"><i class="fa-solid fa-file-lines" style="color: var(--primary); margin-right: 6px;"></i> Laporan Kegiatan & Kejadian Ronda</h3>
        @if(!$schedules->isEmpty())
        <button onclick="openLaporanModal()" class="btn btn-primary" style="padding: 8px 16px; font-size: 12px; font-weight: 700; gap: 8px;">
            <i class="fa-solid fa-file-pen"></i> Buat Laporan Kegiatan/Kejadian
        </button>
        @endif
    </div>

    @if($reports->isEmpty())
        <div class="card" style="text-align: center; padding: 48px; color: var(--text-muted);">
            <i class="fa-solid fa-file-circle-xmark" style="font-size: 48px; color: var(--border-color); margin-bottom: 16px; display: block;"></i>
            <p>Belum ada laporan kegiatan ronda.</p>
            @if(!$schedules->isEmpty())
                <p style="font-size: 13px; margin-top: 8px;">Klik tombol "Buat Laporan Kegiatan/Kejadian" di atas untuk menambahkan.</p>
            @endif
        </div>
    @else
    <div style="display: flex; flex-direction: column; gap: 12px;">
        @foreach($reports as $r)
        <div class="report-card {{ $r->kondisi }}">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                <div>
                    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 4px;">
                        <span class="badge badge-{{ $r->kondisi }}" style="font-size: 11px; padding: 3px 10px;">
                            <i class="fa-solid fa-shield-halved"></i> {{ \App\Models\RondaReport::$kondisiLabels[$r->kondisi] }}
                        </span>
                        <span style="font-size: 12px; font-weight: 700; color: var(--primary);">{{ $r->schedule->day_name }}, {{ $r->schedule->schedule_date->format('d M Y') }}</span>
                    </div>
                    <div style="font-size: 12px; color: var(--text-muted);">
                        <i class="fa-solid fa-user" style="margin-right: 4px;"></i>Pelapor: <strong>{{ $r->user->name }}</strong> &bull;
                        <i class="fa-solid fa-clock" style="margin-left: 4px; margin-right: 4px;"></i>{{ $r->created_at->diffForHumans() }}
                    </div>
                </div>
            </div>
            <div style="font-size: 13px; color: var(--text-main); margin-bottom: 8px;">
                <span style="font-weight: 700; color: var(--text-muted); font-size: 10px; text-transform: uppercase;">Kondisi Lingkungan</span><br>
                {{ $r->kondisi_lingkungan }}
            </div>
            @if($r->kejadian)
            <div style="font-size: 13px; color: #fbbf24; background: rgba(245,158,11,0.07); border-radius: 8px; padding: 8px 12px; margin-bottom: 8px;">
                <i class="fa-solid fa-triangle-exclamation" style="margin-right: 6px;"></i><strong>Kejadian:</strong> {{ $r->kejadian }}
            </div>
            @endif
            @if($r->catatan)
            <div style="font-size: 12px; color: var(--text-muted); border-top: 1px solid var(--border-color); padding-top: 8px; margin-top: 4px;">
                <i class="fa-solid fa-note-sticky" style="margin-right: 4px;"></i>{{ $r->catatan }}
            </div>
            @endif
        </div>
        @endforeach
    </div>
    @endif
</div>

{{-- ============================================================= --}}
{{-- TAB 5: REKAP KEHADIRAN (Admin only) --}}
{{-- ============================================================= --}}
@if($isAdmin)
<div id="panel-rekap" class="ronda-panel">
    {{-- Filter --}}
    <form method="GET" class="card" style="padding: 16px; margin-bottom: 20px; display: flex; gap: 12px; align-items: flex-end; flex-wrap: wrap;">
        <div class="form-group" style="margin: 0; flex: 1; min-width: 120px;">
            <label style="font-size: 12px;">Bulan</label>
            <select name="rekap_bulan" class="form-control" style="font-size: 13px; padding: 8px 12px;">
                @for($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" {{ (request('rekap_bulan', now()->month) == $m) ? 'selected' : '' }}>{{ DateTime::createFromFormat('!m', $m)->format('F') }}</option>
                @endfor
            </select>
        </div>
        <div class="form-group" style="margin: 0; flex: 1; min-width: 100px;">
            <label style="font-size: 12px;">Tahun</label>
            <select name="rekap_tahun" class="form-control" style="font-size: 13px; padding: 8px 12px;">
                @for($y = now()->year; $y >= now()->year - 3; $y--)
                <option value="{{ $y }}" {{ (request('rekap_tahun', now()->year) == $y) ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </div>
        <button type="submit" class="btn btn-primary" style="padding: 10px 20px; font-size: 13px;">
            <i class="fa-solid fa-filter"></i> Filter
        </button>
        <input type="hidden" name="tab" value="rekap">
    </form>

    {{-- Summary Stats --}}
    <div class="grid grid-4 ronda-stats-grid" style="margin-bottom: 20px;">
        @php $total = max($rekap['total'], 1); @endphp
        <div class="card" style="text-align: center; padding: 16px;">
            <div style="font-size: 28px; font-weight: 800; color: #34d399;" class="metric-value">{{ $rekap['hadir'] }}</div>
            <div style="font-size: 12px; color: var(--text-muted);" class="metric-label">Hadir</div>
            <div class="progress-bar-wrap"><div class="progress-bar" style="width: {{ round($rekap['hadir']/$total*100) }}%; background: #34d399;"></div></div>
            <div style="font-size: 11px; color: #34d399; margin-top: 4px;">{{ round($rekap['hadir']/$total*100) }}%</div>
        </div>
        <div class="card" style="text-align: center; padding: 16px;">
            <div style="font-size: 28px; font-weight: 800; color: #fbbf24;" class="metric-value">{{ $rekap['izin'] }}</div>
            <div style="font-size: 12px; color: var(--text-muted);" class="metric-label">Izin</div>
            <div class="progress-bar-wrap"><div class="progress-bar" style="width: {{ round($rekap['izin']/$total*100) }}%; background: #fbbf24;"></div></div>
            <div style="font-size: 11px; color: #fbbf24; margin-top: 4px;">{{ round($rekap['izin']/$total*100) }}%</div>
        </div>
        <div class="card" style="text-align: center; padding: 16px;">
            <div style="font-size: 28px; font-weight: 800; color: #38bdf8;" class="metric-value">{{ $rekap['sakit'] }}</div>
            <div style="font-size: 12px; color: var(--text-muted);" class="metric-label">Sakit</div>
            <div class="progress-bar-wrap"><div class="progress-bar" style="width: {{ round($rekap['sakit']/$total*100) }}%; background: #38bdf8;"></div></div>
            <div style="font-size: 11px; color: #38bdf8; margin-top: 4px;">{{ round($rekap['sakit']/$total*100) }}%</div>
        </div>
        <div class="card" style="text-align: center; padding: 16px;">
            <div style="font-size: 28px; font-weight: 800; color: #f87171;" class="metric-value">{{ $rekap['tidak_hadir'] }}</div>
            <div style="font-size: 12px; color: var(--text-muted);" class="metric-label">Tidak Hadir</div>
            <div class="progress-bar-wrap"><div class="progress-bar" style="width: {{ round($rekap['tidak_hadir']/$total*100) }}%; background: #f87171;"></div></div>
            <div style="font-size: 11px; color: #f87171; margin-top: 4px;">{{ round($rekap['tidak_hadir']/$total*100) }}%</div>
        </div>
    </div>

    {{-- Per warga rekap table --}}
    <div class="card">
        <div class="card-header"><div class="card-title"><i class="fa-solid fa-table-list"></i> Rekap Per Warga</div></div>
        @if($rekapPerWarga->isEmpty())
            <div style="text-align: center; padding: 32px; color: var(--text-muted);">Belum ada data absensi bulan ini.</div>
        @else
        <div class="table-responsive">
            <table class="mobile-card-view">
                <thead>
                    <tr>
                        <th>Nama Warga</th>
                        <th>Hadir</th>
                        <th>Izin</th>
                        <th>Sakit</th>
                        <th>Tidak Hadir</th>
                        <th>Total Tugas</th>
                        <th>Kehadiran</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rekapPerWarga as $rw)
                    @php $pct = $rw->total > 0 ? round($rw->hadir_count / $rw->total * 100) : 0; @endphp
                    <tr>
                        <td data-label="Nama Warga">
                            <div style="font-weight: 700; color: var(--text-heading);">{{ $rw->user->name }}</div>
                            <div style="font-size: 11px; color: var(--text-muted);">{{ $rw->user->address ?? '-' }}</div>
                        </td>
                        <td data-label="Hadir"><span style="color: #34d399; font-weight: 700;">{{ $rw->hadir_count }}</span></td>
                        <td data-label="Izin"><span style="color: #fbbf24; font-weight: 700;">{{ $rw->izin_count }}</span></td>
                        <td data-label="Sakit"><span style="color: #38bdf8; font-weight: 700;">{{ $rw->sakit_count }}</span></td>
                        <td data-label="Tidak Hadir"><span style="color: #f87171; font-weight: 700;">{{ $rw->tidak_hadir_count }}</span></td>
                        <td data-label="Total Tugas" style="font-weight: 700; color: var(--text-muted);">{{ $rw->total }}x</td>
                        <td data-label="Kehadiran">
                            <div style="display: flex; align-items: center; gap: 8px; min-width: 120px;">
                                <div class="progress-bar-wrap" style="flex: 1;">
                                    <div class="progress-bar" style="width: {{ $pct }}%; background: {{ $pct >= 80 ? '#34d399' : ($pct >= 50 ? '#fbbf24' : '#f87171') }};"></div>
                                </div>
                                <span style="font-size: 12px; font-weight: 700; color: {{ $pct >= 80 ? '#34d399' : ($pct >= 50 ? '#fbbf24' : '#f87171') }};">{{ $pct }}%</span>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
@endif


{{-- ============================================================= --}}
{{-- MODAL: BUAT JADWAL --}}
{{-- ============================================================= --}}
@if($isAdmin)
<div id="modal-jadwal" class="ronda-modal" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); backdrop-filter:blur(5px); z-index:1000; align-items:center; justify-content:center; padding: 20px;">
    <div class="card" style="width: 100%; max-width: 600px; max-height: 90vh; overflow-y: auto;">
        <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-calendar-plus"></i> Buat Jadwal Ronda Baru</div>
            <button onclick="document.getElementById('modal-jadwal').style.display='none';" class="btn btn-secondary" style="padding: 4px 8px;">&times;</button>
        </div>
        <form action="{{ route('ronda.store') }}" method="POST" style="padding: 20px;">
            @csrf
            <div class="grid grid-2" style="gap: 12px;">
                <div class="form-group">
                    <label>Tanggal Ronda</label>
                    <input type="date" name="schedule_date" class="form-control" required onchange="autoFillDay(this)">
                </div>
                <div class="form-group">
                    <label>Hari</label>
                    <input type="text" name="day_name" id="day_name_input" class="form-control" placeholder="Otomatis terisi" required>
                </div>
            </div>
            <div class="grid grid-2" style="gap: 12px;">
                <div class="form-group">
                    <label>Jam Mulai</label>
                    <input type="time" name="start_time" class="form-control" value="21:00" required>
                </div>
                <div class="form-group">
                    <label>Jam Selesai</label>
                    <input type="time" name="end_time" class="form-control" value="05:00" required>
                </div>
            </div>
            <div class="form-group">
                <label>Kelompok / Shift</label>
                <select name="shift_group" class="form-control" required>
                    <option value="Kelompok 1">Kelompok 1</option>
                    <option value="Kelompok 2">Kelompok 2</option>
                    <option value="Kelompok 3">Kelompok 3</option>
                    <option value="Shift Pagi">Shift Pagi</option>
                    <option value="Shift Malam">Shift Malam</option>
                </select>
            </div>
            <div class="form-group">
                <label>Pilih Petugas Ronda <span style="color: var(--primary);">(bisa pilih lebih dari satu)</span></label>
                <div style="border: 1px solid var(--border-color); border-radius: 10px; max-height: 200px; overflow-y: auto; padding: 8px;">
                    @foreach($wargaList as $w)
                    <label style="display: flex; align-items: center; gap: 8px; padding: 6px 8px; border-radius: 6px; cursor: pointer; transition: background 0.15s;" onmouseover="this.style.background='rgba(99,102,241,0.07)'" onmouseout="this.style.background='none'">
                        <input type="checkbox" name="members[]" value="{{ $w->id }}" style="accent-color: var(--primary);">
                        <div>
                            <div style="font-size: 13px; font-weight: 600; color: var(--text-heading);">{{ $w->name }}</div>
                            <div style="font-size: 11px; color: var(--text-muted);">{{ $w->address ?? '-' }} &bull; <span class="user-role-badge role-{{ $w->role }}" style="font-size: 9px;">{{ $w->role }}</span></div>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>
            <div class="form-group">
                <label>Catatan Tambahan (opsional)</label>
                <textarea name="notes" class="form-control" rows="2" placeholder="Misal: Harap membawa senter dan HT."></textarea>
            </div>
            <div style="display: flex; gap: 8px; justify-content: flex-end; margin-top: 8px;">
                <button type="button" onclick="document.getElementById('modal-jadwal').style.display='none';" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Buat Jadwal</button>
            </div>
        </form>
    </div>
</div>
@endif

{{-- ============================================================= --}}
{{-- MODAL: ABSENSI --}}
{{-- ============================================================= --}}
<div id="modal-absensi" class="ronda-modal" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); backdrop-filter:blur(5px); z-index:1000; align-items:center; justify-content:center; padding: 20px;">
    <div class="card" style="width: 100%; max-width: 480px;">
        <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-clipboard-check"></i> Isi Absensi Ronda</div>
            <button onclick="document.getElementById('modal-absensi').style.display='none';" class="btn btn-secondary" style="padding: 4px 8px;">&times;</button>
        </div>
        <form action="{{ route('ronda.absensi') }}" method="POST" style="padding: 20px;">
            @csrf
            <input type="hidden" name="ronda_schedule_id" id="absensi_schedule_id">
            <input type="hidden" name="user_id" id="absensi_user_id">
            <div class="form-group">
                <label>Petugas</label>
                <input type="text" id="absensi_user_name" class="form-control" disabled style="color: var(--text-muted);">
            </div>
            <div class="form-group">
                <label>Status Kehadiran</label>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                    @foreach(['hadir' => ['Hadir', '#34d399', 'fa-check-circle'], 'izin' => ['Izin', '#fbbf24', 'fa-clock'], 'sakit' => ['Sakit', '#38bdf8', 'fa-kit-medical'], 'tidak_hadir' => ['Tidak Hadir', '#f87171', 'fa-circle-xmark']] as $val => [$label, $color, $icon])
                    <label style="display: flex; align-items: center; gap: 8px; padding: 10px 12px; border-radius: 10px; cursor: pointer; border: 2px solid var(--border-color); transition: all 0.2s;" id="status-label-{{ $val }}" onclick="selectStatus('{{ $val }}')">
                        <input type="radio" name="status" value="{{ $val }}" id="status_{{ $val }}" style="display: none;" onchange="toggleSubstitute(this.value)">
                        <i class="fa-solid {{ $icon }}" style="color: {{ $color }};"></i>
                        <span style="font-weight: 700; font-size: 13px; color: var(--text-heading);">{{ $label }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
            <div class="form-group">
                <label>Catatan / Alasan</label>
                <textarea name="notes" id="absensi_notes" class="form-control" rows="2" placeholder="Opsional..."></textarea>
            </div>
            <div id="substitute-section" style="display: none; border: 1px solid rgba(245,158,11,0.3); border-radius: 10px; padding: 14px; background: rgba(245,158,11,0.05); margin-bottom: 12px;">
                <div style="font-size: 12px; font-weight: 700; color: #fbbf24; margin-bottom: 10px;"><i class="fa-solid fa-arrows-rotate"></i> Data Petugas Pengganti (opsional)</div>
                <div class="form-group" style="margin-bottom: 8px;">
                    <label style="font-size: 12px;">Petugas Pengganti</label>
                    <select name="substitute_user_id" id="substitute_user_id" class="form-control" style="font-size: 13px;">
                        <option value="">-- Tidak Ada Pengganti --</option>
                        @foreach($wargaList as $w)
                        <option value="{{ $w->id }}">{{ $w->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin: 0;">
                    <label style="font-size: 12px;">Alasan Penggantian</label>
                    <textarea name="substitute_reason" id="substitute_reason" class="form-control" rows="2" placeholder="Misal: Petugas pergi ke luar kota."></textarea>
                </div>
            </div>
            <div style="display: flex; gap: 8px; justify-content: flex-end;">
                <button type="button" onclick="document.getElementById('modal-absensi').style.display='none';" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Simpan Absensi</button>
            </div>
        </form>
    </div>
</div>

{{-- ============================================================= --}}
{{-- MODAL: LAPORAN KEGIATAN --}}
{{-- ============================================================= --}}
<div id="modal-laporan" class="ronda-modal" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); backdrop-filter:blur(5px); z-index:1000; align-items:center; justify-content:center; padding: 20px;">
    <div class="card" style="width: 100%; max-width: 520px; max-height: 90vh; overflow-y: auto;">
        <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-file-pen"></i> Laporan Kegiatan Ronda</div>
            <button onclick="document.getElementById('modal-laporan').style.display='none';" class="btn btn-secondary" style="padding: 4px 8px;">&times;</button>
        </div>
        <form action="{{ route('ronda.report') }}" method="POST" style="padding: 20px;">
            @csrf
            <div class="form-group">
                <label>Jadwal Ronda <span style="color: var(--danger);">*</span></label>
                <div id="laporan_schedule_select_container" style="display: none;">
                    <select name="ronda_schedule_id" id="laporan_schedule_id_select" class="form-control">
                        <option value="" disabled selected>-- Pilih Jadwal Ronda Anda --</option>
                        @foreach($schedules as $s)
                            <option value="{{ $s->id }}">{{ $s->day_name }}, {{ $s->schedule_date->format('d M Y') }} ({{ $s->shift_group }})</option>
                        @endforeach
                    </select>
                </div>
                <div id="laporan_schedule_input_container">
                    <input type="hidden" name="ronda_schedule_id" id="laporan_schedule_id">
                    <input type="text" id="laporan_schedule_name" class="form-control" disabled style="color: var(--text-muted);">
                </div>
            </div>
            <div class="form-group">
                <label>Status Kondisi Lingkungan</label>
                <div style="display: flex; gap: 8px;">
                    <label style="flex: 1; display: flex; align-items: center; justify-content: center; gap: 6px; padding: 10px; border-radius: 10px; border: 2px solid var(--border-color); cursor: pointer; font-weight: 700; font-size: 13px; transition: all 0.2s;" onclick="selectKondisi('aman', this)" id="k-aman">
                        <input type="radio" name="kondisi" value="aman" style="display: none;"><i class="fa-solid fa-shield-check" style="color: #34d399;"></i> Aman
                    </label>
                    <label style="flex: 1; display: flex; align-items: center; justify-content: center; gap: 6px; padding: 10px; border-radius: 10px; border: 2px solid var(--border-color); cursor: pointer; font-weight: 700; font-size: 13px; transition: all 0.2s;" onclick="selectKondisi('waspada', this)" id="k-waspada">
                        <input type="radio" name="kondisi" value="waspada" style="display: none;"><i class="fa-solid fa-triangle-exclamation" style="color: #fbbf24;"></i> Waspada
                    </label>
                    <label style="flex: 1; display: flex; align-items: center; justify-content: center; gap: 6px; padding: 10px; border-radius: 10px; border: 2px solid var(--border-color); cursor: pointer; font-weight: 700; font-size: 13px; transition: all 0.2s;" onclick="selectKondisi('darurat', this)" id="k-darurat">
                        <input type="radio" name="kondisi" value="darurat" style="display: none;"><i class="fa-solid fa-circle-exclamation" style="color: #f87171;"></i> Darurat
                    </label>
                </div>
            </div>
            <div class="form-group">
                <label>Deskripsi Kondisi Lingkungan <span style="color: var(--danger);">*</span></label>
                <textarea name="kondisi_lingkungan" class="form-control" rows="3" placeholder="Deskripsikan kondisi lingkungan secara umum..." required></textarea>
            </div>
            <div class="form-group">
                <label>Kejadian yang Ditemukan <span style="color: var(--text-muted); font-size: 11px;">(opsional)</span></label>
                <textarea name="kejadian" class="form-control" rows="2" placeholder="Misal: Ditemukan motor mencurigakan di depan pos ronda..."></textarea>
            </div>
            <div class="form-group">
                <label>Catatan Lainnya <span style="color: var(--text-muted); font-size: 11px;">(opsional)</span></label>
                <textarea name="catatan" class="form-control" rows="2" placeholder="Saran, rekomendasi, atau catatan penting lainnya..."></textarea>
            </div>
            <div style="display: flex; gap: 8px; justify-content: flex-end;">
                <button type="button" onclick="document.getElementById('modal-laporan').style.display='none';" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> Kirim Laporan</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
// ===== TAB SWITCHING =====
function switchTab(name) {
    document.querySelectorAll('.ronda-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.ronda-tab').forEach(t => t.classList.remove('active'));
    const panel = document.getElementById('panel-' + name);
    if (panel) panel.classList.add('active');
    // Find matching tab button
    document.querySelectorAll('.ronda-tab').forEach(t => {
        if (t.getAttribute('onclick') && t.getAttribute('onclick').includes(name)) t.classList.add('active');
    });
    // Save tab in URL hash
    history.replaceState(null, null, '#' + name);
}

// Restore tab from URL hash
(function() {
    const hash = window.location.hash.replace('#', '');
    if (hash && document.getElementById('panel-' + hash)) switchTab(hash);
    // Also check GET param
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('tab')) switchTab(urlParams.get('tab'));
})();

// ===== AUTO FILL DAY NAME =====
function autoFillDay(input) {
    const date = new Date(input.value);
    const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    document.getElementById('day_name_input').value = days[date.getDay()];
}

// ===== ABSENSI MODAL =====
function openAbsensiModal(schedId, userId, userName, currentStatus, currentNotes, subUserId, subReason) {
    document.getElementById('absensi_schedule_id').value = schedId;
    document.getElementById('absensi_user_id').value = userId;
    document.getElementById('absensi_user_name').value = userName;
    document.getElementById('absensi_notes').value = currentNotes;
    document.getElementById('substitute_user_id').value = subUserId || '';
    document.getElementById('substitute_reason').value = subReason;

    // Reset all status labels
    ['hadir', 'izin', 'sakit', 'tidak_hadir'].forEach(s => {
        const lbl = document.getElementById('status-label-' + s);
        if (lbl) lbl.style.borderColor = 'var(--border-color)';
    });

    if (currentStatus) {
        selectStatus(currentStatus);
        document.getElementById('status_' + currentStatus).checked = true;
        toggleSubstitute(currentStatus);
    }

    document.getElementById('modal-absensi').style.display = 'flex';
}

function selectStatus(val) {
    ['hadir', 'izin', 'sakit', 'tidak_hadir'].forEach(s => {
        const lbl = document.getElementById('status-label-' + s);
        if (lbl) lbl.style.borderColor = 'var(--border-color)';
    });
    const lbl = document.getElementById('status-label-' + val);
    if (lbl) {
        const colors = { hadir: '#34d399', izin: '#fbbf24', sakit: '#38bdf8', tidak_hadir: '#f87171' };
        lbl.style.borderColor = colors[val] || 'var(--primary)';
    }
    document.getElementById('status_' + val).checked = true;
    toggleSubstitute(val);
}

function toggleSubstitute(status) {
    const sec = document.getElementById('substitute-section');
    sec.style.display = (status !== 'hadir' && status !== '') ? 'block' : 'none';
}

// ===== LAPORAN MODAL =====
function openLaporanModal(schedId, schedName) {
    const selectContainer = document.getElementById('laporan_schedule_select_container');
    const inputContainer = document.getElementById('laporan_schedule_input_container');
    const selectEl = document.getElementById('laporan_schedule_id_select');
    const hiddenInput = document.getElementById('laporan_schedule_id');
    const textInput = document.getElementById('laporan_schedule_name');

    if (schedId) {
        // Mode contextual (dari tombol absensi)
        selectContainer.style.display = 'none';
        selectEl.disabled = true;
        selectEl.required = false;
        
        inputContainer.style.display = 'block';
        hiddenInput.value = schedId;
        hiddenInput.disabled = false;
        textInput.value = schedName;
    } else {
        // Mode general (dari tab laporan)
        inputContainer.style.display = 'none';
        hiddenInput.disabled = true;
        
        selectContainer.style.display = 'block';
        selectEl.disabled = false;
        selectEl.required = true;
        selectEl.value = '';
    }

    // Reset kondisi
    ['aman', 'waspada', 'darurat'].forEach(k => {
        const el = document.getElementById('k-' + k);
        if (el) el.style.borderColor = 'var(--border-color)';
    });
    // Uncheck radio button kondisi
    document.querySelectorAll('input[name="kondisi"]').forEach(radio => {
        radio.checked = false;
    });
    // Reset textareas
    document.querySelector('textarea[name="kondisi_lingkungan"]').value = '';
    document.querySelector('textarea[name="kejadian"]').value = '';
    document.querySelector('textarea[name="catatan"]').value = '';

    document.getElementById('modal-laporan').style.display = 'flex';
}

let selectedKondisi = null;
function selectKondisi(val, el) {
    ['aman', 'waspada', 'darurat'].forEach(k => {
        const e = document.getElementById('k-' + k);
        if (e) e.style.borderColor = 'var(--border-color)';
    });
    const colors = { aman: '#34d399', waspada: '#fbbf24', darurat: '#f87171' };
    el.style.borderColor = colors[val];
    el.querySelector('input').checked = true;
    selectedKondisi = val;
}
</script>
@endpush
