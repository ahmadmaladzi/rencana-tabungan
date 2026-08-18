<?php

namespace App\Http\Controllers;

use App\Models\Menabung;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MenabungController extends Controller
{
    // Form menabung, opsional pre-select tabungan tertentu lewat ?tabungan_id=
    public function create(Request $request)
    {
        $tabungans = $request->user()->tabungans()->where('status', 'belum')->get(['id', 'judul']);

        return Inertia::render('Tabungan/Menabung', [
            'tabungans' => $tabungans,
            'selectedTabunganId' => $request->query('tabungan_id'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tabungan_id' => 'required|exists:tabungans,id',
            'nominal' => 'required|numeric|min:1',
            'tanggal' => 'required|date',
        ]);

        $tabungan = $request->user()->tabungans()->findOrFail($validated['tabungan_id']);

        $tabungan->menabungs()->create([
            'nominal' => $validated['nominal'],
            'tanggal' => $validated['tanggal'],
        ]);

        $tabungan->refreshStatus();

        return redirect()->route('home')->with('success', 'Berhasil menabung ke "' . $tabungan->judul . '".');
    }
}
