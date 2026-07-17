<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengurus;
use App\Models\User;

class PengurusController extends Controller
{
    public function index()
    {
        $pengurusList = Pengurus::with('user')->latest()->get();
        $users = User::all();
        return view('pengurus.index', compact('pengurusList', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'jabatan' => 'required|string|max:100',
            'periode_mulai' => 'required|date',
            'periode_selesai' => 'nullable|date',
            'sk_number' => 'nullable|string|max:100',
        ]);

        Pengurus::create([
            'user_id' => $request->user_id,
            'jabatan' => $request->jabatan,
            'periode_mulai' => $request->periode_mulai,
            'periode_selesai' => $request->periode_selesai,
            'sk_number' => $request->sk_number,
            'is_active' => true,
        ]);

        return redirect()->back()->with('success', 'Data pengurus RT berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        Pengurus::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Pengurus berhasil dihapus.');
    }
}
