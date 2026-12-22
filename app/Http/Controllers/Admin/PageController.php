<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Models\MenuCategory;
use App\Models\MenuSection;
use App\Models\PageBlock;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function home(): Response
    {
        $blocks = PageBlock::query()
            ->where('page_slug', 'home')
            ->get()
            ->keyBy('block_key');

        $galleryItems = GalleryItem::query()
            ->where('placement', 'home_bento')
            ->orderBy('sort_order')
            ->get();

        $reviews = Review::query()
            ->orderBy('sort_order')
            ->get();

        return Inertia::render('Pages/Home', [
            'blocks' => $blocks,
            'galleryItems' => $galleryItems,
            'reviews' => $reviews,
        ]);
    }

    public function updateHome(Request $request): RedirectResponse
    {
        $this->saveBlocks($request, 'home', ['seo', 'hero', 'om_os', 'chef_quote', 'saigoner_values', 'gallery_header', 'cta_finale']);

        return back()->with('success', 'Đã lưu nội dung Trang chủ.');
    }

    public function menu(): Response
    {
        $blocks = PageBlock::query()
            ->where('page_slug', 'menu')
            ->get()
            ->keyBy('block_key');

        $categories = MenuCategory::query()
            ->orderBy('sort_order')
            ->get();

        $sections = MenuSection::query()
            ->orderBy('sort_order')
            ->with(['groups.items' => fn ($q) => $q->orderBy('sort_order')])
            ->get();

        $galleryItems = GalleryItem::query()
            ->where('placement', 'menu_bento')
            ->orderBy('sort_order')
            ->get();

        $printedMenuImages = GalleryItem::query()
            ->where('placement', 'menu_printed')
            ->orderBy('sort_order')
            ->get();

        return Inertia::render('Pages/Menu', [
            'blocks' => $blocks,
            'categories' => $categories,
            'sections' => $sections,
            'galleryItems' => $galleryItems,
            'printedMenuImages' => $printedMenuImages,
        ]);
    }

    public function updateMenu(Request $request): RedirectResponse
    {
        $this->saveBlocks($request, 'menu', ['seo', 'hero', 'cta_finale']);

        return back()->with('success', 'Đã lưu nội dung Trang Menu.');
    }

    public function takeAway(): Response
    {
        $blocks = PageBlock::query()
            ->where('page_slug', 'take-away')
            ->get()
            ->keyBy('block_key');

        return Inertia::render('Pages/TakeAway', [
            'blocks' => $blocks,
        ]);
    }

    public function updateTakeAway(Request $request): RedirectResponse
    {
        $this->saveBlocks($request, 'take-away', ['seo', 'hero', 'steps', 'pickup']);

        return back()->with('success', 'Đã lưu nội dung Trang Take Away.');
    }

    public function kontakt(): Response
    {
        $blocks = PageBlock::query()
            ->where('page_slug', 'kontakt')
            ->get()
            ->keyBy('block_key');

        $pressPhotos = GalleryItem::query()
            ->where('placement', 'press')
            ->orderBy('sort_order')
            ->get();

        return Inertia::render('Pages/Kontakt', [
            'blocks' => $blocks,
            'pressPhotos' => $pressPhotos,
        ]);
    }

    public function updateKontakt(Request $request): RedirectResponse
    {
        $this->saveBlocks($request, 'kontakt', ['seo', 'hero', 'press_article']);

        return back()->with('success', 'Đã lưu nội dung Trang Kontakt.');
    }

    private function saveBlocks(Request $request, string $pageSlug, array $allowedKeys): void
    {
        $blocksInput = $request->input('blocks', []);

        foreach ($allowedKeys as $key) {
            if (! isset($blocksInput[$key]) && ! $request->hasFile("files.{$key}_image")) {
                continue;
            }

            $block = PageBlock::firstOrCreate([
                'page_slug' => $pageSlug,
                'block_key' => $key,
            ]);

            $input = $blocksInput[$key] ?? [];
            $updateData = [
                'title' => array_key_exists('title', $input) ? $input['title'] : $block->title,
                'subtitle' => array_key_exists('subtitle', $input) ? $input['subtitle'] : $block->subtitle,
                'body' => array_key_exists('body', $input) ? $input['body'] : $block->body,
            ];

            $meta = $block->meta ?? [];
            if (isset($input['meta']) && is_array($input['meta'])) {
                $meta = array_merge($meta, $input['meta']);
                if (in_array($key, ['saigoner_values', 'steps'], true)) {
                    $meta['items'] = array_values($input['meta']['items'] ?? []);
                }
                if ($key === 'press_article') {
                    $meta['sections'] = array_values($input['meta']['sections'] ?? []);
                }
            }

            if ($request->hasFile("files.{$key}_image")) {
                if ($block->image_path && ! str_starts_with($block->image_path, 'assets/')) {
                    Storage::disk('public')->delete($block->image_path);
                }
                $updateData['image_path'] = $request->file("files.{$key}_image")->store('blocks', 'public');
            }

            if ($key === 'hero' && $request->hasFile('files.hero_spotlight_image')) {
                $oldSpot = $meta['spotlight_image'] ?? null;
                if ($oldSpot && ! str_starts_with($oldSpot, 'assets/')) {
                    Storage::disk('public')->delete($oldSpot);
                }
                $meta['spotlight_image'] = $request->file('files.hero_spotlight_image')->store('blocks', 'public');
            }

            if (! empty($meta)) {
                $updateData['meta'] = $meta;
            }

            $block->update($updateData);
        }
    }
}

