<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PelangganResource;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        return PelangganResource::collection(Pelanggan::all());
    }

    public function store(Request $request)
    {
        if ($request->has('kategori') && ! $request->has('kategoti')) {
            $request->merge(['kategoti' => $request->kategori]);
        }

        $data = $request->validate($this->aturan());

        if (! empty($request->id)) {
            $request->validate([
                'id' => 'string|max:20|unique:pelanggans,id',
            ]);
            $data['id'] = $request->id;
        } else {
            $kategori = $data['kategoti'];
            $prefixMap = [
                'Gold'   => 'MBR-GLD-',
                'Silver' => 'MBR-SLR-',
                'Bronze' => 'MBR-BRZ-',
            ];

            $prefix = $prefixMap[$kategori] ?? 'MBR-OTH-';

            $latest = Pelanggan::where('id', 'like', $prefix . '%')
                ->orderBy('id', 'desc')
                ->first();

            $number = $latest ? intval(substr($latest->id, strlen($prefix))) + 1 : 1;
            $data['id'] = $prefix . str_pad($number, 3, '0', STR_PAD_LEFT);
        }

        return new PelangganResource(Pelanggan::create($data));
    }

    public function show(Pelanggan $pelanggan)
    {
        return new PelangganResource($pelanggan);
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        if ($request->has('kategori') && ! $request->has('kategoti')) {
            $request->merge(['kategoti' => $request->kategori]);
        }

        $pelanggan->update($request->validate($this->aturan()));

        return new PelangganResource($pelanggan);
    }

    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();

        return response()->noContent();
    }

    private function aturan(): array
    {
        return [
            'nama'     => 'required|string|max:255',
            'kategoti' => 'required|in:Bronze,Silver,Gold',
            'kontak'   => 'required|string|max:12',
        ];
    }
}
