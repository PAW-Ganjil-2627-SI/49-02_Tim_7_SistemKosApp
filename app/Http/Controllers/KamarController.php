<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    public function index()
    {
        $kamars = Kamar::orderBy('id', 'desc')->get();
        return view('kamar.index', compact('kamars'));
    }

    public function create()
    {
        return view('kamar.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipe_kamar' => ['required', 'string', 'max:100'],
            'ukuran'     => ['required', 'string', 'max:50'],
            'harga'      => ['required', 'numeric', 'min:0'],
            'fasilitas'  => ['required', 'string'],
        ]);

        Kamar::create($validated);
        return redirect()->route('kamar.index')->with('success', 'Data kamar berhasil ditambahkan.');
    }

    public function edit(Kamar $kamar)
    {
        return view('kamar.edit', compact('kamar'));
    }

    public function update(Request $request, Kamar $kamar)
    {
        $validated = $request->validate([
            'tipe_kamar' => ['required', 'string', 'max:100'],
            'ukuran'     => ['required', 'string', 'max:50'],
            'harga'      => ['required', 'numeric', 'min:0'],
            'fasilitas'  => ['required', 'string'],
        ]);

        $kamar->update($validated);
        return redirect()->route('kamar.index')->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy(Kamar $kamar)
    {
        $kamar->delete();
        return redirect()->route('kamar.index')->with('success', 'Data kamar berhasil dihapus.');
    }
}
