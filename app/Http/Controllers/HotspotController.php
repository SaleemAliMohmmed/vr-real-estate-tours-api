<?php

namespace App\Http\Controllers;

use App\Models\Hotspot;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HotspotController extends Controller
{
    /**
     * Store a newly created hotspot in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'source_scene_id' => 'required|exists:scenes,id',
            'target_scene_id' => 'required|exists:scenes,id|different:source_scene_id',
            'pitch' => 'required|numeric|between:-90,90',
            'yaw' => 'required|numeric|between:-360,360',
            'title' => 'nullable|string|max:255',
        ]);

        $hotspot = Hotspot::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Hotspot created successfully',
            'data' => $hotspot->load(['sourceScene:id,name', 'targetScene:id,name']),
        ], 201);
    }

    /**
     * Remove the specified hotspot from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        $hotspot = Hotspot::find($id);

        if (!$hotspot) {
            return response()->json([
                'status' => 'error',
                'message' => 'Hotspot not found',
            ], 404);
        }

        $hotspot->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Hotspot deleted successfully',
        ]);
    }
}
