<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Tagihan;
use App\Models\User;
use App\Models\IuranType;
use App\Models\IuranPayment;
use App\Models\IuranCategory;
use App\Models\CashTransaction;
use App\Models\ActivityLog;
use Carbon\Carbon;

class TagihanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $status = $request->status;

        $query = Tagihan::with('user', 'iuranType.category', 'iuranPayment');

        if (!empty($status)) {
            $query->where('status', $status);
        }

        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($qUser) use ($search) {
                    $qUser->where('name', 'like', "%{$search}%")
                          ->orWhere('address', 'like', "%{$search}%");
                })->orWhereHas('iuranType', function($qType) use ($search) {
                    $qType->where('name', 'like', "%{$search}%");
                });
            });
        }

        $tagihans = $query->orderBy('period_year', 'desc')
            ->orderBy('period_month', 'desc')
            ->paginate(15);

        // Stats
        $unpaidSum = Tagihan::where('status', 'unpaid')->sum('amount');
        $pendingSum = Tagihan::where('status', 'pending')->sum('amount');
        $paidSum = Tagihan::where('status', 'paid')->sum('amount');

        $iuranTypes = IuranType::with('category')->where('is_active', true)->get();
        $categories = IuranCategory::all();

        return view('tagihan.index', compact('tagihans', 'unpaidSum', 'pendingSum', 'paidSum', 'iuranTypes', 'categories'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'iuran_type_id' => 'required|string',
            'period_month' => 'required|integer|between:1,12',
            'period_year' => 'required|integer|min:2020',
        ]);

        $iuranTypeIdInput = $request->iuran_type_id;
        $iuranTypesToGenerate = [];

        if (str_starts_with($iuranTypeIdInput, 'cat_')) {
            $categoryId = (int) substr($iuranTypeIdInput, 4);
            $iuranTypesToGenerate = IuranType::with('category')
                ->where('iuran_category_id', $categoryId)
                ->where('is_active', true)
                ->get();

            if ($iuranTypesToGenerate->isEmpty()) {
                return redirect()->back()->with('error', 'Tidak ada jenis iuran aktif di bawah kategori tersebut.');
            }
        } else {
            $iuranType = IuranType::with('category')->findOrFail((int) $iuranTypeIdInput);
            $iuranTypesToGenerate = collect([$iuranType]);
        }

        $generatedCount = 0;

        foreach ($iuranTypesToGenerate as $iuranType) {
            $query = User::where('role', 'warga');
            if ($iuranType->category) {
                if ($iuranType->category->target_warga === 'tetap') {
                    $query->where('status_warga', 'tetap');
                } elseif ($iuranType->category->target_warga === 'kontrak') {
                    $query->where('status_warga', 'kontrak');
                }
            }
            
            $wargaList = $query->get();

            foreach ($wargaList as $w) {
                $exists = Tagihan::where('user_id', $w->id)
                    ->where('iuran_type_id', $iuranType->id)
                    ->where('period_month', $request->period_month)
                    ->where('period_year', $request->period_year)
                    ->exists();

                if (!$exists) {
                    Tagihan::create([
                        'user_id' => $w->id,
                        'iuran_type_id' => $iuranType->id,
                        'period_month' => $request->period_month,
                        'period_year' => $request->period_year,
                        'amount' => $iuranType->amount,
                        'status' => 'unpaid',
                    ]);
                    $generatedCount++;
                }
            }
        }

        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $monthName = $months[$request->period_month] ?? '';

        ActivityLog::log('generate_tagihan', "Men-generate {$generatedCount} tagihan iuran {$iuranType->name} periode {$monthName} {$request->period_year}");

        return redirect()->back()->with('success', "Berhasil men-generate {$generatedCount} data tagihan baru.");
    }

    public function payCash(Request $request, $id)
    {
        $tagihan = Tagihan::findOrFail($id);

        if ($tagihan->status === 'paid') {
            return redirect()->back()->with('error', 'Tagihan sudah lunas.');
        }

        // 1. Create a dummy IuranPayment approved instantly
        $payment = IuranPayment::create([
            'user_id' => $tagihan->user_id,
            'iuran_type_id' => $tagihan->iuran_type_id,
            'period_month' => $tagihan->period_month,
            'period_year' => $tagihan->period_year,
            'amount' => $tagihan->amount,
            'payment_method' => 'cash',
            'status' => 'approved',
            'verified_by' => Auth::id(),
            'verified_at' => Carbon::now(),
            'notes' => 'Pembayaran tunai langsung ke Bendahara/RT.',
        ]);

        // 2. Update Tagihan Status
        $tagihan->update([
            'status' => 'paid',
            'iuran_payment_id' => $payment->id,
        ]);

        // 3. Automatically record in Cash Ledger (Pemasukan)
        CashTransaction::create([
            'type' => 'pemasukan',
            'category' => 'Iuran Warga',
            'amount' => $tagihan->amount,
            'transaction_date' => Carbon::now()->toDateString(),
            'description' => 'Iuran ' . $tagihan->iuranType->name . ' - ' . $tagihan->user->name . ' (' . $tagihan->month_name . ' ' . $tagihan->period_year . ') [TUNAI]',
            'iuran_payment_id' => $payment->id,
            'created_by' => Auth::id(),
        ]);

        ActivityLog::log('pay_cash_tagihan', "Mencatat pelunasan tunai tagihan ID: {$id} untuk " . $tagihan->user->name);

        return redirect()->back()->with('success', 'Pembayaran tunai berhasil dicatat. Tagihan kini berstatus lunas.');
    }

    public function wargaIndex()
    {
        $user = Auth::user();
        $tagihans = Tagihan::with('iuranType.category', 'iuranPayment')
            ->where('user_id', $user->id)
            ->orderBy('period_year', 'desc')
            ->orderBy('period_month', 'desc')
            ->paginate(10);

        // Stats
        $unpaidSum = Tagihan::where('user_id', $user->id)->where('status', 'unpaid')->sum('amount');
        $pendingSum = Tagihan::where('user_id', $user->id)->where('status', 'pending')->sum('amount');
        $paidSum = Tagihan::where('user_id', $user->id)->where('status', 'paid')->sum('amount');

        return view('tagihan.warga', compact('tagihans', 'unpaidSum', 'pendingSum', 'paidSum'));
    }

    public function payQris(Request $request, $id)
    {
        $tagihan = Tagihan::findOrFail($id);

        if ($tagihan->status !== 'unpaid') {
            return redirect()->back()->with('error', 'Tagihan ini tidak dapat dibayar karena sedang pending atau sudah lunas.');
        }

        $request->validate([
            'proof_image' => 'required|image|max:2048',
            'notes' => 'nullable|string|max:255',
        ]);

        // Upload proof image
        $proofPath = null;
        if ($request->hasFile('proof_image')) {
            $file = $request->file('proof_image');
            $filename = 'proof_qris_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            // Ensure directory exists
            if (!file_exists(public_path('uploads/bukti_iuran'))) {
                mkdir(public_path('uploads/bukti_iuran'), 0777, true);
            }
            $file->move(public_path('uploads/bukti_iuran'), $filename);
            $proofPath = 'uploads/bukti_iuran/' . $filename;
        }

        // Create IuranPayment
        $payment = IuranPayment::create([
            'user_id' => Auth::id(),
            'iuran_type_id' => $tagihan->iuran_type_id,
            'period_month' => $tagihan->period_month,
            'period_year' => $tagihan->period_year,
            'amount' => $tagihan->amount,
            'payment_method' => 'qris',
            'proof_image' => $proofPath,
            'status' => 'pending',
            'notes' => $request->notes ?? 'Pembayaran QRIS melalui portal warga.',
        ]);

        // Update Tagihan
        $tagihan->update([
            'status' => 'pending',
            'iuran_payment_id' => $payment->id,
        ]);

        ActivityLog::log('pay_qris_tagihan', "Mengirim bukti pembayaran QRIS untuk tagihan " . $tagihan->iuranType->name . " (" . $tagihan->month_name . " " . $tagihan->period_year . ")");

        return redirect()->back()->with('success', 'Bukti pembayaran QRIS berhasil dikirim! Menunggu verifikasi dari Bendahara.');
    }
}
