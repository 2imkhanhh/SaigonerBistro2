<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'restaurant_name', 'value' => 'Saigoner Bistro', 'group' => 'general'],
            ['key' => 'address_street', 'value' => 'Øster Farimagsgade 12', 'group' => 'general'],
            ['key' => 'address_city', 'value' => '2100 – København Ø', 'group' => 'general'],
            ['key' => 'phone', 'value' => '+45 4114 2100', 'group' => 'general'],
            ['key' => 'phone_href', 'value' => 'tel:+4541142100', 'group' => 'general'],
            ['key' => 'email', 'value' => 'contact@saigonerbistro.dk', 'group' => 'general'],
            ['key' => 'kitchen_note', 'value' => 'Køkkenet lukker 21 og søndag 15.00', 'group' => 'general'],
            ['key' => 'footer_tagline', 'value' => 'Autentiske vietnamesiske tapasretter, hovedretter og signaturcocktails ved kartoffelrækkerne i København Ø.', 'group' => 'general'],

            ['key' => 'booking_url', 'value' => 'https://live.tebi.co/ecom/reservations/662376_9d857a9c17abefe701308232e953c8c048909cb44379c7cc7f8ed5cdf0fb355d', 'group' => 'links'],
            ['key' => 'takeaway_url', 'value' => 'https://ws.ditbetalingssystem.dk/takeaway/order/1700002963a49da13542e0726b7bb758,c4ca4238a0b923820dcc509a6f75849b', 'group' => 'links'],
            ['key' => 'instagram_url', 'value' => 'https://www.instagram.com/@saigonerbistro', 'group' => 'links'],
            ['key' => 'facebook_url', 'value' => 'https://www.facebook.com/profile.php?id=61554125473344', 'group' => 'links'],
            ['key' => 'google_maps_url', 'value' => 'https://www.google.com/maps/place/Sàigòner+Bistro/@55.6900826,12.5726586,17z/data=!3m1!4b1!4m16!1m9!4m8!1m0!1m6!1m2!1s0x4652537654a91f49:0x5698a485f201ae26!2sØster+Farimagsgade+12,+2100+København!2m2!1d12.5752335!2d55.6900826!3m5!1s0x4652537654a91f49:0x5698a485f201ae26!8m2!3d55.6900826!4d12.5752335!16s%2Fg%2F11lcq1kf8p?entry=ttu', 'group' => 'links'],
            ['key' => 'google_maps_embed_url', 'value' => 'https://maps.google.com/maps?q=S%C3%A0ig%C3%B2ner%20Bistro,%20%C3%98ster%20Farimagsgade%2012,%202100%20K%C3%B8benhavn&t=&z=16&ie=UTF8&iwloc=&output=embed', 'group' => 'links'],
            ['key' => 'smiley_url', 'value' => 'https://www.findsmiley.dk/Sider/KontrolRapport.aspx?Virk6086461', 'group' => 'links'],
        ];

        foreach ($settings as $item) {
            SiteSetting::updateOrCreate(['key' => $item['key']], $item);
        }

        SiteSetting::clearCache();
    }
}

