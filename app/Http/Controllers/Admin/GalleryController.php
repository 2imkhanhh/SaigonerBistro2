<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class GalleryController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Gallery/Index', [
            'items' => GalleryItem::query()->orderBy('placement')->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'placement' => ['required', 'in:home_bento,menu_bento,menu_printed,press'],
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:500'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'card_size' => ['required', 'in:feature,portrait'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
            'image' => ['required', 'image', 'max:5120'],
        ]);

        $path = $request->file('image')->store('gallery', 'public');

        GalleryItem::create([
            'placement' => $data['placement'],
            'title' => $data['title'] ?? null,
            'subtitle' => $data['subtitle'] ?? null,
            'caption' => $data['caption'] ?? null,
            'alt_text' => $data['alt_text'] ?? null,
            'card_size' => $data['card_size'],
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $data['is_active'] ?? true,
            'image_path' => $path,
        ]);

        return back()->with('success', 'Đã thêm ảnh mới.');
    }

    public function update(Request $request, GalleryItem $gallery): RedirectResponse
    {
        $data = $request->validate([
            'placement' => ['required', 'in:home_bento,menu_bento,menu_printed,press'],
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:500'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'card_size' => ['required', 'in:feature,portrait'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        $updateData = collect($data)->except('image')->toArray();

        if ($request->hasFile('image')) {
            if (! str_starts_with($gallery->image_path, 'assets/')) {
                Storage::disk('public')->delete($gallery->image_path);
            }
            $updateData['image_path'] = $request->file('image')->store('gallery', 'public');
        }

        $gallery->update($updateData);

        return back()->with('success', 'Đã cập nhật ảnh.');
    }

    public function destroy(GalleryItem $gallery): RedirectResponse
    {
        if (! str_starts_with($gallery->image_path, 'assets/')) {
            Storage::disk('public')->delete($gallery->image_path);
        }
        $gallery->delete();

        return back()->with('success', 'Đã xóa ảnh.');
    }
}

