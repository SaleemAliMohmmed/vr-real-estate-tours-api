<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'location',
        'area',
        'price',
        'whatsapp_number',
    ];

    protected $casts = [
        'area' => 'decimal:2',
        'price' => 'decimal:2',
    ];

    /**
     * Get all scenes belonging to this property.
     */
    public function scenes(): HasMany
    {
        return $this->hasMany(Scene::class);
    }

    /**
     * Get the initial (starting) scene for this property.
     */
    public function initialScene(): HasOne
    {
        return $this->hasOne(Scene::class)->where('is_initial', true);
    }
}
