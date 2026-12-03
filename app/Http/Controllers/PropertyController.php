<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PropertyController extends Controller
{
    /**
     * Display a listing of properties.
     */
    public function index(): JsonResponse
    {
        $properties = Property::withCount('scenes')
            ->with(['initialScene'])
            ->latest()
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $properties,
        ]);
    }

    /**
     * Store a newly created property in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:properties,slug',
            'location' => 'required|string|max:255',
            'area' => 'required|numeric|min:0.01',
            'price' => 'required|numeric|min:0',
            'whatsapp_number' => 'required|string|max:30',
        ]);

        if (empty($validated['slug'])) {
            $baseSlug = Str::slug($validated['title']) ?: 'property';
            $slug = $baseSlug;
            $counter = 1;
            while (Property::where('slug', $slug)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
            $validated['slug'] = $slug;
        }

        $property = Property::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Property created successfully',
            'data' => $property,
        ], 201);
    }

    /**
     * Display the specified property by slug with eager loaded scenes and hotspots.
     */
    public function show(string $slug): JsonResponse
    {
        $property = Property::where(function ($query) use ($slug) {
                if (is_numeric($slug)) {
                    $query->where('id', (int) $slug)->orWhere('slug', $slug);
                } else {
                    $query->where('slug', $slug);
                }
            })
            ->with([
                'scenes' => function ($query) {
                    $query->orderBy('is_initial', 'desc')
                        ->orderBy('id', 'asc')
                        ->with([
                            'hotspots' => function ($hq) {
                                $hq->with(['targetScene:id,name,image_path']);
                            }
                        ]);
                }
            ])
            ->first();

        if (!$property) {
            return response()->json([
                'status' => 'error',
                'message' => 'Property not found',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $property,
        ]);
    }

    /**
     * Remove the specified property from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        $property = Property::find($id);

        if (!$property) {
            return response()->json([
                'status' => 'error',
                'message' => 'Property not found',
            ], 404);
        }

        $property->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Property deleted successfully',
        ]);
    }
}
