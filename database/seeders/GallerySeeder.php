<?php

namespace Database\Seeders;

use App\Models\GalleryItem;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        GalleryItem::query()->delete();

        $items = [
            // Home Bento (7 items)
            [
                'placement' => 'home_bento',
                'title' => 'Tapas Collection',
                'subtitle' => null,
                'caption' => 'Tapas Collection — Udvalg af små retter, forårsruller, wontons og kammusling',
                'image_path' => 'assets/images/dishes/tapas-spread.jpg',
                'alt_text' => 'Tapasbord med vietnamesiske retter og vin',
                'card_size' => 'feature',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'placement' => 'home_bento',
                'title' => 'Phở bò',
                'subtitle' => null,
                'caption' => 'Phở bò — 12 timers simret oksebouillon med friske krydderurter',
                'image_path' => 'assets/images/dishes/pho-bo.jpg',
                'alt_text' => 'Phở bò med friske urter og chili',
                'card_size' => 'portrait',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'placement' => 'home_bento',
                'title' => 'Signatur Cocktails',
                'subtitle' => null,
                'caption' => 'The Kim Chili & Signatur Cocktails — Specialdesignet til vores tapas',
                'image_path' => 'assets/images/dishes/chili-cocktail.jpg',
                'alt_text' => 'Signaturcocktail med chili, agurk og lime',
                'card_size' => 'portrait',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'placement' => 'home_bento',
                'title' => 'Gỏi cuốn',
                'subtitle' => null,
                'caption' => 'Gỏi cuốn — Friske sommerruller med hoisin- og peanutsauce',
                'image_path' => 'assets/images/dishes/summer-rolls.jpg',
                'alt_text' => 'Friske vietnamesiske sommerruller med sesam',
                'card_size' => 'portrait',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'placement' => 'home_bento',
                'title' => 'Cơm sườn',
                'subtitle' => null,
                'caption' => 'Cơm sườn — Marineret svinekød med citrongræs, hvidløg og sesam',
                'image_path' => 'assets/images/dishes/grilled-pork.jpg',
                'alt_text' => 'Grillet marineret svinekød med sesam',
                'card_size' => 'portrait',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'placement' => 'home_bento',
                'title' => 'Hoành thánh',
                'subtitle' => null,
                'caption' => 'Hoành thánh tôm thịt — Sprøde wontons med rejer og svinekød',
                'image_path' => 'assets/images/dishes/crispy-wontons.jpg',
                'alt_text' => 'Sprøde wontons med dip',
                'card_size' => 'portrait',
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'placement' => 'home_bento',
                'title' => 'Sweet Moments',
                'subtitle' => null,
                'caption' => 'Sweet Moments — Vietnamesisk dessert med mango og frisk mynte',
                'image_path' => 'assets/images/dishes/mango-dessert.jpg',
                'alt_text' => 'Vietnamesisk dessert med mango og mynte',
                'card_size' => 'portrait',
                'sort_order' => 7,
                'is_active' => true,
            ],

            // Menu Bento (4 items)
            [
                'placement' => 'menu_bento',
                'title' => 'Coconut Curry',
                'subtitle' => 'Kylling eller tofu i cremet kokoskarry',
                'caption' => 'Cremet kokoskarry med citrongræs, hvidløg og chili',
                'image_path' => 'assets/images/dishes/coconut-curry.jpg',
                'alt_text' => 'Vietnamesisk kokoskarry med chili og koriander',
                'card_size' => 'portrait',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'placement' => 'menu_bento',
                'title' => 'Cocktail Bar',
                'subtitle' => 'Friske smage og krydderier',
                'caption' => 'Friske cocktails fra Saigoner Bistros bar',
                'image_path' => 'assets/images/dishes/blue-cocktails.jpg',
                'alt_text' => 'To friske blå cocktails med mynte',
                'card_size' => 'portrait',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'placement' => 'menu_bento',
                'title' => 'Hygge på Østerbro',
                'subtitle' => 'Øster Farimagsgade 12',
                'caption' => 'Varm og intim bistrostemning på Øster Farimagsgade 12',
                'image_path' => 'assets/images/bistro/dining-sconces.jpg',
                'alt_text' => 'Hyggelige borde med varm belysning og træpaneler',
                'card_size' => 'portrait',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'placement' => 'menu_bento',
                'title' => 'Bao Buns',
                'subtitle' => 'Pork BBQ eller veggie',
                'caption' => 'Bao buns med marineret svinekød',
                'image_path' => 'assets/images/dishes/bao-buns.jpg',
                'alt_text' => 'Dampede bao buns',
                'card_size' => 'portrait',
                'sort_order' => 4,
                'is_active' => true,
            ],

            // Press Photos on Kontakt (2 items)
            [
                'placement' => 'press',
                'title' => 'Køkkenchef Sơn Phạm',
                'subtitle' => null,
                'caption' => 'Køkkenchef Sơn Phạm i køkkenet hos Saigoner Bistro',
                'image_path' => 'assets/images/bistro/chef-kitchen.jpg',
                'alt_text' => 'Kokken Sơn Phạm tilbereder friske råvarer i køkkenet',
                'card_size' => 'portrait',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'placement' => 'press',
                'title' => 'KøbenhavnLIV artikel',
                'subtitle' => null,
                'caption' => 'KøbenhavnLIV artikel om Saigoner Bistro',
                'image_path' => 'assets/images/bistro/press-article.jpg',
                'alt_text' => 'Avisartikel fra KøbenhavnLIV: Ny restaurant lokker med vietnamesisk tapas, men vinder dig med cocktails',
                'card_size' => 'portrait',
                'sort_order' => 2,
                'is_active' => true,
            ],

            // Printed Menu Pages (4 pages from Menu-Saigoner-orginal-white.pdf)
            [
                'placement' => 'menu_printed',
                'title' => 'Menukort — Side 1',
                'subtitle' => 'Velkomst & Drinks',
                'caption' => 'Saigoner Bistro Menukort — Side 1 (Drinks & Velkomst)',
                'image_path' => 'assets/images/menu/menu-page-1.jpg',
                'alt_text' => 'Saigoner Bistro Menukort Side 1',
                'card_size' => 'portrait',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'placement' => 'menu_printed',
                'title' => 'Menukort — Side 2',
                'subtitle' => 'Christmas Menu & Wine Menu',
                'caption' => 'Saigoner Bistro Menukort — Side 2 (Christmas Menu & Wine Menu)',
                'image_path' => 'assets/images/menu/menu-page-2.jpg',
                'alt_text' => 'Saigoner Bistro Menukort Side 2',
                'card_size' => 'portrait',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'placement' => 'menu_printed',
                'title' => 'Menukort — Side 3',
                'subtitle' => 'Cocktail Menu & Tapas Menu',
                'caption' => 'Saigoner Bistro Menukort — Side 3 (Cocktail Menu & Tapas Menu)',
                'image_path' => 'assets/images/menu/menu-page-3.jpg',
                'alt_text' => 'Saigoner Bistro Menukort Side 3',
                'card_size' => 'portrait',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'placement' => 'menu_printed',
                'title' => 'Menukort — Side 4',
                'subtitle' => 'À la Carte & Dessert',
                'caption' => 'Saigoner Bistro Menukort — Side 4 (À la Carte & Dessert)',
                'image_path' => 'assets/images/menu/menu-page-4.jpg',
                'alt_text' => 'Saigoner Bistro Menukort Side 4',
                'card_size' => 'portrait',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            GalleryItem::create($item);
        }
    }
}

