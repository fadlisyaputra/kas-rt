<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\IuranType;
use App\Models\IuranPayment;
use App\Models\CashTransaction;
use App\Models\Announcement;
use App\Models\Pengurus;
use App\Models\KoperasiSaving;
use App\Models\KoperasiLoan;
use App\Models\BankSampahEntry;
use App\Models\UmkmProduct;
use App\Models\SuratRequest;
use App\Models\PosyanduRecord;
use App\Models\RondaSchedule;
use App\Models\KegiatanEvent;
use App\Models\RukemFund;
use App\Models\AspirasiComplaint;
use App\Models\AsetInventory;
use App\Models\AsetLoan;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Core Users
        $superadmin = User::create([
            'name' => 'Andi Wijaya',
            'email' => 'admin@kasrt.local',
            'password' => Hash::make('password'),
            'role' => 'superadmin',
            'phone' => '081234567890',
            'address' => 'Blok A1 No. 01',
            'rt_rw' => 'RT 01 / RW 05',
            'status_warga' => 'tetap',
            'umur' => 42,
            'status_kk' => 'Kepala Keluarga',
            'jenis_kelamin' => 'Laki-laki',
            'agama' => 'Islam',
            'no_kk' => '3201020304050699',
        ]);

        $bendahara = User::create([
            'name' => 'Hj. Ratna',
            'email' => 'bendahara@kasrt.local',
            'password' => Hash::make('password'),
            'role' => 'bendahara',
            'phone' => '081298765432',
            'address' => 'Blok A2 No. 05',
            'rt_rw' => 'RT 01 / RW 05',
            'status_warga' => 'tetap',
            'umur' => 51,
            'status_kk' => 'Kepala Keluarga',
            'jenis_kelamin' => 'Perempuan',
            'agama' => 'Islam',
            'no_kk' => '3201020304050688',
        ]);

        $rt = User::create([
            'name' => 'H. Bambang Hermawan',
            'email' => 'rt@kasrt.local',
            'password' => Hash::make('password'),
            'role' => 'rt',
            'phone' => '081311223344',
            'address' => 'Blok B1 No. 10',
            'rt_rw' => 'RT 01 / RW 05',
            'status_warga' => 'tetap',
            'umur' => 55,
            'status_kk' => 'Kepala Keluarga',
            'jenis_kelamin' => 'Laki-laki',
            'agama' => 'Islam',
            'no_kk' => '3201020304050677',
        ]);

        $warga1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@kasrt.local',
            'password' => Hash::make('password'),
            'role' => 'warga',
            'phone' => '081555666777',
            'address' => 'Blok C1 No. 12',
            'rt_rw' => 'RT 01 / RW 05',
            'status_warga' => 'tetap',
            'umur' => 38,
            'status_kk' => 'Kepala Keluarga',
            'jenis_kelamin' => 'Laki-laki',
            'agama' => 'Islam',
            'no_kk' => '3201020304050601',
        ]);

        $warga2 = User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@kasrt.local',
            'password' => Hash::make('password'),
            'role' => 'warga',
            'phone' => '081888999000',
            'address' => 'Blok C2 No. 08',
            'rt_rw' => 'RT 01 / RW 05',
            'status_warga' => 'kontrak',
            'umur' => 29,
            'status_kk' => 'Kepala Keluarga',
            'jenis_kelamin' => 'Perempuan',
            'agama' => 'Islam',
            'no_kk' => '3201020304050602',
        ]);

        $warga3 = User::create([
            'name' => 'Joko Widodo',
            'email' => 'joko@kasrt.local',
            'password' => Hash::make('password'),
            'role' => 'warga',
            'phone' => '081777888999',
            'address' => 'Blok D1 No. 03',
            'rt_rw' => 'RT 01 / RW 05',
            'status_warga' => 'tetap',
            'umur' => 45,
            'status_kk' => 'Kepala Keluarga',
            'jenis_kelamin' => 'Laki-laki',
            'agama' => 'Islam',
            'no_kk' => '3201020304050603',
        ]);

        // 2. Pengurus RT Structure
        Pengurus::create(['user_id' => $rt->id, 'jabatan' => 'Ketua RT 01', 'periode_mulai' => '2025-01-01', 'sk_number' => 'SK/RW05/2025/01', 'is_active' => true]);
        Pengurus::create(['user_id' => $bendahara->id, 'jabatan' => 'Bendahara RT', 'periode_mulai' => '2025-01-01', 'sk_number' => 'SK/RW05/2025/02', 'is_active' => true]);

        // Seed Iuran Categories
        $catKebersihan = \App\Models\IuranCategory::create(['name' => 'Kebersihan', 'description' => 'Iuran untuk kebersihan lingkungan dan pembuangan sampah', 'target_warga' => 'semua']);
        $catKeamanan = \App\Models\IuranCategory::create(['name' => 'Keamanan', 'description' => 'Iuran untuk keamanan lingkungan dan petugas ronda', 'target_warga' => 'semua']);
        $catSosial = \App\Models\IuranCategory::create(['name' => 'Sosial', 'description' => 'Iuran untuk dana duka, santunan, dan kegiatan sosial warga', 'target_warga' => 'tetap']);
        $catPembangunan = \App\Models\IuranCategory::create(['name' => 'Pembangunan', 'description' => 'Iuran pembangunan infrastruktur dan fasilitas lingkungan', 'target_warga' => 'tetap']);

        // 3. Master Iuran & Payments
        $iuranWajib = IuranType::create(['name' => 'Iuran Keamanan & Kebersihan', 'amount' => 50000, 'period_type' => 'monthly', 'description' => 'Iuran kebersihan & keamanan pos ronda', 'is_active' => true, 'iuran_category_id' => $catKeamanan->id]);
        $iuranSosial = IuranType::create(['name' => 'Kas Sosial & Dana Duka', 'amount' => 20000, 'period_type' => 'monthly', 'description' => 'Dana bantuan sosial', 'is_active' => true, 'iuran_category_id' => $catSosial->id]);

        $p1 = IuranPayment::create(['user_id' => $warga1->id, 'iuran_type_id' => $iuranWajib->id, 'period_month' => 7, 'period_year' => 2026, 'amount' => 50000, 'payment_method' => 'transfer', 'status' => 'approved', 'verified_by' => $bendahara->id, 'verified_at' => Carbon::now()]);
        $p2 = IuranPayment::create(['user_id' => $warga2->id, 'iuran_type_id' => $iuranWajib->id, 'period_month' => 7, 'period_year' => 2026, 'amount' => 50000, 'payment_method' => 'cash', 'status' => 'approved', 'verified_by' => $bendahara->id, 'verified_at' => Carbon::now()]);

        // 4. Cash Ledger
        CashTransaction::create(['type' => 'pemasukan', 'category' => 'Iuran Warga', 'amount' => 50000, 'transaction_date' => Carbon::now()->toDateString(), 'description' => 'Iuran Kebersihan Budi Santoso', 'iuran_payment_id' => $p1->id, 'created_by' => $bendahara->id]);
        CashTransaction::create(['type' => 'pemasukan', 'category' => 'Iuran Warga', 'amount' => 50000, 'transaction_date' => Carbon::now()->toDateString(), 'description' => 'Iuran Kebersihan Siti Nurhaliza', 'iuran_payment_id' => $p2->id, 'created_by' => $bendahara->id]);
        CashTransaction::create(['type' => 'pengeluaran', 'category' => 'Keamanan', 'amount' => 300000, 'transaction_date' => Carbon::now()->subDays(2)->toDateString(), 'description' => 'Honor Petugas Ronda Pos Security', 'created_by' => $bendahara->id]);

        // 5. Koperasi Warga
        KoperasiSaving::create(['user_id' => $warga1->id, 'type' => 'simpanan_pokok', 'amount' => 100000, 'transaction_date' => '2026-01-10', 'notes' => 'Simpanan awal']);
        KoperasiSaving::create(['user_id' => $warga1->id, 'type' => 'simpanan_wajib', 'amount' => 25000, 'transaction_date' => '2026-07-01', 'notes' => 'Simpanan bulan Juli']);
        KoperasiLoan::create(['user_id' => $warga2->id, 'amount' => 1500000, 'tenor_months' => 6, 'monthly_installment' => 260000, 'reason' => 'Modal usaha katering', 'status' => 'approved', 'approved_by' => $bendahara->id, 'approved_at' => Carbon::now()]);

        // 6. Bank Sampah
        BankSampahEntry::create(['user_id' => $warga1->id, 'waste_type' => 'Plastik & Botol', 'weight_kg' => 4.5, 'price_per_kg' => 3000, 'total_amount' => 13500, 'entry_date' => '2026-07-05', 'recorded_by' => $bendahara->id]);
        BankSampahEntry::create(['user_id' => $warga2->id, 'waste_type' => 'Kardus & Kertas', 'weight_kg' => 10.0, 'price_per_kg' => 2000, 'total_amount' => 20000, 'entry_date' => '2026-07-10', 'recorded_by' => $bendahara->id]);

        // 7. UMKM Warga
        UmkmProduct::create([
            'user_id' => $warga2->id,
            'store_name' => 'Dapur Mbak Siti',
            'product_name' => 'Nasi Uduk & Sambal Teri',
            'category' => 'Kuliner',
            'price' => 12000,
            'description' => 'Nasi uduk khas Betawi yang gurih pulen dengan santan asli, disajikan lengkap dengan sambal teri kacang pedas manis, irisan telur dadar, taburan bawang goreng renyah, dan kerupuk. Menerima pesanan katering sarapan pagi.',
            'whatsapp_number' => '081888999000',
            'image' => 'uploads/umkm/nasi_uduk.png',
            'status' => 'approved'
        ]);

        UmkmProduct::create([
            'user_id' => $warga1->id,
            'store_name' => 'Budi Servis Elektronik',
            'product_name' => 'Jasa Perbaikan AC & Kipas',
            'category' => 'Jasa',
            'price' => 75000,
            'description' => 'Layanan jasa cuci AC berkala, pengisian freon, perbaikan AC bocor atau tidak dingin, serta reparasi kipas angin rumah. Dikerjakan langsung oleh teknisi berpengalaman dengan jaminan garansi servis selama 1 bulan.',
            'whatsapp_number' => '081555666777',
            'image' => 'uploads/umkm/servis_ac.png',
            'status' => 'approved'
        ]);

        UmkmProduct::create([
            'user_id' => $warga3->id,
            'store_name' => 'Toko Kelontong Berkah',
            'product_name' => 'Sembako & Kebutuhan Harian',
            'category' => 'Sembako',
            'price' => 15000,
            'description' => 'Menyediakan beras premium, minyak goreng, gula pasir, telur segar, aneka bumbu dapur, gas LPG 3kg/12kg, air mineral galon Aqua/Vit, sabun, dan kebutuhan rumah tangga harian lainnya. Melayani layanan antar gratis khusus wilayah RT 01.',
            'whatsapp_number' => '081777888999',
            'image' => 'uploads/umkm/toko_kelontong.png',
            'status' => 'approved'
        ]);

        UmkmProduct::create([
            'user_id' => $warga2->id,
            'store_name' => 'Graha Express Laundry',
            'product_name' => 'Jasa Laundry Kiloan & Satuan',
            'category' => 'Jasa',
            'price' => 7000,
            'description' => 'Jasa laundry pakaian kiloan cuci-setrika wangi, cuci bed cover, selimut, boneka, gorden, dan sepatu. Menggunakan deterjen ramah lingkungan dan setrika uap anti kusut. Tersedia opsi antar-jemput pakaian gratis khusus warga RT 01.',
            'whatsapp_number' => '081888999000',
            'image' => 'uploads/umkm/laundry.png',
            'status' => 'approved'
        ]);

        // 8. Surat Menyurat
        SuratRequest::create(['user_id' => $warga1->id, 'letter_type' => 'Surat Pengantar KTP', 'letter_number' => '470/012/RT01/2026', 'purpose' => 'Perpanjangan KTP Elektronik di Kelurahan', 'status' => 'approved', 'approved_by' => $rt->id, 'approved_at' => Carbon::now()]);
        SuratRequest::create(['user_id' => $warga3->id, 'letter_type' => 'Surat Keterangan Domisili', 'purpose' => 'Pendaftaran Sekolah Anak', 'status' => 'pending']);

        // 9. Posyandu
        PosyanduRecord::create(['category' => 'balita', 'patient_name' => 'Arkan Santoso', 'parent_or_family_name' => 'Budi Santoso', 'age_months_or_years' => 18, 'weight_kg' => 11.2, 'height_cm' => 82.5, 'health_notes' => 'Pertumbuhan normal, imunisasi Lengkap', 'checkup_date' => '2026-07-08', 'recorded_by' => $rt->id]);
        PosyanduRecord::create(['category' => 'lansia', 'patient_name' => 'Mbah Marijan', 'parent_or_family_name' => 'Keluarga RT 01', 'age_months_or_years' => 68, 'blood_pressure' => '130/85', 'health_notes' => 'Tensi normal, disarankan kurangi garam', 'checkup_date' => '2026-07-08', 'recorded_by' => $rt->id]);

        // 10. Ronda Schedules
        RondaSchedule::create(['day_name' => 'Senin', 'schedule_date' => '2026-07-20', 'user_id' => $warga1->id, 'shift_group' => 'Regu A', 'attendance_status' => 'scheduled']);
        RondaSchedule::create(['day_name' => 'Senin', 'schedule_date' => '2026-07-20', 'user_id' => $warga3->id, 'shift_group' => 'Regu A', 'attendance_status' => 'scheduled']);

        // 11. Kegiatan Events
        KegiatanEvent::create(['event_name' => 'Kerja Bakti Gotong Royong Kebersihan Selokan', 'category' => 'Kerja Bakti', 'event_datetime' => '2026-07-26 07:00:00', 'location' => 'Sepanjang Jalan Gang 1 & 2', 'budget' => 150000, 'description' => 'Pembersihan saluran air dan pemangkasan dahan pohon menjelang hujan.', 'status' => 'planned', 'created_by' => $rt->id]);

        // 12. Rukem Funds
        RukemFund::create(['type' => 'iuran_duka', 'user_id' => $warga1->id, 'amount' => 20000, 'transaction_date' => '2026-07-01', 'description' => 'Iuran Dana Duka Cita Warga Juli']);
        RukemFund::create(['type' => 'santunan_disalurkan', 'deceased_name' => 'Alm. Pak Sastro (Blok B2)', 'amount' => 1000000, 'transaction_date' => '2026-06-15', 'description' => 'Santunan duka cita kepada ahli waris']);

        // 13. Aspirasi & Complaints
        AspirasiComplaint::create(['user_id' => $warga3->id, 'title' => 'Lampu Jalan di Gang 3 Redup', 'category' => 'Fasilitas', 'content' => 'Mohon bantuan pengurus RT untuk mengganti bohlam lampu jalan gang 3 yang sudah redup demi keamanan malam.', 'status' => 'resolved', 'response_notes' => 'Sudah diganti dengan lampu LED 40W oleh Sie Pembangunan.', 'responded_by' => $rt->id]);

        // 14. Aset Inventories & Loans
        $tenda = AsetInventory::create(['asset_code' => 'AST-001', 'name' => 'Tenda Hajatan (4x6m)', 'category' => 'Tenda & Terpal', 'total_qty' => 3, 'available_qty' => 2, 'condition' => 'Baik']);
        $kursi = AsetInventory::create(['asset_code' => 'AST-002', 'name' => 'Kursi Lipat Futura', 'category' => 'Mebel', 'total_qty' => 100, 'available_qty' => 80, 'condition' => 'Baik']);

        AsetLoan::create(['user_id' => $warga1->id, 'aset_inventory_id' => $tenda->id, 'qty' => 1, 'borrow_date' => '2026-07-25', 'return_date_expected' => '2026-07-27', 'status' => 'borrowed', 'purpose' => 'Acara syukuran khitanan', 'approved_by' => $rt->id]);

        // 15. Settings
        Setting::set('rt_name', 'RT 01 / RW 05');
        Setting::set('housing_name', 'Perumahan Graha Asri');
        Setting::set('cash_bank_account', 'BCA 883019201 a.n Kas RT 01 (Ratna)');
        Setting::set('rt_address', 'Jl. Graha Utama No. 01, Kel. Sukamaju');

        // 16. Seed 100 Warga grouped into families
        $faker = \Faker\Factory::create('id_ID');
        $totalWargaCreated = 0;
        while ($totalWargaCreated < 100) {
            $noKk = '32' . $faker->numerify('##############'); // 16 digit KK
            $address = 'Blok ' . $faker->randomElement(['A', 'B', 'C', 'D', 'E', 'F']) . $faker->numberBetween(1, 15) . ' No. ' . $faker->numberBetween(1, 30);
            $membersCount = $faker->numberBetween(1, 4);
            
            // Adjust if it would exceed 100
            if ($totalWargaCreated + $membersCount > 100) {
                $membersCount = 100 - $totalWargaCreated;
            }
            
            for ($m = 1; $m <= $membersCount; $m++) {
                $emailNum = $totalWargaCreated + 1;
                
                // Establish realistic role, gender, age, status in KK
                if ($m === 1) {
                    $statusKk = 'Kepala Keluarga';
                    $gender = 'Laki-laki';
                    $umur = $faker->numberBetween(35, 65);
                } elseif ($m === 2 && $membersCount > 1) {
                    $statusKk = 'Istri';
                    $gender = 'Perempuan';
                    $umur = $faker->numberBetween(30, 60);
                } else {
                    $statusKk = 'Anak';
                    $gender = $faker->randomElement(['Laki-laki', 'Perempuan']);
                    $umur = $faker->numberBetween(1, 25);
                }

                $religions = ['Islam', 'Protestan', 'Katolik', 'Hindu', 'Buddha', 'Khonghucu'];
                $agama = $faker->randomElement(['Islam', 'Islam', 'Islam', 'Islam', 'Protestan', 'Katolik', 'Hindu', 'Buddha']);

                User::create([
                    'name' => $faker->name($gender === 'Laki-laki' ? 'male' : 'female'),
                    'email' => "warga{$emailNum}@kasrt.local",
                    'password' => Hash::make('password'),
                    'role' => 'warga',
                    'phone' => '08' . $faker->numerify('##########'),
                    'address' => $address,
                    'rt_rw' => 'RT 01 / RW 05',
                    'status_warga' => $faker->randomElement(['tetap', 'kontrak']),
                    'umur' => $umur,
                    'status_kk' => $statusKk,
                    'jenis_kelamin' => $gender,
                    'agama' => $agama,
                    'no_kk' => $noKk,
                ]);
                $totalWargaCreated++;
            }
        }

        // 17. Seed Simulated Activity Logs
        $budi = User::where('email', 'budi@kasrt.local')->first();
        $siti = User::where('email', 'siti@kasrt.local')->first();
        $joko = User::where('email', 'joko@kasrt.local')->first();
        $rtUser = User::where('email', 'rt@kasrt.local')->first();

        if ($budi && $siti && $joko && $rtUser) {
            \App\Models\ActivityLog::create([
                'user_id' => $budi->id,
                'activity' => 'login',
                'description' => 'Melakukan login ke portal',
                'ip_address' => '192.168.1.15',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120.0.0.0',
                'created_at' => now()->subDays(2),
            ]);

            \App\Models\ActivityLog::create([
                'user_id' => $budi->id,
                'activity' => 'pay_iuran',
                'description' => 'Mengirim bukti pembayaran iuran nominal Rp 150.000',
                'ip_address' => '192.168.1.15',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120.0.0.0',
                'created_at' => now()->subDays(2)->addHours(1),
            ]);

            \App\Models\ActivityLog::create([
                'user_id' => $rtUser->id,
                'activity' => 'verify_iuran',
                'description' => 'Memverifikasi pembayaran iuran Budi Santoso',
                'ip_address' => '192.168.1.20',
                'user_agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7)',
                'created_at' => now()->subDays(2)->addHours(2),
            ]);

            \App\Models\ActivityLog::create([
                'user_id' => $siti->id,
                'activity' => 'request_surat',
                'description' => 'Mengajukan surat pengantar: Domisili',
                'ip_address' => '192.168.1.42',
                'user_agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_2 like Mac OS X)',
                'created_at' => now()->subDays(1),
            ]);

            \App\Models\ActivityLog::create([
                'user_id' => $joko->id,
                'activity' => 'submit_aspirasi',
                'description' => 'Mengirim aduan/aspirasi: Lampu Jalan di Gang 3 Redup',
                'ip_address' => '192.168.1.88',
                'user_agent' => 'Mozilla/5.0 (Linux; Android 14) Chrome/120.0.0.0',
                'created_at' => now()->subHours(5),
            ]);

            \App\Models\ActivityLog::create([
                'user_id' => $rtUser->id,
                'activity' => 'respond_aspirasi',
                'description' => 'Memberikan tanggapan untuk aduan Joko Widodo',
                'ip_address' => '192.168.1.20',
                'user_agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7)',
                'created_at' => now()->subHours(4),
            ]);
        }

        // 18. Seed Tagihan for June and July 2026
        $iuranWajib = \App\Models\IuranType::where('name', 'Iuran Keamanan & Kebersihan')->first();
        $iuranSosial = \App\Models\IuranType::where('name', 'Kas Sosial & Dana Duka')->first();
        $allWarga = User::where('role', 'warga')->get();

        if ($iuranWajib && $iuranSosial) {
            foreach ($allWarga as $w) {
                // July 2026 iuran wajib bill
                $t1 = \App\Models\Tagihan::create([
                    'user_id' => $w->id,
                    'iuran_type_id' => $iuranWajib->id,
                    'period_month' => 7,
                    'period_year' => 2026,
                    'amount' => $iuranWajib->amount,
                    'status' => 'unpaid',
                ]);

                // Check if this resident already paid July iuran wajib in seeder
                $paymentWajib = \App\Models\IuranPayment::where('user_id', $w->id)
                    ->where('iuran_type_id', $iuranWajib->id)
                    ->where('period_month', 7)
                    ->where('period_year', 2026)
                    ->first();
                if ($paymentWajib) {
                    $t1->update([
                        'status' => $paymentWajib->status === 'approved' ? 'paid' : ($paymentWajib->status === 'pending' ? 'pending' : 'unpaid'),
                        'iuran_payment_id' => $paymentWajib->id,
                    ]);
                }

                // June 2026 iuran wajib bill (unpaid for most)
                \App\Models\Tagihan::create([
                    'user_id' => $w->id,
                    'iuran_type_id' => $iuranWajib->id,
                    'period_month' => 6,
                    'period_year' => 2026,
                    'amount' => $iuranWajib->amount,
                    'status' => 'unpaid',
                ]);

                // July 2026 kas sosial bill
                \App\Models\Tagihan::create([
                    'user_id' => $w->id,
                    'iuran_type_id' => $iuranSosial->id,
                    'period_month' => 7,
                    'period_year' => 2026,
                    'amount' => $iuranSosial->amount,
                    'status' => 'unpaid',
                ]);
            }
        }
    }
}

