<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\KegiatanEvent;

class KegiatanController extends Controller
{
    public function index()
    {
        $events = KegiatanEvent::with('creator')->latest('event_datetime')->get();
        return view('kegiatan.index', compact('events'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_name' => 'required|string|max:150',
            'category' => 'required|string',
            'event_datetime' => 'required|date',
            'location' => 'required|string',
            'budget' => 'nullable|numeric|min:0',
            'description' => 'required|string',
        ]);

        KegiatanEvent::create([
            'event_name' => $request->event_name,
            'category' => $request->category,
            'event_datetime' => $request->event_datetime,
            'location' => $request->location,
            'budget' => $request->budget ?? 0,
            'description' => $request->description,
            'status' => 'planned',
            'created_by' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Agenda kegiatan RT berhasil dipublikasikan.');
    }

    public function updateStatus(Request $request, $id)
    {
        $event = KegiatanEvent::findOrFail($id);
        $event->update(['status' => $request->status]);
        return redirect()->back()->with('success', 'Status agenda kegiatan diperbarui.');
    }
}
