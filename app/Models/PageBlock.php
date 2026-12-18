<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageBlock extends Model
{
    protected $fillable = [
        'page_slug',
        'block_key',
        'title',
        'subtitle',
        'body',
        'image_path',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        return str_starts_with($this->image_path, 'assets/')
            ? asset($this->image_path)
            : asset('storage/' . $this->image_path);
    }
}

