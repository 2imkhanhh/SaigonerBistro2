<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Models\PageBlock;
use App\Models\Review;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $blocks = PageBlock::query()
            ->where('page_slug', 'home')
            ->get()
            ->keyBy('block_key');

        $galleryItems = GalleryItem::query()
            ->where('placement', 'home_bento')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $reviews = Review::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('public.home', compact('blocks', 'galleryItems', 'reviews'));
    }
}

