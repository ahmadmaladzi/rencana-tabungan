<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class HomeController extends Controller
{
    // Halaman Home: menampilkan semua tabungan milik user yang sedang login
    public function index(Request $request)
    {
        $tabungans = $request->user()
            ->tabungans()
            ->withCount('menabungs')
            ->latest()
            ->get()
            ->map(function ($t) {
                return [
                    'id' => $t->id,
                    'judul' => $t->judul,
                    'foto_url' => $t->foto_url,
                    'target_nominal' => (float) $t->target_nominal,
                    'target_tanggal' => $t->target_tanggal->format('Y-m-d'),
                    'current_nominal' => $t->current_nominal,
                    'status' => $t->status,
                ];
            });

        return Inertia::render('Home/Index', [
            'tabungans' => $tabungans,
        ]);
    }
}
