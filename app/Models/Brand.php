<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $fillable = [
        'name',
        'impact',
        'slug',
        'description',
        'country',
        'image_url',
        'website_url',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    public function getImpactLevelAttribute()
    {
        $levels = [
            'low' => 1,
            'medium' => 2,
            'high' => 3,
            'very high' => 4
        ];
        return $levels[$this->impact] ?? 1;
    }
    
    public function getImpactColorAttribute()
    {
        $colors = [
            'low' => '#4ade80',      // green
            'medium' => '#facc15',   // yellow
            'high' => '#f97316',     // orange
            'very high' => '#dc2626' // red
        ];
        return $colors[$this->impact] ?? '#4ade80';
    }
}
