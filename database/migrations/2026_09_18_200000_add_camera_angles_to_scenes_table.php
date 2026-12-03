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
        if (Schema::hasTable('scenes')) {
            Schema::table('scenes', function (Blueprint $table) {
                if (!Schema::hasColumn('scenes', 'default_yaw')) {
                    $table->float('default_yaw')->default(0)->after('is_initial');
                }
                if (!Schema::hasColumn('scenes', 'default_pitch')) {
                    $table->float('default_pitch')->default(0)->after('default_yaw');
                }
                if (!Schema::hasColumn('scenes', 'default_zoom')) {
                    $table->integer('default_zoom')->default(50)->after('default_pitch');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('scenes')) {
            Schema::table('scenes', function (Blueprint $table) {
                $columnsToDrop = [];
                if (Schema::hasColumn('scenes', 'default_yaw')) {
                    $columnsToDrop[] = 'default_yaw';
                }
                if (Schema::hasColumn('scenes', 'default_pitch')) {
                    $columnsToDrop[] = 'default_pitch';
                }
                if (Schema::hasColumn('scenes', 'default_zoom')) {
                    $columnsToDrop[] = 'default_zoom';
                }
                if (!empty($columnsToDrop)) {
                    $table->dropColumn($columnsToDrop);
                }
            });
        }
    }
};
