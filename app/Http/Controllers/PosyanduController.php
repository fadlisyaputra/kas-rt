<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PosyanduRecord;

class PosyanduController extends Controller
{
    public function index()
    {
        $balitaRecords = PosyanduRecord::where('category', 'balita')->latest()->get();
        $lansiaRecords = PosyanduRecord::where('category', 'lansia')->latest()->get();
        $ibuHamilRecords = PosyanduRecord::where('category', 'ibu_hamil')->latest()->get();

        return view('posyandu.index', compact('balitaRecords', 'lansiaRecords', 'ibuHamilRecords'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required|in:balita,lansia,ibu_hamil',
            'patient_name' => 'required|string|max:150',
            'parent_or_family_name' => 'nullable|string|max:150',
            'age_months_or_years' => 'required|integer',
            'weight_kg' => 'nullable|numeric',
            'height_cm' => 'nullable|numeric',
            'blood_pressure' => 'nullable|string',
            'health_notes' => 'nullable|string',
            'checkup_date' => 'required|date',
        ]);

        PosyanduRecord::create([
            'category' => $request->category,
            'patient_name' => $request->patient_name,
            'parent_or_family_name' => $request->parent_or_family_name,
            'age_months_or_years' => $request->age_months_or_years,
            'weight_kg' => $request->weight_kg,
            'height_cm' => $request->height_cm,
            'blood_pressure' => $request->blood_pressure,
            'health_notes' => $request->health_notes,
            'checkup_date' => $request->checkup_date,
            'recorded_by' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Catatan pemeriksaan posyandu tercatat.');
    }

    public function storeRegistration(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'category'             => 'required|in:balita,lansia,ibu_hamil',
            'patient_name'         => 'required|string|max:150',
            'parent_or_family_name'=> 'nullable|string|max:150',
            'age_months_or_years'  => 'required|integer|min:0',
            'weight_kg'            => 'nullable|numeric',
            'height_cm'            => 'nullable|numeric',
            'blood_pressure'       => 'nullable|string',
            'health_notes'         => 'nullable|string',
            'checkup_date'         => 'required|date',
        ]);

        PosyanduRecord::create([
            'category'              => $request->category,
            'patient_name'          => $request->patient_name,
            'parent_or_family_name' => $request->parent_or_family_name ?? $user->name,
            'age_months_or_years'   => $request->age_months_or_years,
            'weight_kg'             => $request->weight_kg,
            'height_cm'             => $request->height_cm,
            'blood_pressure'        => $request->blood_pressure,
            'health_notes'          => $request->health_notes ?? 'Pendaftaran mandiri oleh warga.',
            'checkup_date'          => $request->checkup_date,
            'recorded_by'           => $user->id,
        ]);

        \App\Models\ActivityLog::log('posyandu_register', 'Mendaftar posyandu: ' . $request->patient_name);

        return redirect()->back()->with('success', 'Pendaftaran posyandu berhasil! Kader kesehatan akan segera menghubungi Anda.');
    }

    public function destroy($id)
    {
        PosyanduRecord::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Catatan posyandu berhasil dihapus.');
    }
}
