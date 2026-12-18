<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpeningHour extends Model
{
    protected $fillable = [
        'day_label',
        'hours_text',
        'is_closed',
        'group_label',
        'group_hours_text',
        'show_in_summary',
        'sort_order',
    ];

    protected $casts = [
        'is_closed' => 'boolean',
        'show_in_summary' => 'boolean',
    ];
}

