<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('hotspots')) {
            Schema::create('hotspots', function (Blueprint $table) {
                $table->id();
                $table->foreignId('source_scene_id')->constrained('scenes')->cascadeOnDelete();
                $table->foreignId('target_scene_id')->constrained('scenes')->cascadeOnDelete();
                $table->float('pitch');
                $table->float('yaw');
                $table->string('title')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hotspots');
    }
};
