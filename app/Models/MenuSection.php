<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MenuSection extends Model
{
    protected $fillable = [
        'tab_key',
        'title',
        'badge_price',
        'header_note',
        'column_span',
        'extra_data',
        'side_image_path',
        'side_image_position',
        'side_caption_title',
        'side_caption_text',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'extra_data' => 'array',
        'is_active' => 'boolean',
    ];

    public function groups(): HasMany
    {
        return $this->hasMany(MenuGroup::class)->orderBy('sort_order');
    }

    public function getSideImageUrlAttribute(): ?string
    {
        if (! $this->side_image_path) {
            return null;
        }

        return str_starts_with($this->side_image_path, 'assets/')
            ? asset($this->side_image_path)
            : asset('storage/' . $this->side_image_path);
    }
}

