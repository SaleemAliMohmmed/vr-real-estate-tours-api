<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Hotspot extends Model
{
    use HasFactory;

    protected $fillable = [
        'source_scene_id',
        'target_scene_id',
        'pitch',
        'yaw',
        'title',
    ];

    protected $casts = [
        'pitch' => 'float',
        'yaw' => 'float',
    ];

    /**
     * Get the source scene where this hotspot is positioned.
     */
    public function sourceScene(): BelongsTo
    {
        return $this->belongsTo(Scene::class, 'source_scene_id');
    }

    /**
     * Get the target scene to which this hotspot navigates.
     */
    public function targetScene(): BelongsTo
    {
        return $this->belongsTo(Scene::class, 'target_scene_id');
    }
}
