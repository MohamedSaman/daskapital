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
        'focus_line',
        'description',
        'how_we_help',
        'outcome',
        'icon',
        'kpi_focus',
        'image',
        'fallback_image',
        'seo_title',
        'seo_description',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'how_we_help' => 'array',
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
            'focusLine' => $this->focus_line,
            'description' => $this->description,
            'howWeHelp' => $this->how_we_help ?? [],
            'outcome' => $this->outcome,
            'icon' => $this->icon,
            'kpiFocus' => $this->kpi_focus,
            'image' => $this->image,
            'fallbackImage' => $this->fallback_image,
            'seoTitle' => $this->seo_title,
            'seoDescription' => $this->seo_description,
        ];
    }
}
