<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\LapanganResource;
use App\Models\Lapangan;
use Illuminate\Http\Request;

class LapanganController extends Controller
{
    public function index()
    {
        return LapanganResource::collection(Lapangan::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_lapangan' => 'required|max:100',
            'jenis_lapangan' => 'required|max:100',
            'harga_per_jam' => 'required|numeric',
            'status' => 'required|max:50',
        ]);

        return new LapanganResource(Lapangan::create($data));
    }

    public function show(Lapangan $lapangan)
    {
        return new LapanganResource($lapangan);
    }

    public function update(Request $request, Lapangan $lapangan)
    {
        $data = $request->validate([
            'nama_lapangan' => 'required|max:100',
            'jenis_lapangan' => 'required|max:100',
            'harga_per_jam' => 'required|numeric',
            'status' => 'required|max:50',
        ]);

        $lapangan->update($data);

        return new LapanganResource($lapangan);
    }

    public function destroy(Lapangan $lapangan)
    {
        $lapangan->delete();

        return response()->noContent();
    }
}
