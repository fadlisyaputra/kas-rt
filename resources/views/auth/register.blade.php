<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Warga - Aplikasi Kas RT 01</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body {
            background: #0f172a;
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        .bg-glow {
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.25) 0%, rgba(15, 23, 42, 0) 70%);
            top: -100px;
            left: -100px;
            z-index: 1;
        }

        .bg-glow-2 {
            position: absolute;
            width: 450px;
            height: 450px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(14, 165, 233, 0.2) 0%, rgba(15, 23, 42, 0) 70%);
            bottom: -150px;
            right: -150px;
            z-index: 1;
        }

        .register-wrapper {
            width: 100%;
            max-width: 1000px;
            display: grid;
            grid-template-columns: 380px 1fr;
            background: rgba(30, 41, 59, 0.8);
            backdrop-filter: blur(16px);
            border: 1px solid #334155;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            position: relative;
            z-index: 10;
        }

        .register-banner {
            padding: 40px;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.2) 0%, rgba(14, 165, 233, 0.2) 100%);
            border-right: 1px solid #334155;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo .icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #fff;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
        }

        .brand-logo h1 { font-size: 22px; font-weight: 800; color: #fff; }
        .brand-logo p { font-size: 12px; color: #94a3b8; }

        .banner-text h2 { font-size: 22px; font-weight: 700; color: #fff; margin-bottom: 12px; line-height: 1.3; }
        .banner-text p { font-size: 13px; color: #94a3b8; line-height: 1.6; }

        .feature-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-top: 20px;
        }

        .feature-item i {
            font-size: 16px;
            color: #34d399;
            margin-top: 3px;
        }

        .feature-item div h4 { font-size: 13px; font-weight: 700; color: #fff; }
        .feature-item div p { font-size: 11px; color: #94a3b8; margin-top: 2px; }

        .register-form-container {
            padding: 40px;
            max-height: 85vh;
            overflow-y: auto;
        }

        /* Scrollbar custom styling */
        .register-form-container::-webkit-scrollbar {
            width: 6px;
        }
        .register-form-container::-webkit-scrollbar-track {
            background: rgba(0,0,0,0.1);
        }
        .register-form-container::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 3px;
        }
        .register-form-container::-webkit-scrollbar-thumb:hover {
            background: #475569;
        }

        .register-header { margin-bottom: 24px; }
        .register-header h3 { font-size: 22px; font-weight: 700; color: #fff; }
        .register-header p { font-size: 13px; color: #94a3b8; margin-top: 4px; }

        .section-title {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #f59e0b;
            font-weight: 800;
            margin: 20px 0 12px 0;
            border-bottom: 1px solid #334155;
            padding-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 12px; font-weight: 600; color: #94a3b8; margin-bottom: 6px; }
        
        .input-icon-wrapper {
            position: relative;
        }

        .input-icon-wrapper i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
        }

        .form-control {
            width: 100%;
            padding: 11px 14px 11px 42px;
            background: #0f172a;
            border: 1px solid #334155;
            border-radius: 12px;
            color: #fff;
            font-size: 13px;
            transition: all 0.2s;
        }

        .form-control:focus { outline: none; border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2); }

        select.form-control {
            padding-left: 42px;
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml;utf8,<svg fill='white' height='24' viewBox='0 0 24 24' width='24' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/><path d='M0 0h24v24H0z' fill='none'/></svg>");
            background-repeat: no-repeat;
            background-position: right 12px center;
        }

        .grid {
            display: grid;
            gap: 12px;
        }
        .grid-2 { grid-template-columns: 1fr 1fr; }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 15px;
        }

        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(99, 102, 241, 0.5); }

        .alert-danger {
            padding: 12px;
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);
            border-radius: 10px;
            color: #f87171;
            font-size: 13px;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .register-wrapper { grid-template-columns: 1fr; }
            .register-banner { display: none; }
            .register-form-container { max-height: none; overflow-y: visible; }
            .grid-2 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <div class="bg-glow"></div>
    <div class="bg-glow-2"></div>

    <div class="register-wrapper">
        <!-- Banner Side -->
        <div class="register-banner">
            <div class="brand-logo">
                <div class="icon"><i class="fa-solid fa-wallet"></i></div>
                <div>
                    <h1>Kas RT 01</h1>
                    <p>RT 01 / RW 05 Perumahan</p>
                </div>
            </div>

            <div class="banner-text">
                <h2>Selamat Datang Warga Baru!</h2>
                <p>Bergabunglah dengan portal digital RT 01 untuk kemudahan administrasi, transparansi keuangan, dan info posyandu terpadu.</p>

                <div class="feature-item">
                    <i class="fa-solid fa-circle-check"></i>
                    <div>
                        <h4>Manajemen Iuran Mandiri</h4>
                        <p>Bayar iuran dan lihat status tagihan bulanan langsung dari HP Anda.</p>
                    </div>
                </div>

                <div class="feature-item">
                    <i class="fa-solid fa-circle-check"></i>
                    <div>
                        <h4>Pengajuan Surat Praktis</h4>
                        <p>Buat permohonan surat pengantar RT tanpa perlu datang secara langsung.</p>
                    </div>
                </div>

                <div class="feature-item">
                    <i class="fa-solid fa-circle-check"></i>
                    <div>
                        <h4>Info UMKM & Koperasi</h4>
                        <p>Dukung perekonomian lokal dengan fitur UMKM dan Koperasi bersama.</p>
                    </div>
                </div>
            </div>

            <div style="font-size: 11px; color: #64748b;">
                System Powered by Laravel 12 & XAMPP MySQL
            </div>
        </div>

        <!-- Register Form Side -->
        <div class="register-form-container">
            <div class="register-header">
                <h3>Pendaftaran Akun Warga</h3>
                <p>Isi formulir di bawah ini dengan data kependudukan yang valid</p>
            </div>

            @if($errors->any())
                <div class="alert-danger">
                    <i class="fa-solid fa-circle-exclamation"></i> {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <!-- Section 1: Kredensial Akun -->
                <div class="section-title">
                    <i class="fa-solid fa-key"></i> Kredensial Akun
                </div>

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <div class="input-icon-wrapper">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Rian Hidayat" value="{{ old('name') }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Alamat Email</label>
                    <div class="input-icon-wrapper">
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" name="email" class="form-control" placeholder="contoh: rian@email.com" value="{{ old('email') }}" required>
                    </div>
                </div>

                <div class="grid grid-2">
                    <div class="form-group">
                        <label>Kata Sandi</label>
                        <div class="input-icon-wrapper">
                            <i class="fa-solid fa-lock"></i>
                            <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Kata Sandi</label>
                        <div class="input-icon-wrapper">
                            <i class="fa-solid fa-lock"></i>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Ketik ulang kata sandi" required>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Data Kependudukan -->
                <div class="section-title">
                    <i class="fa-solid fa-id-card"></i> Data Kependudukan
                </div>

                <div class="grid grid-2">
                    <div class="form-group">
                        <label>Nomor Kartu Keluarga (KK)</label>
                        <div class="input-icon-wrapper">
                            <i class="fa-solid fa-address-card"></i>
                            <input type="text" name="no_kk" class="form-control" placeholder="16 Digit Nomor KK" value="{{ old('no_kk') }}" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Status Warga</label>
                        <div class="input-icon-wrapper">
                            <i class="fa-solid fa-circle-info"></i>
                            <select name="status_warga" class="form-control" required>
                                <option value="tetap" {{ old('status_warga') == 'tetap' ? 'selected' : '' }}>Warga Tetap</option>
                                <option value="kontrak" {{ old('status_warga') == 'kontrak' ? 'selected' : '' }}>Warga Kontrak</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Alamat Rumah (No. Blok)</label>
                    <div class="input-icon-wrapper">
                        <i class="fa-solid fa-house"></i>
                        <input type="text" name="address" class="form-control" placeholder="Contoh: Blok B3 No. 12" value="{{ old('address') }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Foto KTP (Untuk Validasi Data)</label>
                    <div class="input-icon-wrapper">
                        <i class="fa-solid fa-image"></i>
                        <input type="file" name="foto_ktp" class="form-control" accept="image/*" style="padding-top: 8px;" required>
                    </div>
                    <small style="color: #94a3b8; font-size: 11px; margin-top: 4px; display: block;">Format: JPG, JPEG, PNG. Max: 2MB.</small>
                </div>

                <!-- Section 3: Informasi Pribadi -->
                <div class="section-title">
                    <i class="fa-solid fa-circle-user"></i> Informasi Pribadi
                </div>

                <div class="grid grid-2">
                    <div class="form-group">
                        <label>Umur (Tahun)</label>
                        <div class="input-icon-wrapper">
                            <i class="fa-solid fa-calendar-day"></i>
                            <input type="number" name="umur" class="form-control" placeholder="Contoh: 30" min="0" max="150" value="{{ old('umur') }}" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Status Hubungan dalam KK</label>
                        <div class="input-icon-wrapper">
                            <i class="fa-solid fa-users"></i>
                            <select name="status_kk" class="form-control" required>
                                <option value="Kepala Keluarga" {{ old('status_kk') == 'Kepala Keluarga' ? 'selected' : '' }}>Kepala Keluarga</option>
                                <option value="Istri" {{ old('status_kk') == 'Istri' ? 'selected' : '' }}>Istri</option>
                                <option value="Anak" {{ old('status_kk') == 'Anak' ? 'selected' : '' }}>Anak</option>
                                <option value="Orang Tua" {{ old('status_kk') == 'Orang Tua' ? 'selected' : '' }}>Orang Tua</option>
                                <option value="Anggota Keluarga Lain" {{ old('status_kk') == 'Anggota Keluarga Lain' ? 'selected' : '' }}>Anggota Keluarga Lain</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="grid grid-2">
                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <div class="input-icon-wrapper">
                            <i class="fa-solid fa-venus-mars"></i>
                            <select name="jenis_kelamin" class="form-control" required>
                                <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Agama</label>
                        <div class="input-icon-wrapper">
                            <i class="fa-solid fa-hands-praying"></i>
                            <select name="agama" class="form-control" required>
                                <option value="Islam" {{ old('agama') == 'Islam' ? 'selected' : '' }}>Islam</option>
                                <option value="Protestan" {{ old('agama') == 'Protestan' ? 'selected' : '' }}>Protestan</option>
                                <option value="Katolik" {{ old('agama') == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                <option value="Hindu" {{ old('agama') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                <option value="Buddha" {{ old('agama') == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                <option value="Khonghucu" {{ old('agama') == 'Khonghucu' ? 'selected' : '' }}>Khonghucu</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>No. HP / WhatsApp (Aktif)</label>
                    <div class="input-icon-wrapper">
                        <i class="fa-solid fa-phone"></i>
                        <input type="text" name="phone" class="form-control" placeholder="Contoh: 081234567890" value="{{ old('phone') }}">
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <span>Daftar Akun Warga</span> <i class="fa-solid fa-user-plus"></i>
                </button>
            </form>

            <div style="text-align: center; margin-top: 20px; font-size: 13px; color: #94a3b8;">
                Sudah punya akun? <a href="{{ route('login') }}" style="color: #818cf8; text-decoration: none; font-weight: 700; transition: color 0.2s;">Masuk Sekarang</a>
            </div>
        </div>
    </div>

    <script>
        (function() {
            const saved = localStorage.getItem('kas_rt_theme');
            if (saved) document.documentElement.setAttribute('data-theme', saved);
        })();
    </script>

</body>
</html>
