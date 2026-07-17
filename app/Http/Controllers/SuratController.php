<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\SuratRequest;
use Carbon\Carbon;

class SuratController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->isWarga()) {
            $requests = SuratRequest::where('user_id', $user->id)->latest()->get();
        } else {
            $requests = SuratRequest::with('user', 'approver')->latest()->get();
        }

        return view('surat.index', compact('requests'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'letter_type' => 'required|string',
            'purpose' => 'required|string',
        ]);

        $surat = SuratRequest::create([
            'user_id' => Auth::id(),
            'letter_type' => $request->letter_type,
            'purpose' => $request->purpose,
            'status' => 'pending',
        ]);

        \App\Models\ActivityLog::log('request_surat', "Mengajukan surat pengantar: {$request->letter_type} (Keperluan: {$request->purpose})");

        return redirect()->back()->with('success', 'Pengajuan surat pengantar berhasil dikirim ke Pengurus RT.');
    }

    public function verify(Request $request, $id)
    {
        $surat = SuratRequest::findOrFail($id);

        if ($request->action === 'approve') {
            $letterNum = rand(100, 999) . '/RT01/RW05/' . date('Y');
            $surat->update([
                'status' => 'approved',
                'letter_number' => $letterNum,
                'approved_by' => Auth::id(),
                'approved_at' => Carbon::now(),
            ]);

            \App\Models\ActivityLog::log('approve_surat', "Menyetujui surat pengantar ID: {$id} untuk " . ($surat->user->name ?? 'warga'));

            $msg = 'Surat berhasil disetujui dengan Nomor: ' . $letterNum;
        } else {
            $surat->update([
                'status' => 'rejected',
                'rejection_reason' => $request->reason ?? 'Persyaratan tidak lengkap',
                'approved_by' => Auth::id(),
                'approved_at' => Carbon::now(),
            ]);

            \App\Models\ActivityLog::log('reject_surat', "Menolak surat pengantar ID: {$id} untuk " . ($surat->user->name ?? 'warga') . " (Alasan: " . ($request->reason ?? 'Persyaratan tidak lengkap') . ")");

            $msg = 'Pengajuan surat ditolak.';
        }

        return redirect()->back()->with('success', $msg);
    }
}
