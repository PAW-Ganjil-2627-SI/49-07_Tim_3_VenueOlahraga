<?php

namespace App\Http\Controllers;

use App\Models\Coach;
use Illuminate\Http\Request;

class CourtController extends Controller
{
    // READ (Tampil & Filter Data)
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $sport  = trim((string) $request->query('sport', ''));
        $status = trim((string) $request->query('status', ''));

        $query = Coach::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('license', 'LIKE', "%{$search}%");
            });
        }

        if ($sport !== '') {
            $query->whereRaw('LOWER(TRIM(sport)) = ?', [strtolower($sport)]);
        }

        if ($status !== '') {
            $query->whereRaw('LOWER(TRIM(status)) = ?', [strtolower($status)]);
        }

        $coaches = $query->orderBy('id', 'desc')->get();

        $totalCoach     = $coaches->count();
        $activeCoach    = $coaches->whereIn('status', ['Aktif', 'Active', 'aktif', 'active'])->count();
        $certifiedCoach = $coaches->whereNotNull('license')->count();

        return view('instruktur.index', compact(
            'coaches',
            'search',
            'sport',
            'status',
            'totalCoach',
            'activeCoach',
            'certifiedCoach'
        ));
    }

    // CREATE (Tambah Coach Baru)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'sport'   => 'required|string|max:50',
            'license' => 'nullable|string|max:100',
            'exp'     => 'required|numeric|min:0',
            'rate'    => 'required|numeric|min:0',
            'avatar'  => 'nullable|string',
            'bio'     => 'nullable|string',
            'status'  => 'required|string',
        ]);

        $validated['sport'] = substr($request->input('sport'), 0, 50);
        if (!empty($request->input('avatar'))) {
            $validated['avatar'] = substr($request->input('avatar'), 0, 255);
        }

        Coach::create($validated);

        return redirect()->route('coaches.index')->with('success', 'Coach berhasil ditambahkan!');
    }

    // UPDATE (Edit Coach)
    public function update(Request $request, $id)
    {
        $coach = Coach::findOrFail($id);

        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'sport'   => 'required|string|max:50',
            'license' => 'nullable|string|max:100',
            'exp'     => 'nullable|numeric|min:0',
            'rate'    => 'required|numeric|min:0',
            'avatar'  => 'nullable|string',
            'bio'     => 'nullable|string',
            'status'  => 'required|string',
        ]);

        $validated['sport'] = substr($request->input('sport'), 0, 50);
        if (!empty($request->input('avatar'))) {
            $validated['avatar'] = substr($request->input('avatar'), 0, 255);
        }

        $coach->update($validated);

        return redirect()->route('coaches.index')->with('success', 'Data Coach berhasil diperbarui!');
    }

    // DELETE (Hapus coach)
    public function destroy($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action. Anda bukan Admin.');
        }

        $coach = Coach::findOrFail($id);
        $coach->delete();

        return redirect()->route('coaches.index')->with('success', 'Data Coach berhasil dihapus.');
    }
}
