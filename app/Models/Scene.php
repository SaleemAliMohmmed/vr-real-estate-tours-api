<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Scene extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'name',
        'image_path',
        'thumbnail_path',
        'is_initial',
        'default_yaw',
        'default_pitch',
        'default_zoom',
    ];

    protected $casts = [
        'is_initial' => 'boolean',
        'default_yaw' => 'float',
        'default_pitch' => 'float',
        'default_zoom' => 'integer',
    ];

    /**
     * Get the property that owns this scene.
     */
    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    /**
     * Get the outgoing hotspots placed in this scene.
     */
    public function hotspots(): HasMany
    {
        return $this->hasMany(Hotspot::class, 'source_scene_id');
    }

    /**
     * Get the incoming hotspots leading to this scene.
     */
    public function incomingHotspots(): HasMany
    {
        return $this->hasMany(Hotspot::class, 'target_scene_id');
    }
}
