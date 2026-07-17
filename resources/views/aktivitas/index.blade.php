@extends('layouts.app')

@section('title', 'Log Aktivitas Sistem')
@section('page_title', 'Audit Log & Riwayat Aktivitas Portal')

@section('content')
<!-- Header Row -->
<div style="margin-bottom: 24px;">
    <h2 style="font-size: 18px; font-weight: 700; color: #fff;">Log Aktivitas & Audit Sistem</h2>
    <p style="font-size: 13px; color: var(--text-muted);">Riwayat audit otomatis untuk seluruh tindakan penting pengguna di dalam portal RT.</p>
</div>

<!-- Search & Filter Bar -->
<div class="card" style="margin-bottom: 24px;">
    <form action="{{ route('aktivitas.index') }}" method="GET" style="display: flex; gap: 12px; flex-wrap: wrap;">
        <input type="text" name="search" class="form-control" style="max-width: 300px;" placeholder="Cari deskripsi, nama, email, IP..." value="{{ request('search') }}">

        <select name="activity_type" class="form-control" style="width: auto;">
            <option value="">-- Semua Kategori --</option>
            @foreach($activityTypes as $type)
                <option value="{{ $type }}" {{ request('activity_type') == $type ? 'selected' : '' }}>
                    {{ strtoupper(str_replace('_', ' ', $type)) }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn btn-secondary">
            <i class="fa-solid fa-magnifying-glass"></i> Filter
        </button>
        @if(request()->has('search') || request()->has('activity_type'))
            <a href="{{ route('aktivitas.index') }}" class="btn btn-secondary" style="background: none; border: 1px solid var(--border-color); color: var(--text-muted);">Reset</a>
        @endif
    </form>
</div>

<!-- Audit Log Table -->
<div class="card" style="margin-bottom: 24px;">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Waktu (WIB)</th>
                    <th>Nama Pengguna</th>
                    <th>Aksi / Kategori</th>
                    <th>Detail Tindakan</th>
                    <th>IP & Perangkat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td style="white-space: nowrap;">
                        <strong>{{ $log->created_at->format('d M Y') }}</strong><br>
                        <small style="color: var(--text-muted);"><i class="fa-regular fa-clock"></i> {{ $log->created_at->format('H:i:s') }}</small>
                    </td>
                    <td>
                        @if($log->user)
                            <div style="display: flex; align-items: center; gap: 8px;">
                                @if($log->user->avatar)
                                    <img src="{{ asset($log->user->avatar) }}" alt="{{ $log->user->name }}" style="width: 24px; height: 24px; border-radius: 50%; object-fit: cover;">
                                @else
                                    <div class="user-avatar" style="width: 24px; height: 24px; font-size: 9px; font-weight: 800;">
                                        {{ strtoupper(substr($log->user->name, 0, 2)) }}
                                    </div>
                                @endif
                                <div>
                                    <strong>{{ $log->user->name }}</strong><br>
                                    <span class="user-role-badge role-{{ $log->user->role }}" style="font-size: 9px; padding: 0px 4px;">{{ strtoupper($log->user->role) }}</span>
                                </div>
                            </div>
                        @else
                            <span style="color: var(--text-muted); font-style: italic;">Sistem / Tamu</span>
                        @endif
                    </td>
                    <td>
                        @php
                            $badgeColor = 'badge-pending';
                            $activityLabel = strtoupper(str_replace('_', ' ', $log->activity));
                            
                            switch($log->activity) {
                                case 'login':
                                    $badgeColor = 'background: rgba(59, 130, 246, 0.12); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.2);';
                                    break;
                                case 'logout':
                                    $badgeColor = 'background: rgba(156, 163, 175, 0.12); color: #9ca3af; border: 1px solid rgba(156, 163, 175, 0.2);';
                                    break;
                                case 'update_profile':
                                    $badgeColor = 'background: rgba(6, 182, 212, 0.12); color: #22d3ee; border: 1px solid rgba(6, 182, 212, 0.2);';
                                    break;
                                case 'request_surat':
                                    $badgeColor = 'background: rgba(99, 102, 241, 0.12); color: #818cf8; border: 1px solid rgba(99, 102, 241, 0.2);';
                                    break;
                                case 'approve_surat':
                                case 'verify_iuran':
                                case 'respond_aspirasi':
                                    $badgeColor = 'background: rgba(16, 185, 129, 0.12); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.2);';
                                    break;
                                case 'reject_surat':
                                case 'reject_iuran':
                                case 'delete_product':
                                case 'delete_warga':
                                    $badgeColor = 'background: rgba(239, 68, 68, 0.12); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.2);';
                                    break;
                                case 'pay_iuran':
                                    $badgeColor = 'background: rgba(16, 185, 129, 0.12); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.2);';
                                    break;
                                case 'submit_aspirasi':
                                    $badgeColor = 'background: rgba(245, 158, 11, 0.12); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.2);';
                                    break;
                                case 'add_product':
                                    $badgeColor = 'background: rgba(245, 158, 11, 0.12); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.2);';
                                    break;
                                case 'add_warga':
                                case 'update_warga':
                                    $badgeColor = 'background: rgba(139, 92, 246, 0.12); color: #a78bfa; border: 1px solid rgba(139, 92, 246, 0.2);';
                                    break;
                            }
                        @endphp
                        <span style="font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 6px; display: inline-block; text-align: center; width: 100px; {{ $badgeColor }}">
                            {{ $activityLabel }}
                        </span>
                    </td>
                    <td>{{ $log->description }}</td>
                    <td>
                        <span style="font-family: monospace; font-size: 12px; color: var(--text-heading);"><i class="fa-solid fa-desktop" style="font-size: 10px; color: var(--text-muted); margin-right: 4px;"></i> {{ $log->ip_address ?? '-' }}</span><br>
                        <small style="color: var(--text-muted); font-size: 10px; display: block; max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $log->user_agent }}">
                            {{ $log->user_agent ?? '-' }}
                        </small>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 30px;">Tidak ada log aktivitas ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Custom Styled Pagination -->
<div class="card" style="padding: 16px 24px;">
    @if($logs->hasPages())
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <!-- Info text -->
        <div style="font-size: 13px; color: var(--text-muted);">
            Menampilkan <strong>{{ $logs->firstItem() }}</strong> sampai <strong>{{ $logs->lastItem() }}</strong> dari <strong>{{ $logs->total() }}</strong> log audit
        </div>

        <!-- Navigation buttons -->
        <div style="display: flex; align-items: center; gap: 8px;">
            @if($logs->onFirstPage())
                <span style="display: inline-flex; align-items: center; gap: 6px; padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; background: rgba(255,255,255,0.03); color: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.05); cursor: not-allowed;">
                    <i class="fa-solid fa-chevron-left"></i> Sebelumnya
                </span>
            @else
                <a href="{{ $logs->appends(request()->query())->previousPageUrl() }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; background: var(--bg-body); color: var(--text-main); border: 1px solid var(--border-color); text-decoration: none; transition: all 0.3s ease;" class="pagination-btn">
                    <i class="fa-solid fa-chevron-left" style="color: var(--primary);"></i> Sebelumnya
                </a>
            @endif

            <!-- Page indicator -->
            <span style="font-size: 13px; color: var(--text-muted); padding: 0 10px; font-weight: 600;">
                Halaman <strong style="color: var(--text-heading);">{{ $logs->currentPage() }}</strong> dari <strong style="color: var(--text-heading);">{{ $logs->lastPage() }}</strong>
            </span>

            @if($logs->hasMorePages())
                <a href="{{ $logs->appends(request()->query())->nextPageUrl() }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; background: var(--bg-body); color: var(--text-main); border: 1px solid var(--border-color); text-decoration: none; transition: all 0.3s ease;" class="pagination-btn">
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
        Menampilkan <strong>{{ $logs->total() }}</strong> log audit
    </div>
    @endif
</div>
@endsection
