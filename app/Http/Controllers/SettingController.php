<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class SettingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('settings.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:6|confirmed',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'avatar.max' => 'Ukuran foto akun maksimal 2MB.',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->avatar && file_exists(public_path($user->avatar))) {
                @unlink(public_path($user->avatar));
            }

            $file = $request->file('avatar');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/avatars'), $fileName);
            $data['avatar'] = 'uploads/avatars/' . $fileName;
        }

        $user->update($data);

        \App\Models\ActivityLog::log('update_profile', 'Memperbarui informasi profil' . ($request->hasFile('avatar') ? ' dan foto akun' : ''));

        return redirect()->back()->with('success', 'Profil dan foto akun Anda berhasil diperbarui.');
    }

    public function backup()
    {
        // Double check roles
        if (!in_array(Auth::user()->role, ['superadmin', 'rt'])) {
            abort(403, 'Tindakan tidak diizinkan.');
        }

        try {
            $connection = config('database.default');

            if ($connection === 'sqlite') {
                $dbPath = config('database.connections.sqlite.database');
                if ($dbPath === ':memory:') {
                    throw new \Exception('Tidak dapat mem-backup database in-memory.');
                }
                if (!file_exists($dbPath)) {
                    throw new \Exception('Berkas database tidak ditemukan.');
                }
                $fileName = 'backup_' . basename($dbPath) . '_' . date('Y-m-d_H-i-s') . '.sqlite';
                
                \App\Models\ActivityLog::log('backup_db', 'Melakukan backup database SQLite ke file ' . $fileName);

                return response()->download($dbPath, $fileName);
            }

            if ($connection === 'mysql') {
                $tables = [];
                $result = DB::select('SHOW TABLES');
                $dbName = config('database.connections.mysql.database');
                $keyName = 'Tables_in_' . $dbName;
                
                foreach ($result as $row) {
                    $tables[] = $row->$keyName;
                }

                $sql = "-- Database Backup for " . config('app.name') . "\n";
                $sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
                $sql .= "-- MySQL Dump / PHP Backup\n\n";
                $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

                foreach ($tables as $table) {
                    // Dapatkan statemen create table
                    $createTableResult = DB::select("SHOW CREATE TABLE `{$table}`");
                    $createTableSql = $createTableResult[0]->{'Create Table'};
                    $sql .= "DROP TABLE IF EXISTS `{$table}`;\n";
                    $sql .= $createTableSql . ";\n\n";

                    // Dapatkan data tabel
                    $rows = DB::table($table)->get();
                    if ($rows->count() > 0) {
                        $sql .= "INSERT INTO `{$table}` VALUES \n";
                        $insertRows = [];
                        foreach ($rows as $row) {
                            $values = [];
                            foreach ((array)$row as $column => $value) {
                                if (is_null($value)) {
                                    $values[] = "NULL";
                                } else {
                                    $values[] = DB::getPdo()->quote($value);
                                }
                            }
                            $insertRows[] = "(" . implode(', ', $values) . ")";
                        }
                        $sql .= implode(",\n", $insertRows) . ";\n\n";
                    }
                }

                $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

                $fileName = 'backup_' . $dbName . '_' . date('Y-m-d_H-i-s') . '.sql';
                
                \App\Models\ActivityLog::log('backup_db', 'Melakukan backup database MySQL ke file ' . $fileName);

                return response($sql)
                    ->header('Content-Type', 'application/sql')
                    ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"');
            }

            throw new \Exception('Koneksi database "' . $connection . '" tidak didukung untuk backup.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mem-backup database: ' . $e->getMessage());
        }
    }
}

