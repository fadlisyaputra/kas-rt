@extends('layouts.app')

@section('title', 'UMKM & Lapak Warga')
@section('page_title', 'Etalase Usaha Lokal Warga RT 01')

@section('content')
<!-- Header Row -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 style="font-size: 18px; font-weight: 700; color: #fff;">Pasar & Promosi UMKM Warga</h2>
        <p style="font-size: 13px; color: var(--text-muted);">Dukung perekonomian tetangga dengan bertransaksi produk lokal RT 01.</p>
    </div>

    <button onclick="document.getElementById('modal-tambah-umkm').style.display='flex';" class="btn btn-primary">
        <i class="fa-solid fa-store"></i> Daftarkan Usaha Saya
    </button>
</div>

<!-- Marketplace Grid -->
<div class="grid grid-3" style="margin-bottom: 30px; gap: 24px;">
    @forelse($products as $p)
    <div class="card umkm-card" style="display: flex; flex-direction: column; justify-content: space-between; height: 100%; transition: all 0.3s ease;">
        <div>
            <!-- Image Section -->
            <div style="position: relative; overflow: hidden; border-radius: 10px; margin-bottom: 14px;">
                @if($p->image)
                    <img src="{{ asset($p->image) }}" style="width: 100%; height: 180px; object-fit: cover; transition: transform 0.5s ease;" class="umkm-img">
                @else
                    <div style="width: 100%; height: 180px; background: rgba(15,23,42,0.8); display:flex; align-items:center; justify-content:center; color: var(--text-muted); font-size: 40px;">
                        <i class="fa-solid fa-store"></i>
                    </div>
                @endif
                <!-- Category Floating Badge -->
                @php
                    $badgeStyle = 'background: rgba(156, 163, 175, 0.12); color: #9ca3af; border: 1px solid rgba(156, 163, 175, 0.2);';
                    switch($p->category) {
                        case 'Kuliner':
                            $badgeStyle = 'background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.25);';
                            break;
                        case 'Jasa':
                            $badgeStyle = 'background: rgba(59, 130, 246, 0.15); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.25);';
                            break;
                        case 'Sembako':
                            $badgeStyle = 'background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.25);';
                            break;
                        case 'Kerajinan':
                            $badgeStyle = 'background: rgba(139, 92, 246, 0.15); color: #a78bfa; border: 1px solid rgba(139, 92, 246, 0.25);';
                            break;
                    }
                @endphp
                <span style="position: absolute; top: 12px; left: 12px; font-size: 10px; font-weight: 800; padding: 4px 10px; border-radius: 20px; text-transform: uppercase; {{ $badgeStyle }}">
                    {{ $p->category }}
                </span>
            </div>

            <!-- Shop Info -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                <div style="font-size: 12px; font-weight: 700; color: var(--primary); text-transform: uppercase; letter-spacing: 0.5px;">
                    <i class="fa-solid fa-shop" style="margin-right: 4px;"></i> {{ $p->store_name }}
                </div>
                <small style="color: var(--text-muted); font-size: 11px; display: flex; align-items: center; gap: 4px;">
                    @if($p->user && $p->user->avatar)
                        <img src="{{ asset($p->user->avatar) }}" style="width: 16px; height: 16px; border-radius: 50%; object-fit: cover;">
                    @else
                        <i class="fa-solid fa-user-circle"></i>
                    @endif
                    {{ $p->user->name ?? 'Warga' }}
                </small>
            </div>

            <!-- Shop Location -->
            <div style="font-size: 11px; color: var(--text-muted); margin-bottom: 8px; display: flex; align-items: center; gap: 4px;">
                <i class="fa-solid fa-map-marker-alt" style="color: var(--danger);"></i>
                <span>{{ $p->location ?? 'RT 01' }}</span>
            </div>

            <!-- Product details -->
            <h3 style="font-size: 16px; font-weight: 800; color: #fff; margin-bottom: 6px; line-height: 1.3;">{{ $p->product_name }}</h3>
            <p style="font-size: 12px; color: var(--text-muted); line-height: 1.6; margin-bottom: 16px; height: 58px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical;">
                {{ $p->description }}
            </p>
        </div>

        <div>
            <!-- Price and CTA -->
            <div style="border-top: 1px solid var(--border-color); padding-top: 14px; margin-top: 10px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                <div style="font-size: 11px; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">Harga Produk</div>
                <div style="font-size: 18px; font-weight: 800; color: #34d399;">
                    Rp {{ number_format($p->price, 0, ',', '.') }}
                </div>
            </div>

            <div style="display: flex; gap: 8px;">
                <a href="https://wa.me/{{ preg_replace('/^0/', '62', $p->whatsapp_number) }}?text=Halo%20{{ urlencode($p->store_name) }},%20saya%20warga%20RT%2001%20tertarik%20dengan%20produk%20{{ urlencode($p->product_name) }}" target="_blank" class="btn btn-success" style="flex: 1; justify-content: center; font-size: 12px; padding: 10px;">
                    <i class="fa-brands fa-whatsapp" style="font-size: 14px;"></i> Chat WhatsApp
                </a>
                
                @if(in_array(auth()->user()->role, ['superadmin', 'rt']) || $p->user_id === auth()->id())
                <form action="{{ route('umkm.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus produk {{ $p->product_name }} dari etalase?');" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-secondary" style="background: rgba(239, 68, 68, 0.12); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.2); padding: 10px;" title="Hapus Lapak">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 40px; color: var(--text-muted);">
        <i class="fa-solid fa-store-slash" style="font-size: 40px; color: var(--border-color); margin-bottom: 12px;"></i>
        <p>Belum ada produk UMKM terdaftar di lingkungan RT 01.</p>
    </div>
    @endforelse
</div>

<!-- Custom Styled Pagination -->
<div class="card" style="padding: 16px 24px;">
    @if($products->hasPages())
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <!-- Info text -->
        <div style="font-size: 13px; color: var(--text-muted);">
            Menampilkan <strong>{{ $products->firstItem() }}</strong> sampai <strong>{{ $products->lastItem() }}</strong> dari <strong>{{ $products->total() }}</strong> usaha lokal
        </div>

        <!-- Navigation buttons -->
        <div style="display: flex; align-items: center; gap: 8px;">
            @if($products->onFirstPage())
                <span style="display: inline-flex; align-items: center; gap: 6px; padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; background: rgba(255,255,255,0.03); color: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.05); cursor: not-allowed;">
                    <i class="fa-solid fa-chevron-left"></i> Sebelumnya
                </span>
            @else
                <a href="{{ $products->appends(request()->query())->previousPageUrl() }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; background: var(--bg-body); color: var(--text-main); border: 1px solid var(--border-color); text-decoration: none; transition: all 0.3s ease;" class="pagination-btn">
                    <i class="fa-solid fa-chevron-left" style="color: var(--primary);"></i> Sebelumnya
                </a>
            @endif

            <!-- Page indicator -->
            <span style="font-size: 13px; color: var(--text-muted); padding: 0 10px; font-weight: 600;">
                Halaman <strong style="color: var(--text-heading);">{{ $products->currentPage() }}</strong> dari <strong style="color: var(--text-heading);">{{ $products->lastPage() }}</strong>
            </span>

            @if($products->hasMorePages())
                <a href="{{ $products->appends(request()->query())->nextPageUrl() }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; background: var(--bg-body); color: var(--text-main); border: 1px solid var(--border-color); text-decoration: none; transition: all 0.3s ease;" class="pagination-btn">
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
        Menampilkan <strong>{{ $products->total() }}</strong> usaha lokal
    </div>
    @endif
</div>

<!-- Modal Register Product -->
<div id="modal-tambah-umkm" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.7); backdrop-filter: blur(5px); z-index: 1000; align-items:center; justify-content:center;">
    <div class="card" style="width: 100%; max-width: 550px;">
        <div class="card-header">
            <div class="card-title">Daftarkan Produk / Jasa UMKM Anda</div>
            <button onclick="document.getElementById('modal-tambah-umkm').style.display='none';" class="btn btn-secondary" style="padding: 4px 8px;">&times;</button>
        </div>
        <form action="{{ route('umkm.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Nama Pemilik Toko (Warga)</label>
                <input type="text" list="warga-list" id="pemilik-select" class="form-control" placeholder="Cari nama warga pemilik toko..." value="{{ auth()->user()->name }} ({{ auth()->user()->email }})" required>
                <datalist id="warga-list">
                    @foreach($users as $u)
                        <option data-id="{{ $u->id }}" value="{{ $u->name }} ({{ $u->email }})"></option>
                    @endforeach
                </datalist>
                <input type="hidden" name="user_id" id="user_id_hidden" value="{{ auth()->user()->id }}">
            </div>
            <div class="grid grid-2" style="gap: 12px;">
                <div class="form-group">
                    <label>Nama Toko / Usaha</label>
                    <input type="text" name="store_name" class="form-control" placeholder="Contoh: Dapur Mbak Siti" required>
                </div>
                <div class="form-group">
                    <label>Nama Produk / Jasa</label>
                    <input type="text" name="product_name" class="form-control" placeholder="Contoh: Nasi Uduk Gurih" required>
                </div>
            </div>
            <div class="grid grid-2" style="gap: 12px;">
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="category" class="form-control" required>
                        <option value="Kuliner">Kuliner (Makanan/Minuman)</option>
                        <option value="Jasa">Jasa & Servis</option>
                        <option value="Sembako">Sembako & Kebutuhan</option>
                        <option value="Kerajinan">Kerajinan & Fashion</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number" name="price" class="form-control" placeholder="15000" required>
                </div>
            </div>
            <div class="grid grid-2" style="gap: 12px;">
                <div class="form-group">
                    <label>Nomor WhatsApp Pembelian</label>
                    <input type="text" name="whatsapp_number" class="form-control" placeholder="081234567890" value="{{ auth()->user()->phone }}" required>
                </div>
                <div class="form-group">
                    <label>Lokasi Usaha / Lapak</label>
                    <input type="text" name="location" class="form-control" placeholder="Contoh: Blok B3 No. 12 atau Teras Rumah" required>
                </div>
            </div>
            <div class="form-group">
                <label>Foto Produk (Opsional)</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            <div class="form-group">
                <label>Deskripsi Produk</label>
                <textarea name="description" class="form-control" rows="3" required></textarea>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                <button type="button" onclick="document.getElementById('modal-tambah-umkm').style.display='none';" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">Publikasikan Usaha</button>
            </div>
        </form>
    </div>
</div>

<style>
    .umkm-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.3);
        border-color: var(--primary) !important;
    }
    .umkm-card:hover .umkm-img {
        transform: scale(1.05);
    }
</style>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const pemilikSelect = document.getElementById('pemilik-select');
        const hiddenUserId = document.getElementById('user_id_hidden');
        const datalist = document.getElementById('warga-list');

        pemilikSelect.addEventListener('input', function() {
            const val = this.value;
            const options = datalist.options;
            let found = false;

            for (let i = 0; i < options.length; i++) {
                if (options[i].value === val) {
                    hiddenUserId.value = options[i].getAttribute('data-id');
                    found = true;
                    break;
                }
            }

            if (!found) {
                hiddenUserId.value = ''; // Reset if typing something not in list
            }
        });
        
        // Validate on form submit
        const form = pemilikSelect.closest('form');
        form.addEventListener('submit', function(e) {
            if (!hiddenUserId.value) {
                e.preventDefault();
                alert('Silakan pilih pemilik toko dari daftar pencarian warga yang valid.');
            }
        });
    });
</script>
@endpush
@endsection
