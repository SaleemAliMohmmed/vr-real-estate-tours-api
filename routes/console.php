<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('admin:reset {--email= : Admin email (defaults to ADMIN_EMAIL)}', function () {
    $email = $this->option('email') ?: env('ADMIN_EMAIL', 'admin@example.com');
    $password = \Illuminate\Support\Str::password(20);

    $user = \App\Models\User::updateOrCreate(
        ['email' => $email],
        ['name' => env('ADMIN_NAME', 'مدير النظام'), 'password' => $password]
    );

    // Sign out every existing session/token for this admin.
    $user->tokens()->delete();

    $this->info('✅ Admin password reset. All existing tokens were revoked.');
    $this->line("   Email    : {$user->email}");
    $this->line("   Password : {$password}");
    $this->warn('   ⚠️  This password is shown only once.');
})->purpose('Reset the admin password to a new random value');

Artisan::command('scenes:list', function () {
    $scenes = \App\Models\Scene::all();
    $this->table(['ID', 'Property ID', 'Name', 'Image Path', 'Thumbnail Path', 'Is Initial'], $scenes->map(fn($s) => [
        $s->id, $s->property_id, $s->name, $s->image_path, $s->thumbnail_path, $s->is_initial ? 'YES' : 'NO'
    ]));
})->purpose('List all scenes');
