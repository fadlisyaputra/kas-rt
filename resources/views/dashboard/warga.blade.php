@extends('layouts.app')

@section('title', 'Portal Warga')
@section('page_title', 'Portal Layanan Warga Mandiri')

@section('content')
<!-- Warga Welcome Banner -->
<div class="card" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.2) 0%, rgba(14, 165, 233, 0.2) 100%); margin-bottom: 24px;">
    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
        <div style="display: flex; align-items: center; gap: 16px;">
            @if($user->avatar)
                <img src="{{ asset($user->avatar) }}" alt="Avatar" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.15);">
            @else
                <div class="user-avatar" style="width: 50px; height: 50px; font-size: 16px;">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
            @endif
            <div>
                <h2 style="font-size: 20px; font-weight: 800; color: #fff; margin-bottom: 4px;">Halo, {{ $user->name }} 👋</h2>
                <p style="color: var(--text-muted); font-size: 13px;">Alamat: <strong>{{ $user->address ?? 'Belum disetel' }}</strong> &bull; Status Warga: <strong>{{ strtoupper($user->status_warga) }}</strong></p>
            </div>
        </div>

        <div>
            @if($hasPaidThisMonth)
                <div class="badge badge-success" style="padding: 10px 18px; font-size: 13px;">
                    <i class="fa-solid fa-circle-check"></i> Iuran Bulan Ini Lunas
                </div>
            @else
                <div class="badge badge-pending" style="padding: 10px 18px; font-size: 13px;">
                    <i class="fa-solid fa-clock"></i> Tagihan Iuran Menunggu Pembayaran
                </div>
            @endif
        </div>
    </div>
</div>

<div class="grid grid-3" style="margin-bottom: 24px;">
    <div class="card metric-card">
        <div class="metric-icon" style="background: var(--gradient-accent);">
            <i class="fa-solid fa-wallet"></i>
        </div>
        <div class="metric-value">Rp {{ number_format($totalKas, 0, ',', '.') }}</div>
        <div class="metric-sub">Saldo Kas RT 01 Terbuka</div>
    </div>

    <div class="card metric-card">
        <div class="metric-icon" style="background: var(--gradient-emerald);">
            <i class="fa-solid fa-arrow-down"></i>
        </div>
        <div class="metric-value" style="color: #34d399;">Rp {{ number_format($pemasukanBulanIni, 0, ',', '.') }}</div>
        <div class="metric-sub">Pemasukan Kas RT Bulan Ini</div>
    </div>

    <div class="card metric-card">
        <div class="metric-icon" style="background: var(--gradient-amber);">
            <i class="fa-solid fa-arrow-up"></i>
        </div>
        <div class="metric-value" style="color: #f87171;">Rp {{ number_format($pengeluaranBulanIni, 0, ',', '.') }}</div>
        <div class="metric-sub">Pengeluaran Kas RT Bulan Ini</div>
    </div>
</div>

<!-- Tabs Navigation -->
<div style="display: flex; gap: 8px; border-bottom: 1px solid var(--border-color); padding-bottom: 1px; margin-bottom: 24px; overflow-x: auto; white-space: nowrap;">
    <button class="tab-link active" onclick="openTab(event, 'tab-iuran')" style="padding: 12px 20px; font-size: 13px; font-weight: 700; background: none; border: none; color: var(--text-muted); cursor: pointer; border-bottom: 3px solid transparent; transition: all 0.3s;">
        <i class="fa-solid fa-receipt"></i> Iuran & Tagihan
    </button>
    <button class="tab-link" onclick="openTab(event, 'tab-surat')" style="padding: 12px 20px; font-size: 13px; font-weight: 700; background: none; border: none; color: var(--text-muted); cursor: pointer; border-bottom: 3px solid transparent; transition: all 0.3s;">
        <i class="fa-solid fa-file-signature"></i> Layanan Surat
    </button>
    <button class="tab-link" onclick="openTab(event, 'tab-ronda')" style="padding: 12px 20px; font-size: 13px; font-weight: 700; background: none; border: none; color: var(--text-muted); cursor: pointer; border-bottom: 3px solid transparent; transition: all 0.3s;">
        <i class="fa-solid fa-shield-halved"></i> Ronda Malam
    </button>
    <button class="tab-link" onclick="openTab(event, 'tab-umkm')" style="padding: 12px 20px; font-size: 13px; font-weight: 700; background: none; border: none; color: var(--text-muted); cursor: pointer; border-bottom: 3px solid transparent; transition: all 0.3s;">
        <i class="fa-solid fa-store"></i> UMKM Saya
    </button>
    <button class="tab-link" onclick="openTab(event, 'tab-aspirasi')" style="padding: 12px 20px; font-size: 13px; font-weight: 700; background: none; border: none; color: var(--text-muted); cursor: pointer; border-bottom: 3px solid transparent; transition: all 0.3s;">
        <i class="fa-solid fa-comments"></i> Aduan & Aspirasi
    </button>
    <button class="tab-link" onclick="openTab(event, 'tab-aktivitas')" style="padding: 12px 20px; font-size: 13px; font-weight: 700; background: none; border: none; color: var(--text-muted); cursor: pointer; border-bottom: 3px solid transparent; transition: all 0.3s;">
        <i class="fa-solid fa-clock-rotate-left"></i> Aktivitas Saya
    </button>
</div>

<style>
    .tab-link.active {
        color: var(--primary) !important;
        border-bottom-color: var(--primary) !important;
    }
    .tab-link:hover {
        color: var(--text-heading);
    }
    .tab-content {
        display: none;
        animation: fadeIn 0.35s ease-out forwards;
    }
    .tab-content.active {
        display: block;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<!-- TAB CONTENTS -->

<!-- 1. Iuran & Tagihan -->
<div id="tab-iuran" class="tab-content active">
    <!-- Outstanding Bills Section -->
    @if($myTagihans->count() > 0)
    <div class="card" style="margin-bottom: 24px; border-left: 4px solid var(--danger);">
        <div class="card-header" style="padding-bottom: 8px;">
            <div class="card-title" style="color: #f87171;">
                <i class="fa-solid fa-file-invoice-dollar"></i>
                <span>Tagihan Iuran Belum Lunas (Outstanding Bills)</span>
            </div>
        </div>
        <div class="table-responsive" style="padding: 0 16px 16px 16px;">
            <table style="width: 100%; font-size: 13px;">
                <thead>
                    <tr style="border-bottom: 1px solid var(--border-color);">
                        <th style="text-align: left; padding: 10px 8px;">Kategori Iuran</th>
                        <th style="text-align: left; padding: 10px 8px;">Periode</th>
                        <th style="text-align: left; padding: 10px 8px;">Nominal</th>
                        <th style="text-align: left; padding: 10px 8px;">Status</th>
                        <th style="text-align: right; padding: 10px 8px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($myTagihans as $tagihan)
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.03);">
                        <td style="padding: 12px 8px;"><strong>{{ $tagihan->iuranType->name }}</strong></td>
                        <td style="padding: 12px 8px;">{{ $tagihan->month_name }} {{ $tagihan->period_year }}</td>
                        <td style="padding: 12px 8px; color: #34d399; font-weight: 700;">Rp {{ number_format($tagihan->amount, 0, ',', '.') }}</td>
                        <td style="padding: 12px 8px;">
                            @if($tagihan->status === 'pending')
                                <span class="badge badge-pending" style="font-size: 10px; padding: 3px 8px;">MENUNGGU VERIFIKASI</span>
                            @else
                                <span class="badge badge-danger" style="font-size: 10px; padding: 3px 8px; background: rgba(239, 68, 68, 0.12); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.2);">BELUM BAYAR</span>
                            @endif
                        </td>
                        <td style="padding: 12px 8px; text-align: right;">
                            @if($tagihan->status === 'unpaid')
                                <button type="button" 
                                        onclick="payOutstandingBill({{ $tagihan->iuran_type_id }}, {{ $tagihan->period_month }}, {{ $tagihan->period_year }}, {{ $tagihan->amount }})" 
                                        class="btn btn-primary" 
                                        style="font-size: 11px; padding: 6px 12px; font-weight: 700;">
                                    <i class="fa-solid fa-credit-card"></i> Bayar Sekarang
                                </button>
                            @else
                                <span style="font-size: 11px; color: var(--text-muted); font-style: italic;">Sedang diproses</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="card" style="margin-bottom: 24px; border-left: 4px solid var(--success); background: rgba(16, 185, 129, 0.02);">
        <div style="display: flex; align-items: center; gap: 12px; padding: 16px 20px;">
            <i class="fa-solid fa-circle-check" style="font-size: 20px; color: #34d399;"></i>
            <span style="font-size: 13px; font-weight: 600; color: #34d399;">Selamat! Semua tagihan iuran Anda telah lunas sepenuhnya. Terima kasih atas partisipasi Anda.</span>
        </div>
    </div>
    @endif

    <div class="grid grid-2">
        <!-- Form Upload Bukti Transfer -->
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fa-solid fa-cloud-arrow-up" style="color: var(--primary);"></i>
                    <span>Form Bayar / Upload Bukti Transfer Iuran</span>
                </div>
            </div>

            <form action="{{ route('iuran.pay') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label>Pilih Jenis Iuran</label>
                    <select name="iuran_type_id" class="form-control" required>
                        @foreach($activeIuranTypes as $type)
                            <option value="{{ $type->id }}">
                                @if($type->category)[{{ $type->category->name }}] @endif{{ $type->name }} - Rp {{ number_format($type->amount, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-2" style="gap: 12px;">
                    <div class="form-group">
                        <label>Bulan Iuran</label>
                        <select name="period_month" class="form-control" required>
                            @for($m=1; $m<=12; $m++)
                                <option value="{{ $m }}" {{ date('n') == $m ? 'selected' : '' }}>
                                    {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Tahun</label>
                        <input type="number" name="period_year" class="form-control" value="{{ date('Y') }}" required>
                    </div>
                </div>

                <div class="grid grid-2" style="gap: 12px;">
                    <div class="form-group">
                        <label>Nominal Pembayaran (Rp)</label>
                        <input type="number" name="amount" class="form-control" placeholder="50000" required>
                    </div>

                    <div class="form-group">
                        <label>Metode Pembayaran</label>
                        <select name="payment_method" class="form-control" required>
                            <option value="transfer">Transfer Bank / QRIS</option>
                            <option value="cash">Titip Tunai ke Bendahara</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Upload Foto/Scan Bukti Transfer (Opsional)</label>
                    <input type="file" name="proof_image" class="form-control" accept="image/*">
                </div>

                <div class="form-group">
                    <label>Catatan Tambahan</label>
                    <input type="text" name="notes" class="form-control" placeholder="Contoh: Transfer dari Mandiri / Titip ke pos satpam">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fa-solid fa-paper-plane"></i> Kirim Bukti Pembayaran
                </button>
            </form>
        </div>

        <!-- Payment History Table -->
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fa-solid fa-history" style="color: var(--secondary);"></i>
                    <span>Riwayat Pembayaran Saya</span>
                </div>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Periode</th>
                            <th>Jenis Iuran</th>
                            <th>Nominal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($myPayments as $payment)
                        <tr>
                            <td><strong>{{ $payment->month_name }} {{ $payment->period_year }}</strong></td>
                            <td>{{ $payment->iuranType->name }}</td>
                            <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td>
                                @if($payment->status === 'approved')
                                    <span class="badge badge-success">Disetujui</span>
                                @elseif($payment->status === 'pending')
                                    <span class="badge badge-pending">Menunggu Verifikasi</span>
                                @else
                                    <span class="badge badge-danger">Ditolak</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--text-muted); padding: 20px 0;">Belum ada riwayat pembayaran.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- 2. Layanan Surat -->
<div id="tab-surat" class="tab-content">
    <div class="grid grid-2">
        <!-- Request New Letter Form -->
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fa-solid fa-file-signature" style="color: var(--primary);"></i>
                    <span>Ajukan Surat Pengantar Baru</span>
                </div>
            </div>

            <form action="{{ route('surat.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Jenis Surat Pengantar</label>
                    <select name="letter_type" class="form-control" required>
                        <option value="Surat Pengantar KTP / KK">Surat Pengantar Pembuatan KTP / KK</option>
                        <option value="Surat Keterangan Domisili">Surat Keterangan Domisili Warga</option>
                        <option value="Surat Pengantar SKCK">Surat Pengantar Pembuatan SKCK</option>
                        <option value="Surat Keterangan Belum Menikah">Surat Keterangan Belum Menikah</option>
                        <option value="Surat Keterangan Tidak Mampu">Surat Keterangan Tidak Mampu (SKTM)</option>
                        <option value="Surat Keterangan Kematian">Surat Keterangan Kematian</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Tujuan & Keperluan Pembuatan</label>
                    <textarea name="purpose" class="form-control" rows="4" placeholder="Contoh: Mengurus perpanjangan e-KTP di Kelurahan Sukamaju / Mendaftar beasiswa anak." required></textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fa-solid fa-paper-plane"></i> Kirim Permohonan Surat
                </button>
            </form>
        </div>

        <!-- History of Letter Requests -->
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fa-solid fa-history" style="color: var(--secondary);"></i>
                    <span>Riwayat Pengajuan Surat Saya</span>
                </div>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Jenis Surat</th>
                            <th>Keperluan</th>
                            <th>No. Surat / Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mySurat as $surat)
                        <tr>
                            <td>
                                <strong>{{ $surat->letter_type }}</strong><br>
                                <span style="font-size: 11px; color: var(--text-muted);">{{ $surat->created_at->format('d M Y') }}</span>
                            </td>
                            <td>{{ Str::limit($surat->purpose, 50) }}</td>
                            <td>
                                @if($surat->status === 'approved')
                                    <span class="badge badge-success" style="margin-bottom: 4px;">Disetujui</span><br>
                                    <span style="font-size: 11px; color: var(--text-muted); font-family: monospace;">{{ $surat->letter_number }}</span>
                                @elseif($surat->status === 'pending')
                                    <span class="badge badge-pending">Menunggu RT</span>
                                @else
                                    <span class="badge badge-danger" title="{{ $surat->rejection_reason }}">Ditolak</span>
                                    @if($surat->rejection_reason)
                                        <div style="font-size: 11px; color: var(--danger); margin-top: 2px;">Ket: {{ $surat->rejection_reason }}</div>
                                    @endif
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" style="text-align: center; color: var(--text-muted); padding: 20px 0;">Belum pernah mengajukan surat pengantar.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- 3. Ronda Malam -->
<div id="tab-ronda" class="tab-content">
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-shield-halved" style="color: var(--warning);"></i>
                <span>Jadwal Ronda Malam Saya</span>
            </div>
        </div>

        <div style="font-size: 13px; color: var(--text-muted); margin-bottom: 20px;">
            Berikut adalah jadwal ronda malam yang ditugaskan kepada Anda. Kehadiran sangat diharapkan demi menjaga keamanan lingkungan bersama.
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Hari</th>
                        <th>Tanggal Ronda</th>
                        <th>Kelompok / Regu</th>
                        <th>Status Kehadiran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($myRonda as $ronda)
                    @php
                        $attendance = $ronda->attendanceFor(auth()->id());
                        $status = $attendance ? $attendance->status : 'scheduled';
                    @endphp
                    <tr>
                        <td><strong>{{ $ronda->day_name }}</strong></td>
                        <td>{{ \Carbon\Carbon::parse($ronda->schedule_date)->format('d M Y') }}</td>
                        <td><span class="badge badge-pending">{{ $ronda->shift_group }}</span></td>
                        <td>
                            @if($status === 'hadir')
                                <span class="badge badge-success"><i class="fa-solid fa-circle-check"></i> Hadir</span>
                            @elseif($status === 'tidak_hadir')
                                <span class="badge badge-danger"><i class="fa-solid fa-circle-xmark"></i> Tidak Hadir</span>
                            @elseif($status === 'izin')
                                <span class="badge badge-warning"><i class="fa-solid fa-clock"></i> Izin</span>
                            @elseif($status === 'sakit')
                                <span class="badge badge-info"><i class="fa-solid fa-kit-medical"></i> Sakit</span>
                            @elseif($status === 'scheduled')
                                <span class="badge badge-pending"><i class="fa-solid fa-calendar-day"></i> Terjadwal</span>
                            @else
                                <span class="badge badge-secondary">{{ $status }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--text-muted); padding: 20px 0;">Tidak ada jadwal ronda malam yang terdaftar untuk Anda saat ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- 4. UMKM Saya -->
<div id="tab-umkm" class="tab-content">
    <div class="grid grid-2">
        <!-- Add New Product Form -->
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fa-solid fa-plus-circle" style="color: var(--success);"></i>
                    <span>Daftarkan Produk/Toko UMKM</span>
                </div>
            </div>

            <form action="{{ route('umkm.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label>Nama Toko / Nama Usaha</label>
                    <input type="text" name="store_name" class="form-control" placeholder="Contoh: Katering Sehat Mbak Siti" required>
                </div>

                <div class="form-group">
                    <label>Nama Produk / Jasa</label>
                    <input type="text" name="product_name" class="form-control" placeholder="Contoh: Nasi Tumpeng Komplit" required>
                </div>

                <div class="grid grid-2" style="gap: 12px;">
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="category" class="form-control" required>
                            <option value="Kuliner">Kuliner (Makanan/Minuman)</option>
                            <option value="Jasa">Jasa / Servis</option>
                            <option value="Kerajinan">Kerajinan Tangan</option>
                            <option value="Pakaian">Pakaian & Aksesoris</option>
                            <option value="Lainnya">Kategori Lainnya</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Harga Produk (Rp)</label>
                        <input type="number" name="price" class="form-control" placeholder="35000" required>
                    </div>
                </div>

                <div class="grid grid-2" style="gap: 12px;">
                    <div class="form-group">
                        <label>No. WhatsApp (Hubungi Penjual)</label>
                        <input type="text" name="whatsapp_number" class="form-control" placeholder="Contoh: 0812xxxxxx" required>
                    </div>

                    <div class="form-group">
                        <label>Foto Produk (Maks 3MB)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                </div>

                <div class="form-group">
                    <label>Deskripsi Produk / Detail Usaha</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Jelaskan produk Anda, detail porsi, waktu pemesanan, atau area pengantaran." required></textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fa-solid fa-store"></i> Daftarkan ke Etalase UMKM
                </button>
            </form>
        </div>

        <!-- User's Registered Products -->
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fa-solid fa-store" style="color: var(--secondary);"></i>
                    <span>Produk UMKM Saya</span>
                </div>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Produk & Toko</th>
                            <th>Harga</th>
                            <th>Aksi / Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($myProducts as $prod)
                        <tr>
                            <td>
                                <strong>{{ $prod->product_name }}</strong><br>
                                <span style="font-size: 11px; color: var(--text-muted);"><i class="fa-solid fa-store"></i> {{ $prod->store_name }}</span>
                            </td>
                            <td>Rp {{ number_format($prod->price, 0, ',', '.') }}</td>
                            <td>
                                @if($prod->status === 'approved')
                                    <span class="badge badge-success">Aktif di Etalase</span>
                                @elseif($prod->status === 'pending')
                                    <span class="badge badge-pending">Menunggu Verifikasi</span>
                                @else
                                    <span class="badge badge-danger">Ditolak</span>
                                @endif

                                <form action="{{ route('umkm.destroy', $prod->id) }}" method="POST" style="margin-top: 6px;" onsubmit="return confirm('Hapus produk ini dari etalase?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 2px 6px; font-size: 10px;">
                                        <i class="fa-solid fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" style="text-align: center; color: var(--text-muted); padding: 20px 0;">Belum ada produk yang didaftarkan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- 5. Aduan & Aspirasi -->
<div id="tab-aspirasi" class="tab-content">
    <div class="grid grid-2">
        <!-- New Complaint Form -->
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fa-solid fa-comment-medical" style="color: var(--primary);"></i>
                    <span>Kirim Aspirasi / Aduan Baru</span>
                </div>
            </div>

            <form action="{{ route('aspirasi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label>Judul Aduan / Usulan</label>
                    <input type="text" name="title" class="form-control" placeholder="Contoh: Lampu Penerangan Jalan Gang 2 Mati" required>
                </div>

                <div class="grid grid-2" style="gap: 12px;">
                    <div class="form-group">
                        <label>Kategori Masukan</label>
                        <select name="category" class="form-control" required>
                            <option value="Fasilitas">Fasilitas Umum</option>
                            <option value="Kebersihan">Kebersihan Lingkungan</option>
                            <option value="Keamanan">Keamanan & Ketertiban</option>
                            <option value="Usulan Warga">Usulan / Ide Program</option>
                            <option value="Lainnya">Lain-lain</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Foto Bukti (Opsional)</label>
                        <input type="file" name="photo_evidence" class="form-control" accept="image/*">
                    </div>
                </div>

                <div class="form-group">
                    <label>Isi Aspirasi / Detail Aduan</label>
                    <textarea name="content" class="form-control" rows="4" placeholder="Jelaskan secara rinci mengenai kondisi, lokasi kejadian, atau usulan program yang ingin disampaikan kepada pengurus RT." required></textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fa-solid fa-paper-plane"></i> Kirim Aduan ke RT
                </button>
            </form>
        </div>

        <!-- History of Complaints -->
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <i class="fa-solid fa-history" style="color: var(--secondary);"></i>
                    <span>Laporan Aduan Saya</span>
                </div>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Judul Aduan</th>
                            <th>Status</th>
                            <th>Tanggapan Pengurus RT</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($myAspirasi as $asp)
                        <tr>
                            <td>
                                <strong>{{ $asp->title }}</strong><br>
                                <span style="font-size: 11px; color: var(--text-muted);">Kat: {{ $asp->category }} &bull; {{ $asp->created_at->format('d M Y') }}</span>
                            </td>
                            <td>
                                @if($asp->status === 'resolved')
                                    <span class="badge badge-success">Selesai / Ditanggapi</span>
                                @elseif($asp->status === 'in_progress')
                                    <span class="badge badge-pending">Sedang Diproses</span>
                                @else
                                    <span class="badge badge-danger">Menunggu Tanggapan</span>
                                @endif
                            </td>
                            <td>
                                @if($asp->response_notes)
                                    <div style="font-size: 12px; color: var(--text-main); font-weight: 500;">
                                        {{ $asp->response_notes }}
                                    </div>
                                    <div style="font-size: 10px; color: var(--text-muted); margin-top: 2px;">
                                        Oleh: {{ $asp->responder->name ?? 'Pengurus RT' }}
                                    </div>
                                @else
                                    <span style="font-size: 12px; color: var(--text-muted); font-style: italic;">Belum ada tanggapan.</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" style="text-align: center; color: var(--text-muted); padding: 20px 0;">Belum pernah mengirim aduan atau aspirasi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Tab Aktivitas Saya -->
<div id="tab-aktivitas" class="tab-content">
    <div class="card">
        <div class="card-header" style="margin-bottom: 24px;">
            <div class="card-title">
                <i class="fa-solid fa-clock-rotate-left" style="color: var(--primary);"></i>
                Lini Masa Aktivitas Saya
            </div>
            <span style="font-size: 12px; color: var(--text-muted);">Menampilkan 15 aktivitas terakhir Anda di portal</span>
        </div>

        <div style="position: relative; padding-left: 32px; margin-left: 8px; border-left: 2px dashed var(--border-color);">
            @forelse($myActivities as $act)
                <div style="position: relative; margin-bottom: 30px;">
                    <!-- Timeline Dot / Icon -->
                    @php
                        $icon = 'fa-circle';
                        $bgColor = 'var(--primary)';
                        
                        switch($act->activity) {
                            case 'login':
                                $icon = 'fa-right-to-bracket';
                                $bgColor = '#3b82f6';
                                break;
                            case 'logout':
                                $icon = 'fa-right-from-bracket';
                                $bgColor = '#9ca3af';
                                break;
                            case 'update_profile':
                                $icon = 'fa-user-pen';
                                $bgColor = '#06b6d4';
                                break;
                            case 'request_surat':
                                $icon = 'fa-file-signature';
                                $bgColor = '#6366f1';
                                break;
                            case 'pay_iuran':
                                $icon = 'fa-receipt';
                                $bgColor = '#10b981';
                                break;
                            case 'submit_aspirasi':
                                $icon = 'fa-comment-medical';
                                $bgColor = '#f59e0b';
                                break;
                            case 'add_product':
                                $icon = 'fa-store';
                                $bgColor = '#d97706';
                                break;
                            case 'delete_product':
                                $icon = 'fa-trash-can';
                                $bgColor = '#ef4444';
                                break;
                        }
                    @endphp
                    <div style="position: absolute; left: -44px; top: 2px; width: 26px; height: 26px; border-radius: 50%; background: {{ $bgColor }}; display: flex; align-items: center; justify-content: center; font-size: 11px; color: #fff; box-shadow: 0 0 0 4px var(--bg-card);">
                        <i class="fa-solid {{ $icon }}"></i>
                    </div>

                    <!-- Timeline Content -->
                    <div style="background: rgba(255,255,255,0.015); border: 1px solid var(--border-color); padding: 14px 18px; border-radius: 10px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 6px;">
                            <strong style="font-size: 14px; color: var(--text-heading);">
                                {{ strtoupper(str_replace('_', ' ', $act->activity)) }}
                            </strong>
                            <small style="font-size: 11px; color: var(--text-muted);">
                                <i class="fa-regular fa-clock" style="margin-right: 3px;"></i>
                                {{ $act->created_at->diffForHumans() }} ({{ $act->created_at->format('d M Y, H:i') }})
                            </small>
                        </div>
                        <p style="font-size: 13px; color: var(--text-main); margin-bottom: 8px;">{{ $act->description }}</p>
                        <div style="font-size: 11px; color: var(--text-muted); display: flex; align-items: center; gap: 10px;">
                            <span><i class="fa-solid fa-desktop" style="margin-right: 4px;"></i> IP: {{ $act->ip_address ?? '-' }}</span>
                            <span>&bull;</span>
                            <span style="max-width: 300px; display: inline-block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $act->user_agent }}">
                                <i class="fa-solid fa-code" style="margin-right: 4px;"></i> {{ $act->user_agent ?? '-' }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div style="text-align: center; color: var(--text-muted); padding: 40px 0;">
                    <i class="fa-solid fa-timeline" style="font-size: 40px; color: var(--border-color); margin-bottom: 12px; display: block;"></i>
                    Belum ada riwayat aktivitas yang tercatat.
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>
    function payOutstandingBill(typeId, month, year, amount) {
        const form = document.querySelector('#tab-iuran form');
        if (form) {
            const selectType = form.querySelector('select[name="iuran_type_id"]');
            const selectMonth = form.querySelector('select[name="period_month"]');
            const selectYear = form.querySelector('input[name="period_year"]');
            const inputAmount = form.querySelector('input[name="amount"]');
            
            if (selectType) selectType.value = typeId;
            if (selectMonth) selectMonth.value = month;
            if (selectYear) selectYear.value = year;
            if (inputAmount) inputAmount.value = amount;
            
            // Scroll to the form
            form.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            // Highlight the form briefly to guide user
            form.parentElement.style.transition = 'outline 0.3s ease';
            form.parentElement.style.outline = '2px solid var(--primary)';
            setTimeout(() => {
                form.parentElement.style.outline = '2px solid transparent';
            }, 1500);
        }
    }

    function openTab(evt, tabId) {
        // Hide all tab-content
        const contents = document.getElementsByClassName('tab-content');
        for (let i = 0; i < contents.length; i++) {
            contents[i].classList.remove('active');
        }

        // Deactivate all tab-links
        const links = document.getElementsByClassName('tab-link');
        for (let i = 0; i < links.length; i++) {
            links[i].classList.remove('active');
        }

        // Show target content and mark link active
        document.getElementById(tabId).classList.add('active');
        evt.currentTarget.classList.add('active');
        
        // Save current tab to localStorage
        localStorage.setItem('warga_dashboard_active_tab', tabId);
    }
    
    // Restore tab state on page load
    document.addEventListener("DOMContentLoaded", function() {
        const activeTabId = localStorage.getItem('warga_dashboard_active_tab') || 'tab-iuran';
        const tabButton = Array.from(document.querySelectorAll('.tab-link')).find(btn => btn.getAttribute('onclick').includes(activeTabId));
        if (tabButton) {
            tabButton.click();
        }
    });
</script>
@endsection
