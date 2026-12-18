<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageBlock;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class PageBlockController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Pages/Index', [
            'blocks' => PageBlock::query()->orderBy('page_slug')->orderBy('id')->get(),
        ]);
    }

    public function update(Request $request, PageBlock $pageBlock): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:500'],
            'subtitle' => ['nullable', 'string'],
            'body' => ['nullable', 'string'],
            'meta' => ['nullable', 'array'],
            'image' => ['nullable', 'image', 'max:5120'],
            'spotlight_image' => ['nullable', 'image', 'max:5120'],
        ]);

        $updateData = [
            'title' => $data['title'] ?? null,
            'subtitle' => $data['subtitle'] ?? null,
            'body' => $data['body'] ?? null,
        ];

        $meta = $pageBlock->meta ?? [];
        if (isset($data['meta']) && is_array($data['meta'])) {
            $meta = array_merge($meta, $data['meta']);
        }

        if ($request->hasFile('image')) {
            if ($pageBlock->image_path && ! str_starts_with($pageBlock->image_path, 'assets/')) {
                Storage::disk('public')->delete($pageBlock->image_path);
            }
            $updateData['image_path'] = $request->file('image')->store('blocks', 'public');
        }

        if ($request->hasFile('spotlight_image')) {
            $oldSpot = $meta['spotlight_image'] ?? null;
            if ($oldSpot && ! str_starts_with($oldSpot, 'assets/')) {
                Storage::disk('public')->delete($oldSpot);
            }
            $meta['spotlight_image'] = $request->file('spotlight_image')->store('blocks', 'public');
        }

        if (! empty($meta)) {
            $updateData['meta'] = $meta;
        }

        $pageBlock->update($updateData);

        return back()->with('success', 'Đã cập nhật nội dung trang.');
    }
}
