<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CoachResource;
use App\Models\Coach;
use Illuminate\Http\Request;

class CoachController extends Controller
{
    public function index()
    {
        return CoachResource::collection(Coach::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'license' => 'required|string|max:100',
            'sport' => 'required|string|max:100',
            'exp' => 'required|numeric',
            'rate' => 'required|numeric',
            'status' => 'required|string|max:50',
            'avatar' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
        ]);

        return new CoachResource(Coach::create($validated));
    }

    public function show(Coach $coach)
    {
        return new CoachResource($coach);
    }

    public function update(Request $request, Coach $coach)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'license' => 'required|string|max:100',
            'sport' => 'required|string|max:100',
            'exp' => 'required|numeric',
            'rate' => 'required|numeric',
            'status' => 'required|string|max:50',
            'avatar' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
        ]);

        $coach->update($validated);

        return new CoachResource($coach);
    }

    public function destroy(Coach $coach)
    {
        $coach->delete();

        return response()->noContent();
    }
}
