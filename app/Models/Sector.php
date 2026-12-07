<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sector extends Model
{
    protected $fillable = [
        'key',
        'slug',
        'name',
        'short_name',
        'description',
        'icon',
        'kpi_focus',
        'image',
        'fallback_image',
        'seo_title',
        'seo_description',
        'pain_points',
        'service_keys',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'pain_points' => 'array',
            'service_keys' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function toViewArray(): array
    {
        return [
            'id' => $this->key,
            'slug' => $this->slug,
            'name' => $this->name,
            'shortName' => $this->short_name ?? $this->name,
            'description' => $this->description,
            'icon' => $this->icon,
            'kpiFocus' => $this->kpi_focus,
            'image' => $this->image,
            'fallbackImage' => $this->fallback_image,
            'seoTitle' => $this->seo_title,
            'seoDescription' => $this->seo_description,
            'painPoints' => $this->pain_points ?? [],
            'serviceKeys' => $this->service_keys ?? [],
        ];
    }
}
