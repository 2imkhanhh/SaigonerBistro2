<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuCategory;
use App\Models\MenuGroup;
use App\Models\MenuItem;
use App\Models\MenuSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class MenuController extends Controller
{
    public function index(): Response
    {
        $sections = MenuSection::query()
            ->orderBy('sort_order')
            ->with(['groups.items' => fn ($q) => $q->orderBy('sort_order')])
            ->get();

        return Inertia::render('Menu/Index', [
            'sections' => $sections,
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $baseSlug = Str::slug($data['name']) ?: 'category';
        $slug = $baseSlug;
        $counter = 2;
        while (MenuCategory::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        MenuCategory::create([
            'slug' => $slug,
            'name' => $data['name'],
            'sort_order' => $data['sort_order'] ?? (MenuCategory::max('sort_order') + 1),
            'is_active' => $data['is_active'] ?? true,
        ]);

        return back()->with('success', 'Đã thêm danh mục lớn mới.');
    }

    public function updateCategory(Request $request, MenuCategory $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $category->update($data);

        return back()->with('success', 'Đã cập nhật danh mục lớn.');
    }

    public function destroyCategory(MenuCategory $category): RedirectResponse
    {
        MenuSection::where('tab_key', $category->slug)->delete();
        $category->delete();

        return back()->with('success', 'Đã xóa danh mục lớn.');
    }

    public function storeSection(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tab_key' => ['required', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:255'],
            'badge_price' => ['nullable', 'string', 'max:60'],
            'column_span' => ['integer', 'in:6,8,12'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        MenuSection::create([
            'tab_key' => $data['tab_key'],
            'title' => $data['title'],
            'badge_price' => $data['badge_price'] ?? null,
            'column_span' => $data['column_span'] ?? 6,
            'sort_order' => $data['sort_order'] ?? (MenuSection::max('sort_order') + 1),
            'is_active' => $data['is_active'] ?? true,
        ]);

        return back()->with('success', 'Đã thêm mục thực đơn mới.');
    }

    public function destroySection(MenuSection $section): RedirectResponse
    {
        $section->delete();

        return back()->with('success', 'Đã xóa mục thực đơn.');
    }

    public function updateSection(Request $request, MenuSection $section): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'badge_price' => ['nullable', 'string', 'max:60'],
            'header_note' => ['nullable', 'string', 'max:120'],
            'side_caption_title' => ['nullable', 'string', 'max:255'],
            'side_caption_text' => ['nullable', 'string', 'max:500'],
            'extra_data' => ['nullable', 'array'],
            'side_image' => ['nullable', 'image', 'max:5120'],
            'is_active' => ['boolean'],
        ]);

        $updateData = [
            'title' => $data['title'],
            'badge_price' => $data['badge_price'] ?? null,
            'header_note' => $data['header_note'] ?? null,
            'side_caption_title' => $data['side_caption_title'] ?? null,
            'side_caption_text' => $data['side_caption_text'] ?? null,
            'is_active' => $data['is_active'] ?? true,
        ];

        if (isset($data['extra_data'])) {
            $updateData['extra_data'] = array_merge($section->extra_data ?? [], $data['extra_data']);
        }

        if ($request->hasFile('side_image')) {
            if ($section->side_image_path && ! str_starts_with($section->side_image_path, 'assets/')) {
                Storage::disk('public')->delete($section->side_image_path);
            }
            $updateData['side_image_path'] = $request->file('side_image')->store('menu', 'public');
        }

        $section->update($updateData);

        return back()->with('success', 'Đã cập nhật mục thực đơn.');
    }

    public function storeGroup(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'menu_section_id' => ['required', 'exists:menu_sections,id'],
            'name' => ['nullable', 'string', 'max:255'],
            'is_vietnamese_style' => ['boolean'],
            'column_position' => ['required', 'in:full,left,right'],
            'sort_order' => ['integer', 'min:0'],
        ]);

        MenuGroup::create($data);

        return back()->with('success', 'Đã thêm nhóm món mới.');
    }

    public function updateGroup(Request $request, MenuGroup $group): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'is_vietnamese_style' => ['boolean'],
            'column_position' => ['required', 'in:full,left,right'],
            'sort_order' => ['integer', 'min:0'],
        ]);

        $group->update($data);

        return back()->with('success', 'Đã cập nhật nhóm món.');
    }

    public function destroyGroup(MenuGroup $group): RedirectResponse
    {
        $group->delete();

        return back()->with('success', 'Đã xóa nhóm món.');
    }

    public function storeItem(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'menu_group_id' => ['required', 'exists:menu_groups,id'],
            'name' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['nullable', 'string', 'max:60'],
            'is_italic_desc' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
            'is_available' => ['boolean'],
        ]);

        MenuItem::create($data);

        return back()->with('success', 'Đã thêm món mới.');
    }

    public function updateItem(Request $request, MenuItem $item): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['nullable', 'string', 'max:60'],
            'is_italic_desc' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
            'is_available' => ['boolean'],
        ]);

        $item->update($data);

        return back()->with('success', 'Đã cập nhật món ăn.');
    }

    public function destroyItem(MenuItem $item): RedirectResponse
    {
        $item->delete();

        return back()->with('success', 'Đã xóa món ăn.');
    }
}
