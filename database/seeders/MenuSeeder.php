<?php

namespace Database\Seeders;

use App\Models\MenuGroup;
use App\Models\MenuItem;
use App\Models\MenuSection;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        MenuItem::query()->delete();
        MenuGroup::query()->delete();
        MenuSection::query()->delete();

        // 1. DRINKS (PDF Page 1)
        $drinks = MenuSection::create([
            'tab_key' => 'drinks',
            'title' => 'Drinks',
            'column_span' => 12,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->seedGroup($drinks, 'Soft Drinks', false, 'left', 1, [
            ['name' => 'Still water', 'price' => '20,-'],
            ['name' => 'Sparkling water', 'price' => '35,-'],
            ['name' => 'Coca Cola', 'price' => '40,-'],
            ['name' => 'Cola Zero', 'price' => '40,-'],
            ['name' => 'Elderflower soda', 'price' => '40,-'],
        ]);

        $this->seedGroup($drinks, 'Beers', false, 'left', 2, [
            ['name' => 'Five Tap Bryghus Draft Beer 40 cl.', 'description' => 'IPA - Classic - Pilsner', 'price' => '65,-'],
            ['name' => 'Saigon Beer - 33cl - bottle', 'price' => '59,-'],
            ['name' => 'Non alcoholic beer - bottle', 'price' => '50,-'],
        ]);

        $this->seedGroup($drinks, 'Warm Drinks', false, 'right', 3, [
            ['name' => 'TEA', 'description' => 'Green Oolong tea, Jasmin tea or Lotus tea', 'price' => '45,-'],
            ['name' => 'Coffee black', 'price' => '40,-'],
            ['name' => 'Vietnamese Drip Coffee', 'price' => '55,-'],
            ['name' => 'Vietnamese Ice Drip Coffee', 'price' => '55,-'],
        ]);

        // 2. CHRISTMAS MENU (PDF Page 2)
        $christmas = MenuSection::create([
            'tab_key' => 'tasting',
            'title' => 'Christmas Menu',
            'badge_price' => '550,-',
            'column_span' => 6,
            'extra_data' => [
                'wine_pairing' => [
                    'title' => 'WINE MENU PAIRING',
                    'options' => [
                        ['label' => '3 glass', 'price' => '295,-'],
                        ['label' => '4 glass', 'price' => '375,-'],
                    ],
                ],
            ],
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $this->seedGroup($christmas, 'Appetizer', false, 'full', 1, [
            ['name' => 'Grilled scallop', 'description' => 'Grilled scallop with peanutbutter, springonions and chilli salsa'],
        ]);

        $this->seedGroup($christmas, 'Snack-Plate', false, 'full', 2, [
            ['name' => 'Chả giò', 'description' => 'Crispy spring rolls with sweet potato, glass noodle and black mushroom'],
            ['name' => 'Bò lá lốt', 'description' => 'Grilled lemongrass beef with betel leaf'],
            ['name' => 'Hoành thánh gà', 'description' => 'Crispy wontons with chicken, soy and oyster sauce.'],
            ['name' => 'Gỏi ngũ sắc', 'description' => 'Five-color salad with marinated shrimp'],
        ]);

        $this->seedGroup($christmas, 'Main Course', false, 'full', 3, [
            ['name' => 'Vịt sốt cam', 'description' => 'Tender duck served with sweet and tangy orange sauce.'],
        ]);

        $this->seedGroup($christmas, 'Sweet Moments', false, 'full', 4, [
            ['name' => null, 'description' => 'Dark chocolate mousse topped with chocolate shavings and freeze-dried raspberry.', 'is_italic_desc' => true],
        ]);

        // 3. TAPAS MENU (PDF Page 3)
        $tapas = MenuSection::create([
            'tab_key' => 'tasting',
            'title' => 'Tapas Menu',
            'badge_price' => '335,-',
            'column_span' => 6,
            'extra_data' => [
                'bottom_image' => [
                    'path' => 'assets/images/dishes/bao-buns.jpg',
                    'alt' => 'Bao buns med marineret svinekød og koriander',
                ],
            ],
            'sort_order' => 3,
            'is_active' => true,
        ]);

        $this->seedGroup($tapas, 'Starter', false, 'full', 1, [
            ['name' => 'Bao sandwich with pork BBQ, kimchi and sesame sauce', 'description' => null],
        ]);

        $this->seedGroup($tapas, 'Snack-Plate', false, 'full', 2, [
            ['name' => 'Grilled lemongrass beef with betel leaf.', 'description' => null],
            ['name' => 'Spring rolls with sweet potato, glass noodle and black mushroom.', 'description' => null],
            ['name' => 'Crispy wonton with chicken', 'description' => null],
        ]);

        $this->seedGroup($tapas, 'Mixed Salad', false, 'full', 3, [
            ['name' => null, 'description' => 'Cabbage, carrot, herbs and rice noodles - fishsauce dressing'],
        ]);

        $this->seedGroup($tapas, 'Chicken in coconut curry', false, 'full', 4, [
            ['name' => null, 'description' => 'Chicken breast supreme in creamy coconut-curry, lemongrass, garlic & chilli.'],
        ]);

        // 4. À LA CARTE — APPETIZERS (PDF Page 4)
        $alacarteApp = MenuSection::create([
            'tab_key' => 'alacarte',
            'title' => 'À la Carte — Appetizers',
            'column_span' => 6,
            'sort_order' => 6,
            'is_active' => true,
        ]);

        $this->seedGroup($alacarteApp, null, false, 'full', 1, [
            ['name' => 'Bao buns - 2 stk', 'description' => 'With marinated pork, sesame and kimchi.', 'price' => '75 kr'],
            ['name' => 'Bao buns veggie - 2 stk', 'description' => 'Avocado, crispy vietnamese salad & sesame sauce.', 'price' => '75 kr'],
            ['name' => 'Wok fried broccoli', 'description' => 'With oyster sauce and garlic.', 'price' => '65 kr'],
            ['name' => 'Crispy spring rolls - 3 pcs', 'description' => 'Pork, taro, carrot, glass noodle and wood-ear mushroom.', 'price' => '75 kr'],
            ['name' => 'Crispy wontons - 4 pcs', 'description' => 'With chicken, soya and oyster sauce.', 'price' => '75 kr'],
            ['name' => 'Sweet wings - 5 pcs', 'description' => 'Chicken wings with sweet & caramel fish sauce.', 'price' => '75 kr'],
            ['name' => 'Spicy shrimp salad', 'description' => 'Five-color salad with spicy shrimp', 'price' => '95 kr'],
            ['name' => 'Mixed salad', 'description' => 'Cabbage, carrot, herbs and rice noodles - fishsauce dressing', 'price' => '75 kr'],
            ['name' => 'Fried Tofu sticks - 3 stk', 'description' => 'With rice noodle and goma sesame sauce.', 'price' => '65 kr'],
        ]);

        // 5. À LA CARTE — MAIN COURSES & DESSERT (PDF Page 4)
        $alacarteMain = MenuSection::create([
            'tab_key' => 'alacarte',
            'title' => 'À la Carte — Main Courses & Dessert',
            'column_span' => 6,
            'sort_order' => 7,
            'is_active' => true,
        ]);

        $this->seedGroup($alacarteMain, 'Main Courses', false, 'full', 1, [
            ['name' => 'Phở bò', 'description' => 'Slow-cooked beef broth with star anise, cinnamon, and ginger, served with thinly sliced beef and fresh herbs.', 'price' => '175 kr'],
            ['name' => 'Vịt sốt cam', 'description' => 'Tender duck served with sweet and tangy orange sauce. Served with coconut rice', 'price' => '185 kr'],
            ['name' => 'Gà cà ri', 'description' => 'Chicken breast supreme in creamy coconut-curry, lemongrass, garlic & chilli. (Tofu option available)', 'price' => '175 kr'],
            ['name' => 'Tôm cà ri', 'description' => 'Shrimps in creamy coconut-curry, lemongrass, garlic & chilli.', 'price' => '195 kr'],
            ['name' => 'Bún thịt nướng', 'description' => 'Vermicelli noodle salad with pork, cabbage, carrot, herbs & salad (Tofu option available)', 'price' => '175 kr'],
            ['name' => 'Bò lá lốt', 'description' => 'Grilled lemongrass beef with betel leaf. Served with rice noodles.', 'price' => '135 kr'],
        ]);

        $this->seedGroup($alacarteMain, 'Dessert', false, 'full', 2, [
            ['name' => 'Sweet Moments', 'description' => 'Dark chocolate mousse topped with chocolate shavings and freeze-dried raspberry.', 'price' => '65 kr'],
        ]);

        // 6. COCKTAIL MENU (PDF Page 3)
        $cocktails = MenuSection::create([
            'tab_key' => 'cocktails',
            'title' => 'Cocktail Menu',
            'column_span' => 8,
            'side_image_path' => 'assets/images/dishes/lychee-cocktail.jpg',
            'side_image_position' => 'right',
            'side_caption_title' => 'Specialdesignet til vores tapas',
            'side_caption_text' => 'Friske asiatiske noter af litchi, kumquat, citrongræs og chili.',
            'sort_order' => 5,
            'is_active' => true,
        ]);

        $this->seedGroup($cocktails, 'Classic Cocktails', false, 'left', 1, [
            ['name' => 'Gin & Tonic', 'price' => '110,-'],
            ['name' => 'Mojito', 'price' => '115,-'],
            ['name' => 'Aperol Spritz', 'price' => '115,-'],
        ]);

        $this->seedGroup($cocktails, 'Signature Cocktails', false, 'right', 2, [
            ['name' => 'The Sàigòner', 'description' => 'White rum, coconut, blue curacao, lime, chilli, lemongrass & sparkling water', 'price' => '115,-'],
            ['name' => 'Lit-My-Chi', 'description' => 'Smokey Whisky, lychee, lemon, Angostura, ginger ale', 'price' => '125,-'],
            ['name' => 'The Kim Chili', 'description' => 'Gin, cucumber, lime, egg white, sweet & salty chili rim', 'price' => '115,-'],
            ['name' => 'White Rose', 'description' => 'Vodka, condensed milk, rose syrup & lime', 'price' => '115,-'],
            ['name' => 'Mangito', 'description' => 'Dark rum, mango, fresh mint, lime, sugar, sparkling water', 'price' => '115,-'],
            ['name' => 'Fresh and young', 'description' => 'Gin, watermelon, velvet falernum, mint, lime and sparkling water', 'price' => '115,-'],
            ['name' => 'The C-Vitamin Boost', 'description' => 'Rum, egg whites, lime, kumquat syrup, coconut, limoncello, sparkling wine', 'price' => '125,-'],
        ]);

        $this->seedGroup($cocktails, 'Non-Alcoholic Cocktails', false, 'left', 3, [
            ['name' => 'Passionate Sàigòner', 'description' => 'Passionfruit, lime, grape tonic, sparkling water', 'price' => '75,-'],
            ['name' => 'Lemonade with a Twist', 'description' => 'Lime, sugar syrup, kaffir leafs, chili, lemongrass - choose sparkling or still water', 'price' => '60,-'],
            ['name' => 'Just Call Me …', 'description' => 'Non alcoholic spiced rum, elderflower syrup, lemon, ginger ale', 'price' => '85,-'],
        ]);

        // 7. WINE MENU (PDF Page 2)
        $wine = MenuSection::create([
            'tab_key' => 'wine',
            'title' => 'Wine Menu',
            'header_note' => null,
            'column_span' => 8,
            'side_image_path' => 'assets/images/bistro/dining-evening.jpg',
            'side_image_position' => 'left',
            'side_caption_title' => 'Udvalgte vine',
            'side_caption_text' => 'Priser er angivet som Glas / Flaske.',
            'sort_order' => 4,
            'is_active' => true,
        ]);

        $this->seedGroup($wine, 'Bubbles', false, 'left', 1, [
            ['name' => 'Prosecco Terra Serena, Extra Dry', 'price' => '95 / 350,-'],
            ['name' => 'Cava Brut Rosé Vega Medien', 'price' => '375,-'],
            ['name' => 'Cremant de Limoux', 'price' => '395,-'],
            ['name' => 'Champagne Roche Premier Cru', 'price' => '695,-'],
        ]);

        $this->seedGroup($wine, 'Rosé', false, 'left', 2, [
            ['name' => 'Ch. Roubine, “R”, Provence', 'price' => '115 / 450,-'],
        ]);

        $this->seedGroup($wine, 'White Wine', false, 'right', 3, [
            ['name' => 'Sauvignon blanc - NZ.', 'price' => '90 / 325,-'],
            ['name' => 'Riesling, Trocken - DE.', 'price' => '95 / 350,-'],
            ['name' => 'Chardonnay, Lynx - USA', 'price' => '105 / 395,-'],
            ['name' => 'Sancerre, Domaine Leschaumes - FR.', 'price' => '125 / 495,-'],
            ['name' => 'Grüner Veltliner, Domäne Wachau - AU.', 'price' => '525,-'],
            ['name' => 'Pouilly Fume, Domaine Leschaumes - FR.', 'price' => '495,-'],
            ['name' => 'Chablis, Fourrey, 1. Cru - FR.', 'price' => '650,-'],
        ]);

        $this->seedGroup($wine, 'Red Wine', false, 'right', 4, [
            ['name' => 'Pinot Noir, Les Peyrautins - FR.', 'price' => '95 / 355,-'],
            ['name' => 'Barbera d. Asti, Piemonte, ITA.', 'price' => '110 / 425,-'],
            ['name' => 'Zinfandel, Backwoods, USA.', 'price' => '115 / 450,-'],
            ['name' => 'Pinot Noir, Lynx, USA.', 'price' => '395,-'],
            ['name' => 'Ch.du Pape, Bosquet des Papes - FR.', 'price' => '695,-'],
            ['name' => 'Gevrey-Chambertin, Chansson - FR.', 'price' => '895,-'],
        ]);

        $this->seedGroup($wine, 'Sweet Wine', false, 'left', 5, [
            ['name' => 'Banyuls “Robert Pages” FR.', 'price' => '95 / 495,-'],
        ]);
    }

    private function seedGroup(MenuSection $section, ?string $name, bool $isVn, string $column, int $order, array $items): void
    {
        $group = $section->groups()->create([
            'name' => $name,
            'is_vietnamese_style' => $isVn,
            'column_position' => $column,
            'sort_order' => $order,
        ]);

        foreach ($items as $idx => $item) {
            $group->items()->create([
                'name' => $item['name'] ?? null,
                'description' => $item['description'] ?? null,
                'price' => $item['price'] ?? null,
                'is_italic_desc' => $item['is_italic_desc'] ?? false,
                'sort_order' => $idx + 1,
                'is_available' => true,
            ]);
        }
    }
}
