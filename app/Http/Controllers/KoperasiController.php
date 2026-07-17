<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\KoperasiSaving;
use App\Models\KoperasiLoan;
use App\Models\User;
use Carbon\Carbon;

class KoperasiController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->isWarga()) {
            $savings = KoperasiSaving::where('user_id', $user->id)->latest()->get();
            $loans = KoperasiLoan::where('user_id', $user->id)->latest()->get();
        } else {
            $savings = KoperasiSaving::with('user')->latest()->get();
            $loans = KoperasiLoan::with('user', 'approver')->latest()->get();
        }

        $totalSimpanan = KoperasiSaving::sum('amount');
        $totalPinjamanActive = KoperasiLoan::where('status', 'approved')->sum('amount');
        $users = User::all();

        return view('koperasi.index', compact('savings', 'loans', 'totalSimpanan', 'totalPinjamanActive', 'users'));
    }

    public function storeSaving(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'type' => 'required|in:simpanan_pokok,simpanan_wajib,simpanan_sukarela',
            'amount' => 'required|numeric|min:1000',
            'transaction_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        KoperasiSaving::create([
            'user_id' => $request->user_id,
            'type' => $request->type,
            'amount' => $request->amount,
            'transaction_date' => $request->transaction_date,
            'notes' => $request->notes,
        ]);

        return redirect()->back()->with('success', 'Transaksi simpanan koperasi tercatat.');
    }

    public function storeLoan(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:50000',
            'tenor_months' => 'required|integer|between:1,24',
            'reason' => 'required|string',
        ]);

        $monthlyInstallment = ($request->amount / $request->tenor_months) * 1.02; // 2% bunga ringan koperasi

        KoperasiLoan::create([
            'user_id' => Auth::id(),
            'amount' => $request->amount,
            'tenor_months' => $request->tenor_months,
            'monthly_installment' => $monthlyInstallment,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Pengajuan pinjaman koperasi terkirim.');
    }

    public function verifyLoan(Request $request, $id)
    {
        $loan = KoperasiLoan::findOrFail($id);
        $status = $request->action === 'approve' ? 'approved' : 'rejected';

        $loan->update([
            'status' => $status,
            'approved_by' => Auth::id(),
            'approved_at' => Carbon::now(),
        ]);

        return redirect()->back()->with('success', 'Status pengajuan pinjaman berhasil diperbarui.');
    }
}
