<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EquipmentResource;
use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function index()
    {
        return EquipmentResource::collection(
            Equipment::orderBy('id', 'desc')->get()
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sport_id' => 'required|integer|exists:sports,id',
            'category_id' => 'required|integer|exists:categories,id',
            'name' => 'required|string|max:255',
            'rental_rate' => 'required|numeric|min:0',
            'unit_type' => 'required|in:hari,jam,sesi',
            'stock' => 'required|integer|min:0',
            'image_url' => 'nullable|url|max:2048',
        ]);

        $equipment = Equipment::create($validated);

        return (new EquipmentResource($equipment))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Equipment $equipment)
    {
        return new EquipmentResource($equipment);
    }

    public function update(Request $request, Equipment $equipment)
    {
        $validated = $request->validate([
            'sport_id' => 'required|integer|exists:sports,id',
            'category_id' => 'required|integer|exists:categories,id',
            'name' => 'required|string|max:255',
            'rental_rate' => 'required|numeric|min:0',
            'unit_type' => 'required|in:hari,jam,sesi',
            'stock' => 'required|integer|min:0',
            'image_url' => 'nullable|string|max:2048',
        ]);

        $equipment->update($validated);

        return new EquipmentResource($equipment);
    }

    public function destroy(Equipment $equipment)
    {
        $equipment->delete();

        return response()->noContent();
    }
}
