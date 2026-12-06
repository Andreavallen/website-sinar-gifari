<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class HeroSlide extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'cta_label',
        'cta_url',
        'image_path',
        'image_url',
        'is_active',
        'position',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the public URL for the stored image.
     */
    public function getImageUrlAttribute(): ?string
    {
        // Prioritas: image_url (online) > image_path (upload)
        if ($this->image_url) {
            return $this->image_url;
        }
        if ($this->image_path) {
            return Storage::url($this->image_path);
        }
        return null;
    }

    /**
     * Scope only active slides.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}


