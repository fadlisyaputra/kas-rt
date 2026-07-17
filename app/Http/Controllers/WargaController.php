<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class WargaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $role = $request->role;

        // Base query for filtering
        $query = User::query()->where('is_approved', true);

        if (!empty($role)) {
            $query->where('role', $role);
        }

        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('no_kk', 'like', "%{$search}%");
            });
        }

        // Get unique KK numbers with their addresses, paginated by family unit
        $paginatedKk = User::select('no_kk', 'address')
            ->where('is_approved', true)
            ->whereNotNull('no_kk')
            ->when(!empty($search) || !empty($role), function ($q) use ($search, $role) {
                $filteredUserIds = User::query()
                    ->where('is_approved', true)
                    ->when(!empty($role), fn($inner) => $inner->where('role', $role))
                    ->when(!empty($search), fn($inner) => $inner->where(function($inner2) use ($search) {
                        $inner2->where('name', 'like', "%{$search}%")
                               ->orWhere('email', 'like', "%{$search}%")
                               ->orWhere('address', 'like', "%{$search}%")
                               ->orWhere('phone', 'like', "%{$search}%")
                               ->orWhere('no_kk', 'like', "%{$search}%");
                    }))
                    ->pluck('no_kk')
                    ->unique();
                $q->whereIn('no_kk', $filteredUserIds);
            })
            ->groupBy('no_kk', 'address')
            ->orderBy('address', 'asc')
            ->paginate(6); // 6 family cards per page

        // For the paginated KK numbers, fetch all family members
        $kkList = $paginatedKk->pluck('no_kk');
        $allMembers = User::whereIn('no_kk', $kkList)
            ->where('is_approved', true)
            ->orderBy('role', 'asc') // This places admin/rt/bendahara/warga in a helpful sorting
            ->get()
            ->groupBy('no_kk');

        // Statistics (Only for approved users)
        $totalWarga = User::where('role', 'warga')->where('is_approved', true)->count();
        $totalKk = User::where('is_approved', true)->whereNotNull('no_kk')->distinct('no_kk')->count('no_kk');
        $wargaTetap = User::where('status_warga', 'tetap')->where('role', 'warga')->where('is_approved', true)->count();
        $wargaKontrak = User::where('status_warga', 'kontrak')->where('role', 'warga')->where('is_approved', true)->count();

        // Pending user registrations
        $pendingUsers = User::where('is_approved', false)->latest()->get();

        return view('warga.index', compact('paginatedKk', 'allMembers', 'totalWarga', 'totalKk', 'wargaTetap', 'wargaKontrak', 'pendingUsers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:superadmin,bendahara,rt,sekretaris,warga',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'rt_rw' => 'required|string|max:50',
            'status_warga' => 'required|in:tetap,kontrak',
            'no_kk' => 'required|string|max:20',
            'umur' => 'required|integer|min:0|max:150',
            'status_kk' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'agama' => 'required|string|max:100',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone' => $request->phone,
            'address' => $request->address,
            'rt_rw' => $request->rt_rw,
            'status_warga' => $request->status_warga,
            'no_kk' => $request->no_kk,
            'umur' => $request->umur,
            'status_kk' => $request->status_kk,
            'jenis_kelamin' => $request->jenis_kelamin,
            'agama' => $request->agama,
            'is_approved' => true,
        ]);

        \App\Models\ActivityLog::log('add_warga', "Menambahkan warga/user baru: {$request->name} ({$request->email})");

        return redirect()->back()->with('success', 'Data warga/pengguna berhasil ditambahkan dan disetujui.');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:superadmin,bendahara,rt,warga',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'rt_rw' => 'required|string|max:50',
            'status_warga' => 'required|in:tetap,kontrak',
            'no_kk' => 'required|string|max:20',
            'umur' => 'required|integer|min:0|max:150',
            'status_kk' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'agama' => 'required|string|max:100',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'phone' => $request->phone,
            'address' => $request->address,
            'rt_rw' => $request->rt_rw,
            'status_warga' => $request->status_warga,
            'no_kk' => $request->no_kk,
            'umur' => $request->umur,
            'status_kk' => $request->status_kk,
            'jenis_kelamin' => $request->jenis_kelamin,
            'agama' => $request->agama,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        \App\Models\ActivityLog::log('update_warga', "Memperbarui data warga/user: {$user->name} (ID: {$id})");

        return redirect()->back()->with('success', 'Data warga/pengguna berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $userName = $user->name;
        
        // Delete uploaded KTP photo if exists
        if ($user->foto_ktp && file_exists(public_path($user->foto_ktp))) {
            unlink(public_path($user->foto_ktp));
        }

        $user->delete();

        \App\Models\ActivityLog::log('delete_warga', "Menghapus warga/user: {$userName} (ID: {$id})");

        return redirect()->back()->with('success', 'Pengguna berhasil dihapus.');
    }

    public function approve($id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_approved' => true]);

        \App\Models\ActivityLog::log('approve_warga', "Menyetujui pendaftaran warga baru: {$user->name} (ID: {$id})");

        return redirect()->back()->with('success', "Pendaftaran warga {$user->name} berhasil disetujui!");
    }

    public function reject($id)
    {
        $user = User::findOrFail($id);
        $userName = $user->name;
        
        // Delete uploaded KTP photo if exists
        if ($user->foto_ktp && file_exists(public_path($user->foto_ktp))) {
            unlink(public_path($user->foto_ktp));
        }

        $user->delete();

        \App\Models\ActivityLog::log('reject_warga', "Menolak pendaftaran warga baru: {$userName} (ID: {$id})");

        return redirect()->back()->with('success', "Pendaftaran warga {$userName} berhasil ditolak.");
    }
}
