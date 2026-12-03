<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use Illuminate\Http\Request;

class LapanganController extends Controller
{
    public function index()
    {
        $lapangan = Lapangan::orderByDesc('id')->get();
        return view('lapangan.index', compact('lapangan'));
    }

    public function create()
    {
        return view('lapangan.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_lapangan'  => 'required|max:100',
            'jenis_lapangan' => 'required|max:50',
            'harga_per_jam'  => 'required|numeric|min:0',
            'status'         => 'required|in:Tersedia,Maintenance',
        ]);

        Lapangan::create($validatedData);

        return redirect()->route('lapangan.daftar')->with('success', 'Data lapangan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $lapangan = Lapangan::findOrFail($id);
        return view('lapangan.edit', compact('lapangan'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'nama_lapangan'  => 'required|max:100',
            'jenis_lapangan' => 'required|max:50',
            'harga_per_jam'  => 'required|numeric|min:0',
            'status'         => 'required|in:Tersedia,Maintenance',
        ]);

        $lapangan = Lapangan::findOrFail($id);
        $lapangan->update($validatedData);

        return redirect()->route('lapangan.daftar')->with('success', 'Data lapangan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $lapangan = Lapangan::findOrFail($id);
        $lapangan->delete();

        return redirect()->route('lapangan.daftar')->with('success', 'Data lapangan berhasil dihapus.');
    }
}
