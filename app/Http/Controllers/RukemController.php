<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RukemFund;
use App\Models\User;

class RukemController extends Controller
{
    public function index()
    {
        $iuranDuka = RukemFund::with('user')->where('type', 'iuran_duka')->latest()->get();
        $santunan = RukemFund::where('type', 'santunan_disalurkan')->latest()->get();
        $totalDanaRukem = RukemFund::where('type', 'iuran_duka')->sum('amount') - RukemFund::where('type', 'santunan_disalurkan')->sum('amount');
        $users = User::where('is_approved', true)->get();

        return view('rukem.index', compact('iuranDuka', 'santunan', 'totalDanaRukem', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:iuran_duka,santunan_disalurkan',
            'amount' => 'required|numeric|min:1000',
            'transaction_date' => 'required|date',
            'description' => 'required|string',
        ]);

        RukemFund::create([
            'type' => $request->type,
            'user_id' => $request->user_id,
            'deceased_name' => $request->deceased_name,
            'amount' => $request->amount,
            'transaction_date' => $request->transaction_date,
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Catatan Dana Rukem berhasil disimpan.');
    }
}
