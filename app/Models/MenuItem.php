<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuItem extends Model
{
    protected $fillable = [
        'menu_group_id',
        'name',
        'description',
        'price',
        'is_italic_desc',
        'is_featured_home',
        'sort_order',
        'is_available',
    ];

    protected $casts = [
        'is_italic_desc' => 'boolean',
        'is_featured_home' => 'boolean',
        'is_available' => 'boolean',
    ];

    public function group(): BelongsTo
    {
        return $this->belongsTo(MenuGroup::class, 'menu_group_id');
    }
}

