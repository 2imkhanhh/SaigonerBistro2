<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OpeningHour;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OpeningHourController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('OpeningHours/Index', [
            'hours' => OpeningHour::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'hours' => ['required', 'array'],
            'hours.*.id' => ['required', 'exists:opening_hours,id'],
            'hours.*.day_label' => ['required', 'string', 'max:60'],
            'hours.*.hours_text' => ['nullable', 'string', 'max:60'],
            'hours.*.is_closed' => ['boolean'],
        ]);

        $rows = $data['hours'];
        $total = count($rows);
        $i = 0;

        while ($i < $total) {
            $isClosed = (bool) ($rows[$i]['is_closed'] ?? false);
            $hoursText = $isClosed ? 'lukket' : trim((string) ($rows[$i]['hours_text'] ?? ''));

            $j = $i;
            while ($j + 1 < $total) {
                $nextClosed = (bool) ($rows[$j + 1]['is_closed'] ?? false);
                $nextHours = $nextClosed ? 'lukket' : trim((string) ($rows[$j + 1]['hours_text'] ?? ''));

                if ($nextClosed === $isClosed && $nextHours === $hoursText) {
                    $j++;
                } else {
                    break;
                }
            }

            $groupLabel = $j > $i
                ? $rows[$i]['day_label'] . ' - ' . $rows[$j]['day_label']
                : $rows[$i]['day_label'];

            for ($k = $i; $k <= $j; $k++) {
                $kClosed = (bool) ($rows[$k]['is_closed'] ?? false);
                $kHours = $kClosed ? 'lukket' : trim((string) ($rows[$k]['hours_text'] ?? ''));

                OpeningHour::where('id', $rows[$k]['id'])->update([
                    'day_label' => $rows[$k]['day_label'],
                    'hours_text' => $kHours,
                    'is_closed' => $kClosed,
                    'group_label' => $k === $i ? $groupLabel : null,
                    'group_hours_text' => $k === $i ? $kHours : null,
                    'show_in_summary' => $k === $i,
                ]);
            }

            $i = $j + 1;
        }

        return back()->with('success', 'Đã cập nhật giờ mở cửa và tự động đồng bộ Footer / Take Away.');
    }
}
