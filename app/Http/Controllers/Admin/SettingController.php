<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SettingController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Settings/Index', [
            'settings' => SiteSetting::query()->orderBy('group')->orderBy('id')->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'settings' => ['required', 'array'],
            'settings.*.key' => ['required', 'exists:site_settings,key'],
            'settings.*.value' => ['nullable', 'string'],
        ]);

        foreach ($data['settings'] as $row) {
            SiteSetting::where('key', $row['key'])->update([
                'value' => $row['value'] ?? '',
            ]);

            if ($row['key'] === 'phone') {
                $cleanPhone = preg_replace('/[^\d+]/', '', $row['value'] ?? '');
                SiteSetting::where('key', 'phone_href')->update([
                    'value' => $cleanPhone !== '' ? 'tel:' . $cleanPhone : '',
                ]);
            }
        }

        SiteSetting::clearCache();

        return back()->with('success', 'Đã lưu cài đặt và các đường dẫn.');
    }
}

