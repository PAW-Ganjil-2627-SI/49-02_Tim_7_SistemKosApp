<?php

namespace App\Http\Controllers;

use App\Models\Penghuni;
use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PenghuniController extends Controller
{
    public function index()
    {
        $penghunis = Penghuni::latest()->get();
        return view('penghuni.index', compact('penghunis'));
    }

    public function create()
    {
        $kamars = Kamar::all();
        return view('penghuni.create', compact('kamars'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'ktp' => ['required', 'string', 'digits:16', 'unique:penghunis,ktp'],
            'pekerjaan' => ['required', 'string', 'max:100'],
            'hp' => ['required', 'string', 'max:20'],
            'kamar' => ['nullable', 'string', 'max:50'],
            'kd_nama' => ['required', 'string', 'max:150'],
            'kd_hubungan' => ['required', Rule::in(['Orang Tua', 'Saudara Kandung', 'Wali', 'Lainnya'])],
            'kd_hp' => ['required', 'string', 'max:20'],
        ]);

        Penghuni::create($validated);
        return redirect()->route('penghuni.index')->with('success', 'Data penghuni berhasil ditambahkan.');
    }

    public function edit(Penghuni $penghuni)
    {
        $kamars = Kamar::all();
        return view('penghuni.edit', compact('penghuni', 'kamars'));
    }

    public function update(Request $request, Penghuni $penghuni)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'ktp' => ['required', 'string', 'digits:16', Rule::unique('penghunis', 'ktp')->ignore($penghuni->id)],
            'pekerjaan' => ['required', 'string', 'max:100'],
            'hp' => ['required', 'string', 'max:20'],
            'kamar' => ['nullable', 'string', 'max:50'],
            'kd_nama' => ['required', 'string', 'max:150'],
            'kd_hubungan' => ['required', Rule::in(['Orang Tua', 'Saudara Kandung', 'Wali', 'Lainnya'])],
            'kd_hp' => ['required', 'string', 'max:20'],
        ]);

        $penghuni->update($validated);
        return redirect()->route('penghuni.index')->with('success', 'Data penghuni berhasil diperbarui.');
    }

    public function destroy(Penghuni $penghuni)
    {
        $penghuni->delete();
        return redirect()->route('penghuni.index')->with('success', 'Data penghuni berhasil dihapus.');
    }
}
