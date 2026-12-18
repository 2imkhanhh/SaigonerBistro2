<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    protected $fillable = [
        'placement',
        'title',
        'subtitle',
        'caption',
        'image_path',
        'alt_text',
        'card_size',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute(): string
    {
        return str_starts_with($this->image_path, 'assets/')
            ? asset($this->image_path)
            : asset('storage/' . $this->image_path);
    }
}

