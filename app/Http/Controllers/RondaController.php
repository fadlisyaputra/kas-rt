<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RondaSchedule;
use App\Models\RondaAttendance;
use App\Models\RondaReport;
use App\Models\User;

class RondaController extends Controller
{
    // =====================================================================
    // INDEX — Main page with all data for the view
    // =====================================================================
    public function index(Request $request)
    {
        $user = Auth::user();
        $isAdmin = in_array($user->role, ['superadmin', 'rt']);

        // --- Jadwal Ronda ---
        $scheduleQuery = RondaSchedule::with(['members', 'attendances', 'reports'])
            ->orderBy('schedule_date', 'asc');

        // Filter by month/year if provided
        if ($request->filled('bulan')) {
            $scheduleQuery->whereMonth('schedule_date', $request->bulan);
        }
        if ($request->filled('tahun')) {
            $scheduleQuery->whereYear('schedule_date', $request->tahun);
        } else {
            // Default: tampilkan bulan ini dan mendatang untuk admin, atau jadwal milik warga
            if (!$isAdmin) {
                $scheduleQuery->whereHas('members', fn($q) => $q->where('user_id', $user->id));
            } else {
                $scheduleQuery->whereMonth('schedule_date', now()->month)
                              ->whereYear('schedule_date', now()->year);
            }
        }

        $schedules = $scheduleQuery->get();

        // --- Semua warga untuk select dropdown ---
        $wargaList = User::where('is_approved', true)
            ->whereIn('role', ['warga', 'rt', 'sekretaris', 'bendahara'])
            ->orderBy('name')
            ->get();

        // --- Rekap kehadiran ---
        $rekapQuery = RondaAttendance::query();
        if ($request->filled('rekap_bulan')) {
            $rekapQuery->whereHas('schedule', fn($q) =>
                $q->whereMonth('schedule_date', $request->rekap_bulan)
                  ->whereYear('schedule_date', $request->rekap_tahun ?? now()->year)
            );
        } else {
            $rekapQuery->whereHas('schedule', fn($q) =>
                $q->whereMonth('schedule_date', now()->month)
                  ->whereYear('schedule_date', now()->year)
            );
        }

        $rekap = [
            'hadir'       => (clone $rekapQuery)->where('status', 'hadir')->count(),
            'izin'        => (clone $rekapQuery)->where('status', 'izin')->count(),
            'sakit'       => (clone $rekapQuery)->where('status', 'sakit')->count(),
            'tidak_hadir' => (clone $rekapQuery)->where('status', 'tidak_hadir')->count(),
        ];
        $rekap['total'] = array_sum($rekap);

        // Per-warga rekap
        $rekapPerWarga = RondaAttendance::with('user')
            ->selectRaw('user_id,
                COUNT(CASE WHEN status = "hadir" THEN 1 END) as hadir_count,
                COUNT(CASE WHEN status = "izin" THEN 1 END) as izin_count,
                COUNT(CASE WHEN status = "sakit" THEN 1 END) as sakit_count,
                COUNT(CASE WHEN status = "tidak_hadir" THEN 1 END) as tidak_hadir_count,
                COUNT(*) as total')
            ->whereHas('schedule', fn($q) =>
                $q->whereMonth('schedule_date', $request->rekap_bulan ?? now()->month)
                  ->whereYear('schedule_date', $request->rekap_tahun ?? now()->year)
            )
            ->groupBy('user_id')
            ->get();

        // --- Semua laporan (admin) atau laporan jadwal milik warga ---
        $reportsQuery = RondaReport::with(['schedule', 'user'])->latest();
        if (!$isAdmin) {
            $reportsQuery->where('user_id', $user->id);
        }
        $reports = $reportsQuery->take(20)->get();

        // --- Daftar semua petugas (dari ronda_members) ---
        $petugasData = [];
        if ($isAdmin) {
            $allSchedules = RondaSchedule::with(['members', 'attendances'])
                ->whereMonth('schedule_date', now()->month)
                ->whereYear('schedule_date', now()->year)
                ->get();
            foreach ($allSchedules as $s) {
                foreach ($s->members as $m) {
                    $attendance = $s->attendanceFor($m->id);
                    $petugasData[] = [
                        'schedule'   => $s,
                        'user'       => $m,
                        'attendance' => $attendance,
                    ];
                }
            }
        }

        return view('ronda.index', compact(
            'schedules', 'wargaList', 'rekap', 'rekapPerWarga',
            'reports', 'petugasData', 'isAdmin', 'user'
        ));
    }

    // =====================================================================
    // STORE — Tambah jadwal baru + assign petugas
    // =====================================================================
    public function store(Request $request)
    {
        $request->validate([
            'schedule_date' => 'required|date',
            'day_name'      => 'required|string',
            'start_time'    => 'required',
            'end_time'      => 'required',
            'shift_group'   => 'required|string|max:100',
            'members'       => 'required|array|min:1',
            'members.*'     => 'exists:users,id',
            'notes'         => 'nullable|string|max:500',
        ]);

        $schedule = RondaSchedule::create([
            'schedule_date' => $request->schedule_date,
            'day_name'      => $request->day_name,
            'start_time'    => $request->start_time,
            'end_time'      => $request->end_time,
            'shift_group'   => $request->shift_group,
            'notes'         => $request->notes,
        ]);

        // Attach anggota ronda
        $schedule->members()->sync($request->members);

        \App\Models\ActivityLog::log('ronda_jadwal', "Menambahkan jadwal ronda {$request->day_name} {$request->schedule_date} ({$request->shift_group})");

        return redirect()->back()->with('success', 'Jadwal ronda berhasil ditambahkan dengan ' . count($request->members) . ' petugas.');
    }

    // =====================================================================
    // DESTROY — Hapus jadwal (admin only)
    // =====================================================================
    public function destroy($id)
    {
        $schedule = RondaSchedule::findOrFail($id);
        $info = "{$schedule->day_name} {$schedule->schedule_date}";
        $schedule->delete(); // cascade: members, attendances, reports terhapus

        \App\Models\ActivityLog::log('ronda_hapus', "Menghapus jadwal ronda: {$info}");
        return redirect()->back()->with('success', 'Jadwal ronda berhasil dihapus.');
    }

    // =====================================================================
    // ABSENSI — Petugas absensi diri sendiri atau admin ubah status
    // =====================================================================
    public function storeAttendance(Request $request)
    {
        $request->validate([
            'ronda_schedule_id'  => 'required|exists:ronda_schedules,id',
            'user_id'            => 'required|exists:users,id',
            'status'             => 'required|in:hadir,izin,sakit,tidak_hadir',
            'notes'              => 'nullable|string|max:500',
            'substitute_user_id' => 'nullable|exists:users,id',
            'substitute_reason'  => 'nullable|string|max:500',
        ]);

        $authUser = Auth::user();

        // Warga hanya boleh absensi diri sendiri
        if ($authUser->role === 'warga' && $request->user_id != $authUser->id) {
            return redirect()->back()->with('error', 'Anda hanya dapat mengisi absensi diri sendiri.');
        }

        $attendanceData = [
            'status'             => $request->status,
            'notes'              => $request->notes,
            'substitute_user_id' => ($request->status !== 'hadir') ? $request->substitute_user_id : null,
            'substitute_reason'  => ($request->status !== 'hadir') ? $request->substitute_reason : null,
        ];

        if ($request->status === 'hadir') {
            $attendanceData['attendance_time'] = now();
        }

        RondaAttendance::updateOrCreate(
            [
                'ronda_schedule_id' => $request->ronda_schedule_id,
                'user_id'           => $request->user_id,
            ],
            $attendanceData
        );

        \App\Models\ActivityLog::log('ronda_absensi', "Absensi ronda jadwal ID:{$request->ronda_schedule_id} - Status: {$request->status}");

        return redirect()->back()->with('success', 'Absensi ronda berhasil disimpan.');
    }

    // =====================================================================
    // LAPORAN — Simpan laporan kegiatan ronda
    // =====================================================================
    public function storeReport(Request $request)
    {
        $request->validate([
            'ronda_schedule_id'   => 'required|exists:ronda_schedules,id',
            'kondisi'             => 'required|in:aman,waspada,darurat',
            'kondisi_lingkungan'  => 'required|string|max:1000',
            'kejadian'            => 'nullable|string|max:1000',
            'catatan'             => 'nullable|string|max:1000',
        ]);

        RondaReport::create([
            'ronda_schedule_id'  => $request->ronda_schedule_id,
            'user_id'            => Auth::id(),
            'kondisi'            => $request->kondisi,
            'kondisi_lingkungan' => $request->kondisi_lingkungan,
            'kejadian'           => $request->kejadian,
            'catatan'            => $request->catatan,
        ]);

        \App\Models\ActivityLog::log('ronda_laporan', "Menambahkan laporan ronda jadwal ID:{$request->ronda_schedule_id} - Kondisi: {$request->kondisi}");

        return redirect()->back()->with('success', 'Laporan kegiatan ronda berhasil disimpan.');
    }

    // =====================================================================
    // ADD MEMBER — Tambah petugas ke jadwal yang sudah ada
    // =====================================================================
    public function addMember(Request $request)
    {
        $request->validate([
            'ronda_schedule_id' => 'required|exists:ronda_schedules,id',
            'user_ids'          => 'required|array|min:1',
            'user_ids.*'        => 'exists:users,id',
        ]);

        $schedule = RondaSchedule::findOrFail($request->ronda_schedule_id);
        $schedule->members()->syncWithoutDetaching($request->user_ids);

        \App\Models\ActivityLog::log('ronda_petugas', "Menambahkan petugas ke jadwal ronda ID:{$request->ronda_schedule_id}");

        return redirect()->back()->with('success', 'Petugas berhasil ditambahkan ke jadwal ronda.');
    }
}
