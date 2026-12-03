<?php

use App\Http\Controllers\SocialShareController;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Route;

// 1. WhatsApp & Social Open Graph Link Preview Route
Route::get('/share/tour/{slug}', [SocialShareController::class, 'shareTour'])->name('tour.share');

// 2. React SPA Catch-All Route (خدمة تطبيق React لجميع المسارات مع استثناء api و uploads و share و storage)
Route::get('/{any?}', function () {
    $indexPath = public_path('dist/index.html');

    if (File::exists($indexPath)) {
        return Response::file($indexPath, [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    }

    return response('Frontend build not found. Please run "npm run build" in vr-realestate-frontend.', 404);
})->where('any', '^(?!api|uploads|share|storage|dist).*$');

