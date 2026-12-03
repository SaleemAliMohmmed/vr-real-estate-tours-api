<?php

namespace App\Http\Controllers;

use App\Models\Scene;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class SceneController extends Controller
{
    /**
     * Store a newly created scene (including 360 image upload, intelligent 2:1 equirectangular fitting, WebP 4K optimization, and thumbnail generation).
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'name' => 'required|string|max:255',
            'image' => 'nullable|file|image|max:61440', // max 60MB for ultra-high-res 360 panoramas
            'image_path' => 'nullable|string|url|max:2048',
            'is_initial' => 'nullable|boolean',
            'default_yaw' => 'nullable|numeric',
            'default_pitch' => 'nullable|numeric',
            'default_zoom' => 'nullable|integer|min:0|max:100',
        ], [
            'image.image' => 'يجب أن يكون الملف المرفوع صورة صالحة (JPG, PNG, WebP).',
            'image.max' => 'حجم الصورة المرفوعة كبير جداً، الحد الأقصى هو 60 ميجابايت.',
            'image.uploaded' => 'فشل رفع ملف الصورة إلى الخادم. يرجى التحقق من حجم الملف وسرعة الاتصال.',
            'name.required' => 'يرجى إدخال اسم الغرفة / المشهد.',
            'property_id.required' => 'رقم العقار مطلوب.',
        ]);

        // Require either an image file upload or an image_path URL
        if (!$request->hasFile('image') && empty($validated['image_path'])) {
            return response()->json([
                'status' => 'error',
                'message' => 'يرجى تقديم ملف صورة أو رابط صورة بانورامية.',
            ], 422);
        }

        $imagePath = $validated['image_path'] ?? null;
        $thumbnailPath = $validated['image_path'] ?? null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');

            try {
                $manager = new ImageManager(new Driver());
                $image = $manager->decode($file->getPathname());

                $width = $image->width();
                $height = $image->height();
                $aspectRatio = $width / max($height, 1);

                // Auto-adapt / fit image to perfect 2:1 Equirectangular format if needed
                // Ideal 360 sphere ratio is width:height = 2:1
                $targetWidth = min($width, 4096);
                // Ensure even dimension
                if ($targetWidth % 2 !== 0) {
                    $targetWidth--;
                }
                $targetHeight = (int) ($targetWidth / 2);

                if (abs($aspectRatio - 2.0) > 0.05) {
                    // Smartly cover / resize to standard 2:1 spherical ratio
                    $image->cover(width: $targetWidth, height: $targetHeight);
                } else {
                    $image->scaleDown(width: 4096);
                }

                $destinationDir = public_path('uploads/scenes');
                if (!file_exists($destinationDir)) {
                    mkdir($destinationDir, 0777, true);
                }

                $baseName = time() . '_' . uniqid();
                $optimizedFileName = $baseName . '.webp';
                $thumbFileName = 'thumb_' . $baseName . '.webp';

                // Save main high-fidelity 360 panorama in WebP format
                $image->save($destinationDir . '/' . $optimizedFileName, quality: 85);

                // Generate lightweight 800px WebP thumbnail
                $thumbImage = clone $image;
                $thumbImage->scaleDown(width: 800);
                $thumbImage->save($destinationDir . '/' . $thumbFileName, quality: 80);

                $imagePath = asset('uploads/scenes/' . $optimizedFileName);
                $thumbnailPath = asset('uploads/scenes/' . $thumbFileName);
            } catch (\Throwable $e) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'حدث خطأ أثناء معالجة وتحسين صورة الـ 360: ' . $e->getMessage(),
                ], 500);
            }
        }

        $isInitial = filter_var($request->input('is_initial', false), FILTER_VALIDATE_BOOLEAN);

        // If this is marked as initial, unmark any previous initial scene for this property
        if ($isInitial) {
            Scene::where('property_id', $validated['property_id'])
                ->update(['is_initial' => false]);
        } else {
            // If it's the first scene for this property, mark it as initial automatically
            $existingCount = Scene::where('property_id', $validated['property_id'])->count();
            if ($existingCount === 0) {
                $isInitial = true;
            }
        }

        $scene = Scene::create([
            'property_id' => $validated['property_id'],
            'name' => $validated['name'],
            'image_path' => $imagePath,
            'thumbnail_path' => $thumbnailPath,
            'is_initial' => $isInitial,
            'default_yaw' => $request->input('default_yaw', 0),
            'default_pitch' => $request->input('default_pitch', 0),
            'default_zoom' => $request->input('default_zoom', 50),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'تم رفع وتحسين المشهد البانورامي بنجاح',
            'data' => $scene->load('hotspots'),
        ], 201);
    }

    /**
     * Update default camera viewpoint angle and zoom for a scene.
     */
    public function updateViewpoint(Request $request, int $id): JsonResponse
    {
        $scene = Scene::find($id);

        if (!$scene) {
            return response()->json([
                'status' => 'error',
                'message' => 'المشهد غير موجود',
            ], 404);
        }

        $validated = $request->validate([
            'default_yaw' => 'required|numeric',
            'default_pitch' => 'required|numeric',
            'default_zoom' => 'nullable|integer|min:0|max:100',
        ]);

        $scene->update([
            'default_yaw' => $validated['default_yaw'],
            'default_pitch' => $validated['default_pitch'],
            'default_zoom' => $validated['default_zoom'] ?? $scene->default_zoom ?? 50,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'تم حفظ زاوية الرؤية الافتراضية بنجاح',
            'data' => $scene,
        ]);
    }

    /**
     * Update scene properties.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $scene = Scene::find($id);

        if (!$scene) {
            return response()->json([
                'status' => 'error',
                'message' => 'المشهد غير موجود',
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'is_initial' => 'nullable|boolean',
            'default_yaw' => 'nullable|numeric',
            'default_pitch' => 'nullable|numeric',
            'default_zoom' => 'nullable|integer|min:0|max:100',
        ]);

        if (isset($validated['is_initial']) && $validated['is_initial']) {
            Scene::where('property_id', $scene->property_id)->update(['is_initial' => false]);
        }

        $scene->update(array_filter($validated, fn($v) => !is_null($v)));

        return response()->json([
            'status' => 'success',
            'message' => 'تم تحديث بيانات المشهد بنجاح',
            'data' => $scene->load('hotspots'),
        ]);
    }

    /**
     * Remove the specified scene from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        $scene = Scene::find($id);

        if (!$scene) {
            return response()->json([
                'status' => 'error',
                'message' => 'المشهد غير موجود',
            ], 404);
        }

        // Delete local files if they are in uploads/scenes
        if ($scene->image_path && str_contains($scene->image_path, 'uploads/scenes/')) {
            $imageFile = public_path(parse_url($scene->image_path, PHP_URL_PATH));
            if (file_exists($imageFile)) {
                @unlink($imageFile);
            }
        }
        if ($scene->thumbnail_path && str_contains($scene->thumbnail_path, 'uploads/scenes/')) {
            $thumbFile = public_path(parse_url($scene->thumbnail_path, PHP_URL_PATH));
            if (file_exists($thumbFile)) {
                @unlink($thumbFile);
            }
        }

        $propertyId = $scene->property_id;
        $wasInitial = $scene->is_initial;
        $scene->delete();

        // If the deleted scene was initial, set another scene as initial if available
        if ($wasInitial) {
            $nextScene = Scene::where('property_id', $propertyId)->first();
            if ($nextScene) {
                $nextScene->update(['is_initial' => true]);
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'تم حذف المشهد بنجاح',
        ]);
    }
}
