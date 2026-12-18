<?php

namespace Database\Seeders;

use App\Models\OpeningHour;
use Illuminate\Database\Seeder;

class OpeningHourSeeder extends Seeder
{
    public function run(): void
    {
        OpeningHour::query()->delete();

        $hours = [
            ['day_label' => 'Mandag', 'hours_text' => 'lukket', 'is_closed' => true, 'group_label' => 'Mandag', 'group_hours_text' => 'lukket', 'show_in_summary' => true, 'sort_order' => 1],
            ['day_label' => 'Tirsdag', 'hours_text' => '17:00 - 21:30', 'is_closed' => false, 'group_label' => 'Tirsdag - Torsdag', 'group_hours_text' => '17:00 - 21:30', 'show_in_summary' => true, 'sort_order' => 2],
            ['day_label' => 'Onsdag', 'hours_text' => '17:00 - 21:30', 'is_closed' => false, 'group_label' => null, 'group_hours_text' => null, 'show_in_summary' => false, 'sort_order' => 3],
            ['day_label' => 'Torsdag', 'hours_text' => '17:00 - 21:30', 'is_closed' => false, 'group_label' => null, 'group_hours_text' => null, 'show_in_summary' => false, 'sort_order' => 4],
            ['day_label' => 'Fredag', 'hours_text' => '17:00 - 23:00', 'is_closed' => false, 'group_label' => 'Fredag - Lørdag', 'group_hours_text' => '17:00 - 23:00', 'show_in_summary' => true, 'sort_order' => 5],
            ['day_label' => 'Lørdag', 'hours_text' => '17:00 - 23:00', 'is_closed' => false, 'group_label' => null, 'group_hours_text' => null, 'show_in_summary' => false, 'sort_order' => 6],
            ['day_label' => 'Søndag', 'hours_text' => '12:00 - 15:30', 'is_closed' => false, 'group_label' => 'Søndag', 'group_hours_text' => '12:00 - 15:30', 'show_in_summary' => true, 'sort_order' => 7],
        ];

        foreach ($hours as $row) {
            OpeningHour::create($row);
        }
    }
}

