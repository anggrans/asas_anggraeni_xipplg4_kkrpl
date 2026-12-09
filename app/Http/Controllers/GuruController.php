<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index()
    {
        $gurus = Guru::all();
        return view('portofolio.dashboard', compact('gurus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'nullable|string|max:50',
            'bidang' => 'required|string|max:255',
        ]);

        Guru::create($validated);

        return redirect()->route('dashboard')->with('success', 'Data guru berhasil ditambahkan!');
    }

    public function update(Request $request, Guru $guru)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'nullable|string|max:50',
            'bidang' => 'required|string|max:255',
        ]);

        $guru->update($validated);

        return redirect()->route('dashboard')->with('success', 'Data guru berhasil diperbarui!');
    }

    public function destroy(Guru $guru)
    {
        $guru->delete();

        return redirect()->route('dashboard')->with('success', 'Data guru berhasil dihapus!');
    }
}
