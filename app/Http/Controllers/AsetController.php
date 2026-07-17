<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AsetInventory;
use App\Models\AsetLoan;

class AsetController extends Controller
{
    public function index()
    {
        $assets = AsetInventory::latest()->get();
        $user = Auth::user();

        if ($user->isWarga()) {
            $loans = AsetLoan::with('asset')->where('user_id', $user->id)->latest()->get();
        } else {
            $loans = AsetLoan::with('user', 'asset', 'approver')->latest()->get();
        }

        return view('aset.index', compact('assets', 'loans'));
    }

    public function storeAsset(Request $request)
    {
        $request->validate([
            'asset_code' => 'required|string|unique:aset_inventories,asset_code',
            'name' => 'required|string|max:150',
            'category' => 'required|string',
            'total_qty' => 'required|integer|min:1',
            'condition' => 'required|string',
        ]);

        AsetInventory::create([
            'asset_code' => $request->asset_code,
            'name' => $request->name,
            'category' => $request->category,
            'total_qty' => $request->total_qty,
            'available_qty' => $request->total_qty,
            'condition' => $request->condition,
            'notes' => $request->notes,
        ]);

        return redirect()->back()->with('success', 'Data aset baru berhasil ditambahkan.');
    }

    public function storeLoan(Request $request)
    {
        $request->validate([
            'aset_inventory_id' => 'required|exists:aset_inventories,id',
            'qty' => 'required|integer|min:1',
            'borrow_date' => 'required|date',
            'return_date_expected' => 'required|date|after_or_equal:borrow_date',
            'purpose' => 'required|string',
        ]);

        $asset = AsetInventory::findOrFail($request->aset_inventory_id);

        if ($request->qty > $asset->available_qty) {
            return redirect()->back()->with('error', 'Jumlah stok alat yang tersedia tidak mencukupi.');
        }

        AsetLoan::create([
            'user_id' => Auth::id(),
            'aset_inventory_id' => $asset->id,
            'qty' => $request->qty,
            'borrow_date' => $request->borrow_date,
            'return_date_expected' => $request->return_date_expected,
            'purpose' => $request->purpose,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Permohonan peminjaman aset berhasil diajukan.');
    }

    public function verifyLoan(Request $request, $id)
    {
        $loan = AsetLoan::findOrFail($id);
        $asset = $loan->asset;

        if ($request->action === 'approve') {
            $loan->update([
                'status' => 'borrowed',
                'approved_by' => Auth::id(),
            ]);
            $asset->decrement('available_qty', $loan->qty);
            $msg = 'Peminjaman disetujui.';
        } elseif ($request->action === 'return') {
            $loan->update([
                'status' => 'returned',
                'return_date_actual' => date('Y-m-d'),
            ]);
            $asset->increment('available_qty', $loan->qty);
            $msg = 'Aset berhasil dikembalikan.';
        } else {
            $loan->update(['status' => 'rejected']);
            $msg = 'Peminjaman ditolak.';
        }

        return redirect()->back()->with('success', $msg);
    }
}
