<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AspirasiComplaint;

class AspirasiController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->isWarga()) {
            $complaints = AspirasiComplaint::where('user_id', $user->id)->latest()->get();
        } else {
            $complaints = AspirasiComplaint::with('user', 'responder')->latest()->get();
        }

        return view('aspirasi.index', compact('complaints'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:150',
            'category' => 'required|string',
            'content' => 'required|string',
            'photo_evidence' => 'nullable|image|max:3072',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo_evidence')) {
            $file = $request->file('photo_evidence');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/aspirasi'), $fileName);
            $photoPath = 'uploads/aspirasi/' . $fileName;
        }

        $complaint = AspirasiComplaint::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'category' => $request->category,
            'content' => $request->content,
            'photo_evidence' => $photoPath,
            'status' => 'pending',
        ]);

        \App\Models\ActivityLog::log('submit_aspirasi', "Mengirim aduan/aspirasi: {$request->title} (Kategori: {$request->category})");

        return redirect()->back()->with('success', 'Aspirasi / laporan Anda telah disampaikan ke pengurus RT.');
    }

    public function respond(Request $request, $id)
    {
        $complaint = AspirasiComplaint::findOrFail($id);
        $complaint->update([
            'status' => $request->status,
            'response_notes' => $request->response_notes,
            'responded_by' => Auth::id(),
        ]);

        \App\Models\ActivityLog::log('respond_aspirasi', "Memberikan tanggapan untuk aduan ID: {$id} milik " . ($complaint->user->name ?? 'warga') . " (Status: " . strtoupper($request->status) . ")");

        return redirect()->back()->with('success', 'Tanggapan aspirasi berhasil dikirim.');
    }
}
