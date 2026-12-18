<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\PageBlock;
use Illuminate\View\View;

class TakeAwayController extends Controller
{
    public function index(): View
    {
        $blocks = PageBlock::query()
            ->where('page_slug', 'take-away')
            ->get()
            ->keyBy('block_key');

        return view('public.take-away', compact('blocks'));
    }
}

