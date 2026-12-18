<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Models\OpeningHour;
use App\Models\PageBlock;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $blocks = PageBlock::query()
            ->where('page_slug', 'kontakt')
            ->get()
            ->keyBy('block_key');

        $openingHours = OpeningHour::query()
            ->orderBy('sort_order')
            ->get();

        $pressPhotos = GalleryItem::query()
            ->where('placement', 'press')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('public.kontakt', compact('blocks', 'openingHours', 'pressPhotos'));
    }
}

