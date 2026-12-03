<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SocialShareController extends Controller
{
    /**
     * Render OpenGraph metadata for WhatsApp / social crawlers and redirect browser users to the React 360 tour.
     */
    public function shareTour(string $slug): View
    {
        $property = Property::where('slug', $slug)
            ->with([
                'scenes' => function ($query) {
                    $query->orderBy('is_initial', 'desc')->orderBy('id', 'asc');
                }
            ])
            ->firstOrFail();

        $initialScene = $property->scenes->first();
        $coverImage = $initialScene->thumbnail_path ?? $initialScene->image_path ?? 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80';

        $frontendBase = rtrim(env('FRONTEND_URL', 'http://localhost:5173'), '/');
        $tourUrl = "{$frontendBase}/tour/{$property->slug}";

        $formattedPrice = number_format((float)$property->price, 0);
        $title = "{$property->title} | جولة افتراضية 360°";
        $description = "📍 {$property->location} • المساحة: {$property->area}م² • السعر: {$formattedPrice} ر.س. اضغط هنا لبدء الجولة الافتراضية 360° واستكشاف تفاصيل العقار.";

        return view('share-tour', [
            'property' => $property,
            'title' => $title,
            'description' => $description,
            'image' => $coverImage,
            'tourUrl' => $tourUrl,
        ]);
    }
}
