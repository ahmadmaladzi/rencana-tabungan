<?php

namespace App\Http\Controllers;

use App\Models\Tabungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class TabunganController extends Controller
{
    public function index(Request $request)
    {
        $tabungans = $request->user()->tabungans()->latest()->get()->map(function ($t) {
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

        return Inertia::render('Tabungan/Index', [
            'tabungans' => $tabungans,
        ]);
    }

    public function create()
    {
        return Inertia::render('Tabungan/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'target_nominal' => 'required|numeric|min:1',
            'target_tanggal' => 'required|date|after_or_equal:today',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048', // max 2MB
        ], $this->validationMessages());

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('tabungan', 'public');
        }

        $request->user()->tabungans()->create($validated);

        return redirect()->route('tabungan.index')->with('success', 'Tabungan berhasil dibuat.');
    }

    public function edit(Tabungan $tabungan)
    {
        $this->authorizeOwner($tabungan);

        return Inertia::render('Tabungan/Edit', [
            'tabungan' => [
                'id' => $tabungan->id,
                'judul' => $tabungan->judul,
                'foto_url' => $tabungan->foto_url,
                'target_nominal' => (float) $tabungan->target_nominal,
                'target_tanggal' => $tabungan->target_tanggal->format('Y-m-d'),
                'status' => $tabungan->status,
            ],
        ]);
    }

    public function update(Request $request, Tabungan $tabungan)
    {
        $this->authorizeOwner($tabungan);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'target_nominal' => 'required|numeric|min:1',
            'target_tanggal' => 'required|date',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], $this->validationMessages());

        if ($request->hasFile('foto')) {
            if ($tabungan->foto) {
                Storage::disk('public')->delete($tabungan->foto);
            }
            $validated['foto'] = $request->file('foto')->store('tabungan', 'public');
        }

        $tabungan->update($validated);
        $tabungan->refreshStatus();

        return redirect()->route('tabungan.index')->with('success', 'Tabungan berhasil diperbarui.');
    }

    public function destroy(Tabungan $tabungan)
    {
        $this->authorizeOwner($tabungan);

        if ($tabungan->foto) {
            Storage::disk('public')->delete($tabungan->foto);
        }
        $tabungan->delete();

        return redirect()->route('tabungan.index')->with('success', 'Tabungan berhasil dihapus.');
    }

    // Pesan validasi khusus foto (lebih ramah dibanding pesan bawaan)
    private function validationMessages(): array
    {
        return [
            'foto.image' => 'Foto harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB (2048 KB).',
            'foto.uploaded' => 'Foto gagal diunggah, silakan coba lagi.',
            'target_tanggal.after_or_equal' => 'Target tanggal tidak boleh sebelum hari ini.',
        ];
    }

    // Pastikan user cuma bisa edit/hapus tabungan miliknya sendiri
    private function authorizeOwner(Tabungan $tabungan): void
    {
        abort_unless($tabungan->user_id === auth()->id(), 403);
    }
}
