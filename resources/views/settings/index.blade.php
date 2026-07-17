@extends('layouts.app')

@section('title', 'Pengaturan Profil Saya')
@section('page_title', 'Pengaturan Profil & Foto Akun')

@section('content')
<div class="grid grid-2" style="gap: 24px; align-items: start; max-width: 1000px; margin: 0 auto;">
    <!-- Profile Photo Card -->
    <div class="card" style="text-align: center; display: flex; flex-direction: column; align-items: center; padding: 30px 20px;">
        <div class="card-header" style="width: 100%; border-bottom: 1px solid var(--border-color); padding-bottom: 12px; margin-bottom: 24px;">
            <div class="card-title" style="justify-content: center; width: 100%;">
                <i class="fa-solid fa-camera" style="color: var(--primary);"></i>
                <span>Foto Akun / Avatar</span>
            </div>
        </div>

        <div style="position: relative; margin-bottom: 20px;">
            <div id="avatar-preview-container" style="width: 120px; height: 120px; border-radius: 50%; overflow: hidden; background: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 40px; font-weight: 800; color: #fff; border: 4px solid var(--border-color); box-shadow: 0 10px 25px rgba(0,0,0,0.2); transition: all 0.3s ease;">
                @if($user->avatar)
                    <img id="avatar-preview-image" src="{{ asset($user->avatar) }}" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <span id="avatar-initials">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                    <img id="avatar-preview-image" src="" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover; display: none;">
                @endif
            </div>
        </div>

        <h3 style="font-size: 16px; font-weight: 700; color: var(--text-heading); margin-bottom: 4px;">{{ $user->name }}</h3>
        <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 20px;"><i class="fa-solid fa-shield-halved"></i> {{ strtoupper($user->role) }}</p>

        <form id="avatar-form" action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data" style="width: 100%;">
            @csrf
            <input type="hidden" name="name" value="{{ $user->name }}">
            <input type="hidden" name="email" value="{{ $user->email }}">
            <input type="hidden" name="phone" value="{{ $user->phone }}">
            <input type="hidden" name="address" value="{{ $user->address }}">

            <div style="margin-bottom: 16px;">
                <label for="avatar-input" class="btn btn-secondary" style="display: inline-flex; width: 100%; justify-content: center; gap: 8px; cursor: pointer; padding: 12px 14px;">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Pilih Foto Baru
                </label>
                <input id="avatar-input" type="file" name="avatar" accept="image/*" style="display: none;" onchange="previewAvatar(this)">
            </div>
            <p style="font-size: 11px; color: var(--text-muted); margin-bottom: 20px;">Format: JPG, PNG, GIF. Maksimal 2MB.</p>

            <button type="submit" id="save-avatar-btn" class="btn btn-success" style="width: 100%; display: none; justify-content: center;">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Foto Profil
            </button>
        </form>
    </div>

    <!-- Profile Info Card -->
    <div class="card">
        <div class="card-header" style="border-bottom: 1px solid var(--border-color); padding-bottom: 12px; margin-bottom: 20px;">
            <div class="card-title">
                <i class="fa-solid fa-user-gear" style="color: var(--secondary);"></i>
                <span>Informasi Profil Saya</span>
            </div>
        </div>

        @if($errors->any())
            <div class="alert alert-error" style="flex-direction: column; align-items: start; gap: 4px; margin-bottom: 20px;">
                @foreach($errors->all() as $err)
                    <div><i class="fa-solid fa-circle-exclamation"></i> {{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('settings.update') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="form-group">
                <label>Alamat Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            </div>

            <div class="grid grid-2" style="gap: 12px;">
                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 08123456789">
                </div>

                <div class="form-group">
                    <label>Status Warga & Lingkungan</label>
                    <div class="form-control" style="background: rgba(255,255,255,0.05); color: var(--text-muted); cursor: not-allowed; border-color: var(--border-color); padding: 9px 12px;">
                        {{ strtoupper($user->status_warga) }} &bull; {{ $user->rt_rw }}
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Alamat Rumah</label>
                <textarea name="address" class="form-control" rows="2" placeholder="Alamat lengkap, e.g. Blok C1 No. 12">{{ old('address', $user->address) }}</textarea>
            </div>

            <div style="margin-top: 24px; border-top: 1px solid var(--border-color); padding-top: 20px;">
                <h4 style="font-size: 13px; font-weight: 700; color: var(--text-heading); margin-bottom: 12px;"><i class="fa-solid fa-key" style="color: var(--warning);"></i> Ubah Password (Kosongkan jika tidak ingin diubah)</h4>
                
                <div class="grid grid-2" style="gap: 12px;">
                    <div class="form-group">
                        <label>Password Baru</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter">
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 20px; justify-content: center; padding: 12px 14px;">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan Profil
            </button>
        </form>
    </div>
</div>

@if(in_array(auth()->user()->role, ['superadmin', 'rt']))
<div class="card" style="max-width: 1000px; margin: 24px auto 0 auto; padding: 24px;">
    <div class="card-header" style="border-bottom: 1px solid var(--border-color); padding-bottom: 12px; margin-bottom: 20px;">
        <div class="card-title">
            <i class="fa-solid fa-database" style="color: var(--primary);"></i>
            <span>Backup Database Sistem</span>
        </div>
    </div>
    
    <div style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap; justify-content: space-between;">
        <div style="flex: 1; min-width: 280px;">
            <p style="font-size: 13px; color: var(--text-main); margin-bottom: 6px; font-weight: 600;">
                Pencadangan Data Mandiri
            </p>
            <p style="font-size: 12px; color: var(--text-muted); line-height: 1.5;">
                Unduh salinan data seluruh sistem (warga, kas, iuran, dll). Berkas hasil backup dapat digunakan untuk memulihkan data jika terjadi kegagalan sistem. Gunakan fitur ini secara berkala untuk menjaga keamanan data lingkungan RT Anda.
            </p>
        </div>
        <div>
            <form action="{{ route('settings.backup') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary" style="padding: 12px 24px; font-size: 13px; font-weight: 700; gap: 8px;">
                    <i class="fa-solid fa-cloud-arrow-down"></i> Unduh Backup Database
                </button>
            </form>
        </div>
    </div>
</div>
@endif

@push('scripts')
<script>
    function previewAvatar(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const img = document.getElementById('avatar-preview-image');
                const initials = document.getElementById('avatar-initials');
                const container = document.getElementById('avatar-preview-container');
                const saveBtn = document.getElementById('save-avatar-btn');
                
                img.src = e.target.result;
                img.style.display = 'block';
                if (initials) {
                    initials.style.display = 'none';
                }
                
                container.style.borderColor = 'var(--success)';
                saveBtn.style.display = 'inline-flex';
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
@endsection
