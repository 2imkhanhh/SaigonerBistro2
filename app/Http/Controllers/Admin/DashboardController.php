<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Models\MenuItem;
use App\Models\MenuSection;
use App\Models\Review;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Dashboard', [
            'stats' => [
                'sections' => MenuSection::count(),
                'items' => MenuItem::count(),
                'available_items' => MenuItem::where('is_available', true)->count(),
                'gallery' => GalleryItem::where('is_active', true)->count(),
                'reviews' => Review::where('is_active', true)->count(),
            ],
        ]);
    }
}

