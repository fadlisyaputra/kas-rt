<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\BankSampahEntry;
use App\Models\User;

class BankSampahController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->isWarga()) {
            $entries = BankSampahEntry::where('user_id', $user->id)->latest()->get();
            $myBalance = BankSampahEntry::where('user_id', $user->id)->sum('total_amount');
            $myWeight = BankSampahEntry::where('user_id', $user->id)->sum('weight_kg');
        } else {
            $entries = BankSampahEntry::with('user', 'recorder')->latest()->get();
            $myBalance = BankSampahEntry::sum('total_amount');
            $myWeight = BankSampahEntry::sum('weight_kg');
        }

        $users = User::all();

        return view('bank_sampah.index', compact('entries', 'myBalance', 'myWeight', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'waste_type' => 'required|string',
            'weight_kg' => 'required|numeric|min:0.1',
            'price_per_kg' => 'required|numeric|min:100',
            'entry_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $totalAmount = $request->weight_kg * $request->price_per_kg;

        BankSampahEntry::create([
            'user_id' => $request->user_id,
            'waste_type' => $request->waste_type,
            'weight_kg' => $request->weight_kg,
            'price_per_kg' => $request->price_per_kg,
            'total_amount' => $totalAmount,
            'entry_date' => $request->entry_date,
            'notes' => $request->notes,
            'recorded_by' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Setoran bank sampah berhasil dicatat.');
    }
}
