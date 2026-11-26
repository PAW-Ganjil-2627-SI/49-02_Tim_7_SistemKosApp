<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Kamar;
use Illuminate\Http\Request;

class AsetController extends Controller
{
    public function index()
    {
        $asets = Aset::orderBy('id', 'desc')->get();
        return view('aset.index', compact('asets'));
    }

    public function create()
    {
        $kamars = Kamar::all();
        return view('aset.create', compact('kamars'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'     => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'in:Elektronik,Furnitur,Lainnya'],
            'merek'    => ['nullable', 'string', 'max:255'],
            'jumlah'   => ['required', 'integer', 'min:1'],
            'lokasi'   => ['nullable', 'string', 'max:255'],
            'kondisi'  => ['required', 'in:Baik,Cukup,Rusak'],
            'catatan'  => ['nullable', 'string'],
        ]);

        do {
            $kode = 'AST-' . rand(1000, 9999);
        } while (Aset::where('kode', $kode)->exists());

        Aset::create([
            'kode'              => $kode,
            'nama_barang'       => $data['nama'],
            'kategori'          => $data['kategori'],
            'merek'             => $data['merek'] ?? null,
            'jumlah'            => $data['jumlah'],
            'lokasi'            => $data['lokasi'] ?? null,
            'kondisi'           => $data['kondisi'],
            'tanggal_pengadaan' => now()->toDateString(),
            'catatan'           => $data['catatan'] ?? null,
        ]);

        return redirect()->route('aset.index')->with('success', 'Data aset berhasil ditambahkan.');
    }

    public function show(Aset $aset)
    {
        return view('aset.show', compact('aset'));
    }

    public function edit(Aset $aset)
    {
        $kamars = Kamar::all();
        return view('aset.edit', compact('aset', 'kamars'));
    }

    public function update(Request $request, Aset $aset)
    {
        $data = $request->validate([
            'nama'     => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'in:Elektronik,Furnitur,Lainnya'],
            'merek'    => ['nullable', 'string', 'max:255'],
            'jumlah'   => ['required', 'integer', 'min:1'],
            'lokasi'   => ['nullable', 'string', 'max:255'],
            'kondisi'  => ['required', 'in:Baik,Cukup,Rusak'],
            'catatan'  => ['nullable', 'string'],
        ]);

        $aset->update([
            'nama_barang' => $data['nama'],
            'kategori'    => $data['kategori'],
            'merek'       => $data['merek'] ?? null,
            'jumlah'      => $data['jumlah'],
            'lokasi'      => $data['lokasi'] ?? null,
            'kondisi'     => $data['kondisi'],
            'catatan'     => $data['catatan'] ?? null,
        ]);

        return redirect()->route('aset.index')->with('success', 'Data aset berhasil diperbarui.');
    }

    public function destroy(Aset $aset)
    {
        $aset->delete();
        return redirect()->route('aset.index')->with('success', 'Data aset berhasil dihapus.');
    }
}
