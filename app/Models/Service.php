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
        'summary',
        'link_label',
        'badge',
        'seo_title',
        'seo_description',
        'highlights',
        'deliverables',
        'outcomes',
        'faqs',
        'related',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'highlights' => 'array',
            'deliverables' => 'array',
            'outcomes' => 'array',
            'faqs' => 'array',
            'related' => 'array',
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
            'summary' => $this->summary ?? $this->tagline,
            'linkLabel' => $this->link_label ?? $this->short_title,
            'badge' => $this->badge,
            'seoTitle' => $this->seo_title,
            'seoDescription' => $this->seo_description,
            'highlights' => $this->highlights ?? [],
            'deliverables' => $this->deliverables ?? [],
            'outcomes' => $this->outcomes ?? [],
            'faqs' => $this->faqs ?? [],
            'related' => $this->related ?? [],
        ];
    }
}
