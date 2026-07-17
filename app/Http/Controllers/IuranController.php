<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\IuranType;
use App\Models\IuranPayment;
use App\Models\CashTransaction;
use App\Models\IuranCategory;
use Carbon\Carbon;

class IuranController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isWarga()) {
            $payments = IuranPayment::with('iuranType.category', 'verifier')
                ->where('user_id', $user->id)
                ->latest()
                ->paginate(15);
        } else {
            $payments = IuranPayment::with('user', 'iuranType.category', 'verifier')
                ->latest()
                ->paginate(20);
        }

        $iuranTypes = IuranType::with('category')->where('is_active', true)->get();
        $categories = IuranCategory::all();

        return view('iuran.index', compact('payments', 'iuranTypes', 'categories'));
    }

    public function storeType(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'period_type' => 'required|in:monthly,incident',
            'description' => 'nullable|string',
            'iuran_category_id' => 'nullable|exists:iuran_categories,id',
        ]);

        IuranType::create([
            'name' => $request->name,
            'amount' => $request->amount,
            'period_type' => $request->period_type,
            'description' => $request->description,
            'is_active' => true,
            'iuran_category_id' => $request->iuran_category_id,
        ]);

        \App\Models\ActivityLog::log('add_iuran_type', "Menambahkan jenis iuran baru: {$request->name}");

        return redirect()->back()->with('success', 'Jenis iuran baru berhasil ditambahkan.');
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'target_warga' => 'required|in:semua,tetap,kontrak',
        ]);

        $category = IuranCategory::create([
            'name' => $request->name,
            'description' => $request->description,
            'target_warga' => $request->target_warga,
        ]);

        \App\Models\ActivityLog::log('add_iuran_category', "Menambahkan kategori iuran baru: {$category->name}");

        return redirect()->back()->with('success', 'Kategori iuran baru berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, $id)
    {
        $category = IuranCategory::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'target_warga' => 'required|in:semua,tetap,kontrak',
        ]);

        $category->update([
            'name' => $request->name,
            'description' => $request->description,
            'target_warga' => $request->target_warga,
        ]);

        \App\Models\ActivityLog::log('update_iuran_category', "Memperbarui kategori iuran: {$category->name}");

        return redirect()->back()->with('success', 'Kategori iuran berhasil diperbarui.');
    }

    public function destroyCategory($id)
    {
        $category = IuranCategory::findOrFail($id);
        $name = $category->name;
        
        $category->delete();

        \App\Models\ActivityLog::log('delete_iuran_category', "Menghapus kategori iuran: {$name}");

        return redirect()->back()->with('success', 'Kategori iuran berhasil dihapus.');
    }

    public function indexCategory()
    {
        $categories = IuranCategory::withCount('iuranTypes')->get();
        return view('iuran.kategori', compact('categories'));
    }

    public function storePayment(Request $request)
    {
        $request->validate([
            'iuran_type_id' => 'required|exists:iuran_types,id',
            'period_month' => 'required|integer|between:1,12',
            'period_year' => 'required|integer|min:2020',
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:transfer,cash',
            'proof_image' => 'nullable|image|max:4096',
            'notes' => 'nullable|string',
        ]);

        $user = Auth::user();
        $proofPath = null;

        if ($request->hasFile('proof_image')) {
            $file = $request->file('proof_image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/proofs'), $fileName);
            $proofPath = 'uploads/proofs/' . $fileName;
        }

        $payment = IuranPayment::create([
            'user_id' => $user->id,
            'iuran_type_id' => $request->iuran_type_id,
            'period_month' => $request->period_month,
            'period_year' => $request->period_year,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'proof_image' => $proofPath,
            'status' => 'pending',
            'notes' => $request->notes,
        ]);

        // Link with outstanding Tagihan if exists, otherwise create on-the-fly
        $tagihan = \App\Models\Tagihan::where('user_id', $user->id)
            ->where('iuran_type_id', $request->iuran_type_id)
            ->where('period_month', $request->period_month)
            ->where('period_year', $request->period_year)
            ->where('status', 'unpaid')
            ->first();

        if ($tagihan) {
            $tagihan->update([
                'status' => 'pending',
                'iuran_payment_id' => $payment->id,
            ]);
        } else {
            \App\Models\Tagihan::create([
                'user_id' => $user->id,
                'iuran_type_id' => $request->iuran_type_id,
                'period_month' => $request->period_month,
                'period_year' => $request->period_year,
                'amount' => $request->amount,
                'status' => 'pending',
                'iuran_payment_id' => $payment->id,
            ]);
        }

        \App\Models\ActivityLog::log('pay_iuran', "Mengirim bukti pembayaran iuran Rp " . number_format($request->amount, 0, ',', '.'));

        return redirect()->back()->with('success', 'Bukti bayar iuran berhasil diunggah! Menunggu verifikasi Bendahara.');
    }

    public function verifyPayment(Request $request, $id)
    {
        $payment = IuranPayment::findOrFail($id);

        $request->validate([
            'action' => 'required|in:approve,reject',
            'notes' => 'nullable|string',
        ]);

        if ($request->action === 'approve') {
            $payment->update([
                'status' => 'approved',
                'verified_by' => Auth::id(),
                'verified_at' => Carbon::now(),
                'notes' => $request->notes ?? $payment->notes,
            ]);

            // Automatically record in Cash Ledger (Pemasukan)
            CashTransaction::create([
                'type' => 'pemasukan',
                'category' => 'Iuran Warga',
                'amount' => $payment->amount,
                'transaction_date' => Carbon::now()->toDateString(),
                'description' => 'Iuran ' . $payment->iuranType->name . ' - ' . $payment->user->name . ' (' . $payment->month_name . ' ' . $payment->period_year . ')',
                'iuran_payment_id' => $payment->id,
                'created_by' => Auth::id(),
            ]);

            // Update linked Tagihan to paid
            \App\Models\Tagihan::where('iuran_payment_id', $payment->id)->update([
                'status' => 'paid',
            ]);

            \App\Models\ActivityLog::log('verify_iuran', "Menyetujui pembayaran iuran ID: {$id} milik " . ($payment->user->name ?? 'warga'));

            $message = 'Pembayaran iuran disetujui dan otomatis masuk ke Kas RT.';
        } else {
            $payment->update([
                'status' => 'rejected',
                'verified_by' => Auth::id(),
                'verified_at' => Carbon::now(),
                'notes' => $request->notes ?? 'Ditolak oleh bendahara/admin.',
            ]);

            // Reset linked Tagihan to unpaid and clear link
            \App\Models\Tagihan::where('iuran_payment_id', $payment->id)->update([
                'status' => 'unpaid',
                'iuran_payment_id' => null,
            ]);

            \App\Models\ActivityLog::log('reject_iuran', "Menolak pembayaran iuran ID: {$id} milik " . ($payment->user->name ?? 'warga'));

            $message = 'Pembayaran iuran ditolak.';
        }

        return redirect()->back()->with('success', $message);
    }
}
