@extends('layouts.app')

@section('title', 'Manajemen Tagihan Warga')
@section('page_title', 'Data Tagihan & Penagihan Iuran Warga')

@section('content')
<!-- Header Row -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 style="font-size: 18px; font-weight: 700; color: #fff;">Manajemen Penagihan Iuran</h2>
        <p style="font-size: 13px; color: var(--text-muted);">Pantau status pembayaran iuran warga, generate tagihan bulanan, dan catat pelunasan tunai.</p>
    </div>

    @if(in_array(auth()->user()->role, ['superadmin', 'bendahara', 'rt']))
    <button onclick="document.getElementById('modal-generate-tagihan').style.display='flex';" class="btn btn-primary">
        <i class="fa-solid fa-file-invoice-dollar"></i> Generate Tagihan Bulanan
    </button>
    @endif
</div>

<!-- Aggregated Billing Stats -->
<div class="grid grid-3" style="margin-bottom: 24px;">
    <div class="card metric-card" style="border-left: 4px solid var(--danger);">
        <div class="metric-icon" style="background: var(--gradient-amber);">
            <i class="fa-solid fa-clock-rotate-left"></i>
        </div>
        <div class="metric-value" style="color: #f87171;">Rp {{ number_format($unpaidSum, 0, ',', '.') }}</div>
        <div class="metric-sub">Total Belum Dibayar (Warga)</div>
    </div>

    <div class="card metric-card" style="border-left: 4px solid var(--warning);">
        <div class="metric-icon" style="background: var(--gradient-sky);">
            <i class="fa-solid fa-hourglass-half"></i>
        </div>
        <div class="metric-value" style="color: #fbbf24;">Rp {{ number_format($pendingSum, 0, ',', '.') }}</div>
        <div class="metric-sub">Menunggu Verifikasi Bukti Bayar</div>
    </div>

    <div class="card metric-card" style="border-left: 4px solid var(--success);">
        <div class="metric-icon" style="background: var(--gradient-emerald);">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <div class="metric-value" style="color: #34d399;">Rp {{ number_format($paidSum, 0, ',', '.') }}</div>
        <div class="metric-sub">Total Pembayaran Lunas</div>
    </div>
</div>

<!-- Search & Filter Bar -->
<div class="card" style="margin-bottom: 24px;">
    <form action="{{ route('tagihan.index') }}" method="GET" style="display: flex; gap: 12px; flex-wrap: wrap;">
        <input type="text" name="search" class="form-control" style="max-width: 300px;" placeholder="Cari warga, alamat, atau iuran..." value="{{ request('search') }}">

        <select name="status" class="form-control" style="width: auto;">
            <option value="">-- Semua Status --</option>
            <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Belum Bayar</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Lunas</option>
        </select>

        <button type="submit" class="btn btn-secondary">
            <i class="fa-solid fa-magnifying-glass"></i> Cari
        </button>
        @if(request()->has('search') || request()->has('status'))
            <a href="{{ route('tagihan.index') }}" class="btn btn-secondary" style="background: none; border: 1px solid var(--border-color); color: var(--text-muted);">Reset</a>
        @endif
    </form>
</div>

<!-- Billing Table -->
<div class="card" style="margin-bottom: 24px;">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Warga / Alamat</th>
                    <th>Nama Iuran</th>
                    <th>Periode</th>
                    <th>Nominal</th>
                    <th>Status</th>
                    @if(in_array(auth()->user()->role, ['superadmin', 'bendahara', 'rt']))
                    <th>Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($tagihans as $t)
                <tr>
                    <td>
                        <strong>{{ $t->user->name ?? '-' }}</strong><br>
                        <small style="color: var(--text-muted);"><i class="fa-solid fa-location-dot"></i> {{ $t->user->address ?? '-' }}</small>
                    </td>
                    <td>
                        @if($t->iuranType && $t->iuranType->category)
                            <span style="font-size: 10px; background: rgba(99, 102, 241, 0.15); color: var(--primary); padding: 2px 6px; border-radius: 4px; display: inline-block; margin-bottom: 4px; font-weight: 700;">
                                {{ $t->iuranType->category->name }}
                            </span>
                        @endif
                        <div>{{ $t->iuranType->name ?? '-' }}</div>
                    </td>
                    <td>
                        <strong>{{ $t->month_name }}</strong> {{ $t->period_year }}
                    </td>
                    <td>
                        <strong>Rp {{ number_format($t->amount, 0, ',', '.') }}</strong>
                    </td>
                    <td>
                        @php
                            $badgeClass = 'badge-danger';
                            if ($t->status === 'paid') {
                                $badgeClass = 'badge-success';
                            } elseif ($t->status === 'pending') {
                                $badgeClass = 'badge-pending';
                            }
                        @endphp
                        <span class="badge {{ $badgeClass }}">
                            @if($t->status === 'paid')
                                LUNAS
                            @elseif($t->status === 'pending')
                                MENUNGGU VERIFIKASI
                            @else
                                BELUM BAYAR
                            @endif
                        </span>
                    </td>
                    @if(in_array(auth()->user()->role, ['superadmin', 'bendahara', 'rt']))
                    <td>
                        @if($t->status === 'unpaid')
                            <form action="{{ route('tagihan.pay_cash', $t->id) }}" method="POST" onsubmit="return confirm('Catat pelunasan tunai untuk tagihan {{ $t->user->name }} sebesar Rp {{ number_format($t->amount, 0, ',', '.') }}?');" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-secondary" style="padding: 4px 8px; font-size: 11px; background: rgba(52, 211, 153, 0.12); color: #34d399; border: 1px solid rgba(52, 211, 153, 0.2);">
                                    <i class="fa-solid fa-money-bill-wave"></i> Bayar Tunai
                                </button>
                            </form>
                        @elseif($t->status === 'pending' && $t->iuranPayment)
                            <a href="{{ route('iuran.index') }}?search={{ urlencode($t->user->name) }}" class="btn btn-secondary" style="padding: 4px 8px; font-size: 11px; background: rgba(251, 191, 36, 0.12); color: #fbbf24; border: 1px solid rgba(251, 191, 36, 0.2); text-decoration: none; display: inline-block;">
                                <i class="fa-solid fa-eye"></i> Periksa Bukti
                            </a>
                        @else
                            <small style="color: var(--text-muted); font-style: italic;">Lunas / Selesai</small>
                        @endif
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 30px;">Tidak ada data tagihan ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Custom Pagination -->
<div class="card" style="padding: 16px 24px;">
    @if($tagihans->hasPages())
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <!-- Info text -->
        <div style="font-size: 13px; color: var(--text-muted);">
            Menampilkan <strong>{{ $tagihans->firstItem() }}</strong> sampai <strong>{{ $tagihans->lastItem() }}</strong> dari <strong>{{ $tagihans->total() }}</strong> tagihan iuran
        </div>

        <!-- Navigation buttons -->
        <div style="display: flex; align-items: center; gap: 8px;">
            @if($tagihans->onFirstPage())
                <span style="display: inline-flex; align-items: center; gap: 6px; padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; background: rgba(255,255,255,0.03); color: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.05); cursor: not-allowed;">
                    <i class="fa-solid fa-chevron-left"></i> Sebelumnya
                </span>
            @else
                <a href="{{ $tagihans->appends(request()->query())->previousPageUrl() }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; background: var(--bg-body); color: var(--text-main); border: 1px solid var(--border-color); text-decoration: none; transition: all 0.3s ease;" class="pagination-btn">
                    <i class="fa-solid fa-chevron-left" style="color: var(--primary);"></i> Sebelumnya
                </a>
            @endif

            <!-- Page indicator -->
            <span style="font-size: 13px; color: var(--text-muted); padding: 0 10px; font-weight: 600;">
                Halaman <strong style="color: var(--text-heading);">{{ $tagihans->currentPage() }}</strong> dari <strong style="color: var(--text-heading);">{{ $tagihans->lastPage() }}</strong>
            </span>

            @if($tagihans->hasMorePages())
                <a href="{{ $tagihans->appends(request()->query())->nextPageUrl() }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; background: var(--bg-body); color: var(--text-main); border: 1px solid var(--border-color); text-decoration: none; transition: all 0.3s ease;" class="pagination-btn">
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
        Menampilkan <strong>{{ $tagihans->total() }}</strong> tagihan iuran
    </div>
    @endif
</div>

<!-- Modal Generate Tagihan -->
@if(in_array(auth()->user()->role, ['superadmin', 'bendahara', 'rt']))
<div id="modal-generate-tagihan" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.7); backdrop-filter: blur(5px); z-index: 1000; align-items: flex-start; justify-content: center; overflow-y: auto; padding: 20px 0;">
    <div class="card" style="width: 100%; max-width: 500px; margin: 16px auto;">
        <div class="card-header">
            <div class="card-title">Generate Tagihan Bulanan Massal</div>
            <button onclick="document.getElementById('modal-generate-tagihan').style.display='none';" class="btn btn-secondary" style="padding: 4px 8px;">&times;</button>
        </div>

        <form action="{{ route('tagihan.generate') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama & Detail Iuran</label>
                <select name="iuran_type_id" class="form-control" required>
                    <option value="" disabled selected>-- Pilih Nama / Detail Iuran --</option>
                    <optgroup label="Berdasarkan Nama Iuran (Massal)">
                        @foreach($categories as $cat)
                            <option value="cat_{{ $cat->id }}">Semua Iuran: {{ $cat->name }}</option>
                        @endforeach
                    </optgroup>
                    <optgroup label="Berdasarkan Detail / Jenis Spesifik">
                        @foreach($iuranTypes as $type)
                            <option value="{{ $type->id }}">
                                @if($type->category)[{{ $type->category->name }}] @endif{{ $type->name }} (Rp {{ number_format($type->amount, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </optgroup>
                </select>
            </div>

            <div class="grid grid-2" style="gap: 12px;">
                <div class="form-group">
                    <label>Bulan Tagihan</label>
                    <select name="period_month" class="form-control" required>
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ date('n') == $m ? 'selected' : '' }}>
                                @php
                                    $months = [
                                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                    ];
                                @endphp
                                {{ $months[$m] }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="form-group">
                    <label>Tahun Tagihan</label>
                    <select name="period_year" class="form-control" required>
                        @for($y = date('Y') - 1; $y <= date('Y') + 1; $y++)
                            <option value="{{ $y }}" {{ date('Y') == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
            </div>

            <p style="font-size: 11px; color: var(--text-muted); margin-top: 10px; line-height: 1.4;">
                <i class="fa-solid fa-info-circle"></i> Sistem akan secara otomatis membuat draf tagihan baru berstatus <strong>Belum Bayar</strong> untuk seluruh warga terdaftar yang belum memiliki tagihan pada kategori dan periode terpilih.
            </p>

            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                <button type="button" onclick="document.getElementById('modal-generate-tagihan').style.display='none';" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">Generate Sekarang</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
