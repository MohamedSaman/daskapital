<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'key',
        'slug',
        'code',
        'title',
        'short_title',
        'icon',
        'image',
        'fallback_image',
        'image_alt',
        'tagline',
        'badge',
        'seo_title',
        'seo_description',
        'highlights',
        'deliverables',
        'faqs',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'highlights' => 'array',
            'deliverables' => 'array',
            'faqs' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Normalize into the view array format used across public templates.
     *
     * @return array<string, mixed>
     */
    public function toViewArray(): array
    {
        return [
            'id' => $this->key,
            'slug' => $this->slug,
            'code' => $this->code,
            'title' => $this->title,
            'shortTitle' => $this->short_title,
            'icon' => $this->icon,
            'image' => $this->image,
            'fallbackImage' => $this->fallback_image,
            'imageAlt' => $this->image_alt,
            'tagline' => $this->tagline,
            'badge' => $this->badge,
            'seoTitle' => $this->seo_title,
            'seoDescription' => $this->seo_description,
            'highlights' => $this->highlights ?? [],
            'deliverables' => $this->deliverables ?? [],
            'faqs' => $this->faqs ?? [],
        ];
    }
}
