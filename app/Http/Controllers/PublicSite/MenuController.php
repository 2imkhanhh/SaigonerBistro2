<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Models\MenuCategory;
use App\Models\MenuSection;
use App\Models\PageBlock;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(): View
    {
        $blocks = PageBlock::query()
            ->where('page_slug', 'menu')
            ->get()
            ->keyBy('block_key');

        $categories = MenuCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $sectionsByTab = MenuSection::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->with(['groups.items' => function ($q) {
                $q->where('is_available', true)->orderBy('sort_order');
            }])
            ->get()
            ->groupBy('tab_key');

        $galleryItems = GalleryItem::query()
            ->where('placement', 'menu_bento')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $printedMenuImages = GalleryItem::query()
            ->where('placement', 'menu_printed')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('public.menu', compact('blocks', 'categories', 'sectionsByTab', 'galleryItems', 'printedMenuImages'));
    }
}

