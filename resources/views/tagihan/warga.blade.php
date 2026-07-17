@extends('layouts.app')

@section('title', 'Tagihan Saya')
@section('page_title', 'Status & Penagihan Iuran Saya')

@section('content')
<!-- Header Row -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 style="font-size: 18px; font-weight: 700; color: #fff;">Daftar Tagihan Iuran Anda</h2>
        <p style="font-size: 13px; color: var(--text-muted);">Pantau status pembayaran iuran wajib dan kas sosial milik keluarga Anda.</p>
    </div>
</div>

<!-- Aggregated Billing Stats for Citizen -->
<div class="grid grid-3" style="margin-bottom: 24px;">
    <div class="card metric-card" style="border-left: 4px solid var(--danger);">
        <div class="metric-icon" style="background: var(--gradient-amber);">
            <i class="fa-solid fa-clock-rotate-left"></i>
        </div>
        <div class="metric-value" style="color: #f87171;">Rp {{ number_format($unpaidSum, 0, ',', '.') }}</div>
        <div class="metric-sub">Total Belum Dibayar</div>
    </div>

    <div class="card metric-card" style="border-left: 4px solid var(--warning);">
        <div class="metric-icon" style="background: var(--gradient-sky);">
            <i class="fa-solid fa-hourglass-half"></i>
        </div>
        <div class="metric-value" style="color: #fbbf24;">Rp {{ number_format($pendingSum, 0, ',', '.') }}</div>
        <div class="metric-sub">Menunggu Verifikasi</div>
    </div>

    <div class="card metric-card" style="border-left: 4px solid var(--success);">
        <div class="metric-icon" style="background: var(--gradient-emerald);">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <div class="metric-value" style="color: #34d399;">Rp {{ number_format($paidSum, 0, ',', '.') }}</div>
        <div class="metric-sub">Total Pembayaran Lunas</div>
    </div>
</div>

<!-- Citizen Billing Table -->
<div class="card" style="margin-bottom: 24px;">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Kategori Iuran</th>
                    <th>Periode</th>
                    <th>Nominal</th>
                    <th>Status Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tagihans as $t)
                <tr>
                    <td>
                        @if($t->iuranType && $t->iuranType->category)
                            <span style="font-size: 10px; background: rgba(99, 102, 241, 0.15); color: var(--primary); padding: 2px 6px; border-radius: 4px; display: inline-block; margin-bottom: 4px; font-weight: 700;">
                                {{ $t->iuranType->category->name }}
                            </span>
                        @endif
                        <div><strong>{{ $t->iuranType->name ?? '-' }}</strong></div>
                        <small style="color: var(--text-muted);">{{ $t->iuranType->description ?? '-' }}</small>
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
                    <td>
                        @if($t->status === 'unpaid')
                            <button onclick="openQrisModal({{ $t->id }}, '{{ $t->iuranType->name }}', '{{ $t->month_name }} {{ $t->period_year }}', {{ $t->amount }})" class="btn btn-primary" style="padding: 6px 12px; font-size: 12px; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-qrcode"></i> Bayar via QRIS
                            </button>
                        @elseif($t->status === 'pending' && $t->iuranPayment)
                            <small style="color: var(--text-muted); font-style: italic;">
                                Menunggu verifikasi ({{ $t->iuranPayment->payment_method === 'qris' ? 'QRIS' : 'Transfer' }})
                            </small>
                        @else
                            <span style="color: #34d399; font-weight: 700; font-size: 12px;">
                                <i class="fa-solid fa-circle-check"></i> Selesai
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 30px;">
                        <i class="fa-solid fa-file-circle-check" style="font-size: 32px; color: var(--border-color); margin-bottom: 8px; display: block;"></i>
                        Tidak ada data tagihan untuk akun Anda.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Custom Pagination Links -->
<div class="card" style="padding: 16px 24px;">
    @if($tagihans->hasPages())
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <!-- Info text -->
        <div style="font-size: 13px; color: var(--text-muted);">
            Menampilkan <strong>{{ $tagihans->firstItem() }}</strong> sampai <strong>{{ $tagihans->lastItem() }}</strong> dari <strong>{{ $tagihans->total() }}</strong> tagihan Anda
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
        Menampilkan <strong>{{ $tagihans->total() }}</strong> tagihan Anda
    </div>
    @endif
</div>

<!-- Modal QRIS Payment Form -->
<div id="modal-qris" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.75); backdrop-filter: blur(5px); z-index: 1000; align-items: flex-start; justify-content: center; overflow-y: auto; padding: 20px 0;">
    <div class="card" style="width: 100%; max-width: 480px; margin: 16px auto;">
        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
            <div class="card-title" style="display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-qrcode" style="color: var(--primary);"></i>
                <span>Pembayaran Tagihan via QRIS</span>
            </div>
            <button onclick="document.getElementById('modal-qris').style.display='none';" class="btn btn-secondary" style="padding: 4px 8px; font-size: 16px; cursor: pointer;">&times;</button>
        </div>

        <form id="form-qris" action="" method="POST" enctype="multipart/form-data">
            @csrf
            
            <!-- Summary Info -->
            <div style="background: var(--bg-body); border: 1px solid var(--border-color); border-radius: 8px; padding: 12px 16px; margin-bottom: 16px;">
                <table style="width: 100%; font-size: 12px; border-collapse: collapse;">
                    <tr>
                        <td style="color: var(--text-muted); padding: 4px 0;">Jenis Iuran:</td>
                        <td id="modal-category" style="font-weight: 700; text-align: right; color: #fff;">-</td>
                    </tr>
                    <tr>
                        <td style="color: var(--text-muted); padding: 4px 0;">Periode:</td>
                        <td id="modal-period" style="font-weight: 700; text-align: right; color: #fff;">-</td>
                    </tr>
                    <tr>
                        <td style="color: var(--text-muted); padding: 4px 0;">Jumlah Tagihan:</td>
                        <td id="modal-amount" style="font-weight: 800; text-align: right; color: #34d399; font-size: 14px;">-</td>
                    </tr>
                </table>
            </div>

            <!-- QRIS Barcode Image Card -->
            <div style="display: flex; flex-direction: column; align-items: center; background: #fff; border-radius: 12px; padding: 16px; margin-bottom: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                <img src="{{ asset('uploads/qris.png') }}" style="width: 220px; height: auto; object-fit: contain; margin-bottom: 8px;" alt="QRIS Scan Code">
                <span style="font-size: 11px; color: #64748b; font-weight: 700; letter-spacing: 0.5px; text-transform: uppercase;">RT 01 Graha Asri Merchant</span>
            </div>

            <!-- Instructions -->
            <p style="font-size: 11px; color: var(--text-muted); line-height: 1.5; margin-bottom: 16px;">
                <i class="fa-solid fa-circle-info" style="color: var(--primary);"></i> Scan QRIS di atas dengan aplikasi dompet digital Anda (GoPay, OVO, Dana, LinkAja) atau Mobile Banking. Transfer nominal pas yang tertera di atas, kemudian unggah bukti transfer di bawah ini.
            </p>

            <!-- File Upload -->
            <div class="form-group">
                <label style="font-size: 12px; font-weight: 700; color: #fff;">Unggah Bukti Pembayaran <span style="color: var(--danger);">*</span></label>
                <input type="file" name="proof_image" class="form-control" accept="image/*" required>
                <small style="font-size: 11px; color: var(--text-muted);">Format JPG, PNG, atau WEBP. Maksimal 2MB.</small>
            </div>

            <!-- Notes -->
            <div class="form-group" style="margin-top: 10px;">
                <label style="font-size: 12px; font-weight: 700; color: #fff;">Catatan Tambahan (Opsional)</label>
                <input type="text" name="notes" class="form-control" placeholder="Contoh: Pembayaran melalui dompet DANA Budi">
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                <button type="button" onclick="document.getElementById('modal-qris').style.display='none';" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">Kirim Pembayaran</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openQrisModal(id, category, period, amount) {
        document.getElementById('modal-qris').style.display = 'flex';
        document.getElementById('form-qris').action = '/tagihan/bayar-qris/' + id;
        document.getElementById('modal-category').innerText = category;
        document.getElementById('modal-period').innerText = period;
        document.getElementById('modal-amount').innerText = 'Rp ' + amount.toLocaleString('id-ID');
    }
</script>
@endsection
