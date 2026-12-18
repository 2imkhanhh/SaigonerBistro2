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

        // 1. TASTING MENU
        $tasting = MenuSection::create([
            'tab_key' => 'tasting',
            'title' => 'Tasting Menu',
            'badge_price' => '495,-',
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
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->seedGroup($tasting, 'Appetizer', false, 'full', 1, [
            ['name' => 'Grilled scallop', 'description' => 'Grilled scallop with peanutbutter, springonions and chilli salsa'],
        ]);

        $this->seedGroup($tasting, 'Snack-Plate', false, 'full', 2, [
            ['name' => 'Chả giò', 'description' => 'Crispy spring rolls with sweet potato, glass noodle and black mushroom'],
            ['name' => 'Hoành thánh tôm thịt', 'description' => 'Crispy wontons with shrimp, pork, garlic, soya and oyster sauce'],
            ['name' => 'Gỏi cuốn', 'description' => 'Summer roll with avocado, tofu, rice noodle. Dipping with hoisin sauce and peanut butter'],
            ['name' => 'Gỏi đu đủ', 'description' => 'Spicy shrimps with papaya, carrots, vietnamese herbs and fishsauce dressing'],
        ]);

        $this->seedGroup($tasting, 'Main Course', false, 'full', 3, [
            ['name' => 'Gà cà ri', 'description' => 'Chicken breast supreme in creamy coconut-curry, lemongrass, garlic & chilli.'],
            ['name' => 'Cơm dừa', 'description' => 'Rustic coconut rice with spring onions and a touch of Vietnamese seasoning'],
        ]);

        $this->seedGroup($tasting, 'Sweet Moments', false, 'full', 4, [
            ['name' => null, 'description' => 'Vietnamese-style panacotta with strawberry jams', 'is_italic_desc' => true],
        ]);

        // 2. TAPAS MENU
        $tapas = MenuSection::create([
            'tab_key' => 'tasting',
            'title' => 'Tapas Menu',
            'badge_price' => '275,-',
            'column_span' => 6,
            'extra_data' => [
                'bottom_image' => [
                    'path' => 'assets/images/dishes/bao-buns.jpg',
                    'alt' => 'Bao buns med marineret svinekød og koriander',
                ],
            ],
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $this->seedGroup($tapas, 'Starter', false, 'full', 1, [
            ['name' => 'Bao sandwich with pork BBQ', 'description' => null],
        ]);

        $this->seedGroup($tapas, 'Snack-Plate', false, 'full', 2, [
            ['name' => 'Summer-roll', 'description' => 'Summer-roll with avocado, cucumber, herbs and rice noodles.'],
            ['name' => 'Spring rolls', 'description' => 'Spring rolls with sweet potato, glass noodle and black mushroom.'],
            ['name' => 'Crispy wonton', 'description' => 'Crispy wonton with shrimp and pork'],
        ]);

        $this->seedGroup($tapas, 'Mixed Salad', false, 'full', 3, [
            ['name' => null, 'description' => 'Cabbage, carrot, herbs and rice noodles - fishsauce dressing'],
        ]);

        $this->seedGroup($tapas, 'Phở bò', true, 'full', 4, [
            ['name' => null, 'description' => 'Slow-cooked beef broth with star anise, cinnamon, and ginger, served with thinly sliced beef and fresh herbs.'],
        ]);

        // 3. À LA CARTE — APPETIZERS
        $alacarteApp = MenuSection::create([
            'tab_key' => 'alacarte',
            'title' => 'À la Carte — Appetizers',
            'column_span' => 6,
            'sort_order' => 3,
            'is_active' => true,
        ]);

        $this->seedGroup($alacarteApp, null, false, 'full', 1, [
            ['name' => 'Summer rolls - 2 pcs', 'description' => 'Avocado, tofu, salad, mint & cucumber.', 'price' => '75 kr'],
            ['name' => 'Bao buns - 2 stk', 'description' => 'With marinated pork and kimchi.', 'price' => '75 kr'],
            ['name' => 'Bao buns veggie - 2 stk', 'description' => 'Avocado, crispy vietnamese salad & sesame sauce.', 'price' => '75 kr'],
            ['name' => 'Wok fried broccoli', 'description' => 'With oyster sauce and garlic.', 'price' => '65 kr'],
            ['name' => 'Crispy spring rolls - 4 pcs', 'description' => 'Sweet potato, carrot, glass noodle and wood-ear mushroom.', 'price' => '75 kr'],
            ['name' => 'Crispy wontons - 4 pcs', 'description' => 'With shrimps, pork, soya and oyster sauce.', 'price' => '75 kr'],
            ['name' => 'Sweet wings - 5 pcs', 'description' => 'Chicken wings with sweet & caramel fish sauce.', 'price' => '75 kr'],
            ['name' => 'Spicy shrimps - 2 stk', 'description' => 'With papaya, carrots, vietnamese herbs and fishsauce dressing', 'price' => '75 kr'],
            ['name' => 'Fried Tofu sticks - 3 stk', 'description' => 'With rice noodle and goma sesame sauce.', 'price' => '65 kr'],
        ]);

        // 4. À LA CARTE — MAIN COURSES & DESSERT
        $alacarteMain = MenuSection::create([
            'tab_key' => 'alacarte',
            'title' => 'À la Carte — Main Courses & Dessert',
            'column_span' => 6,
            'sort_order' => 4,
            'is_active' => true,
        ]);

        $this->seedGroup($alacarteMain, 'Main Courses', false, 'full', 1, [
            ['name' => 'Phở bò', 'description' => 'Slow-cooked beef broth with star anise, cinnamon, and ginger, served with thinly sliced beef and fresh herbs.', 'price' => '175 kr'],
            ['name' => 'Cơm sườn', 'description' => 'Marinated pork with lemongrass, garlic, soya, & oyster sauce.', 'price' => '175 kr'],
            ['name' => 'Chicken in coconut curry', 'description' => 'Creamy coconut-curry, lemongrass, garlic & chilli.', 'price' => '175 kr'],
            ['name' => 'Tofu in coconut curry', 'description' => 'Creamy coconut-curry, lemongrass, garlic & chilli.', 'price' => '175 kr'],
            ['name' => 'Vermicelli noodle salad', 'description' => 'With pork sticks, cabbage, carrot, herbs & bean sprouts. Veggie option available.', 'price' => '175 kr'],
            ['name' => 'Giant shrimps in wok', 'description' => 'Served with vegetables & passionfruit sauce', 'price' => '210 kr'],
        ]);

        $this->seedGroup($alacarteMain, 'Dessert', false, 'full', 2, [
            ['name' => 'Fried rice balls with sesame and custard with fried pineapple', 'description' => null, 'price' => '55 kr'],
            ['name' => 'Seasonal dessert', 'description' => null, 'price' => '75 kr'],
        ]);

        // 5. COCKTAIL MENU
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

        $this->seedGroup($cocktails, 'Non-Alcoholic', false, 'left', 2, [
            ['name' => 'Passionate Saigoneer', 'description' => 'Passionfruit syrup, lime, grape tonic, sparkling water', 'price' => '75,-'],
            ['name' => 'Fresh & Young', 'description' => 'Watermelon syrup, lime, mint, sparkling water', 'price' => '75,-'],
            ['name' => 'Lemonade with a Twist', 'description' => 'Lime, sugar syrup, kefir leafs, chili, lemongrass - choose sparkling or still water', 'price' => '60,-'],
            ['name' => 'Just Call Me', 'description' => 'Non alcoholic spiced rum, elderflower syrup, lemon, ginger ale', 'price' => '85,-'],
        ]);

        $this->seedGroup($cocktails, 'Signature Cocktails', false, 'right', 3, [
            ['name' => 'The Saigoneer', 'description' => 'Rum, coconut, lime, grenadine, sparkling water', 'price' => '115,-'],
            ['name' => 'Lit-My-Chi', 'description' => 'Smokey Whiskey, lychee, lemon, Angostura, ginger ale', 'price' => '125,-'],
            ['name' => 'The Kim Chili', 'description' => 'Gin, cucumber, lime, egg white, sweet & salty chili rim', 'price' => '115,-'],
            ['name' => 'Red Ocean sour', 'description' => 'Vodka, Cherry syrup, lime & thyme foam', 'price' => '125,-'],
            ['name' => 'White Rose', 'description' => 'Rum, condensed milk, rose water, lemon, sp. water, cinnamon', 'price' => '115,-'],
            ['name' => 'Mangito', 'description' => 'Dark rum, mango, fresh mint, lime, sugar, sparkling water', 'price' => '115,-'],
            ['name' => 'The C-Vitamin Boost', 'description' => 'Rum, egg whites, lime, kumquat syrup, coconut, limoncello, Prosecco', 'price' => '125,-'],
            ['name' => 'Spice Me Up', 'description' => 'Tequila, lime, chili, mango, triple sec', 'price' => '125,-'],
            ['name' => 'Quat after Kum', 'description' => 'Vodka, lychee syrup, kumquat, lime, egg white & sparkling wine', 'price' => '125,-'],
        ]);

        // 6. WINE MENU
        $wine = MenuSection::create([
            'tab_key' => 'wine',
            'title' => 'Wine Menu',
            'header_note' => 'Glas / Flaske',
            'column_span' => 8,
            'side_image_path' => 'assets/images/bistro/dining-evening.jpg',
            'side_image_position' => 'left',
            'side_caption_title' => 'Udvalgte vine',
            'side_caption_text' => 'Priser er angivet som Glas / Flaske.',
            'sort_order' => 6,
            'is_active' => true,
        ]);

        $this->seedGroup($wine, 'Bubbles', false, 'left', 1, [
            ['name' => 'Bedel Champagne, Br. Selection', 'price' => '125 / 595,-'],
            ['name' => 'Michel Gonet Champagne', 'price' => '795,-'],
            ['name' => 'Prosecco Terra Serena, Extra Dry', 'price' => '105 / 395,-'],
            ['name' => 'Cava Dibon, Rosé', 'price' => '375,-'],
            ['name' => 'Cremant de Limoux', 'price' => '395,-'],
        ]);

        $this->seedGroup($wine, 'Rosé', false, 'left', 2, [
            ['name' => 'Ch. Roubine, “R”, Provence', 'price' => '105 / 490,-'],
        ]);

        $this->seedGroup($wine, 'Sweet Wine', false, 'left', 3, [
            ['name' => 'Banyuls “Robert Pages” FR.', 'price' => '95 / 495,-'],
        ]);

        $this->seedGroup($wine, 'White Wine', false, 'right', 4, [
            ['name' => 'La cour des Dames, Blanc - FR.', 'price' => '90 / 325,-'],
            ['name' => 'Riesling, Thanisch - DE.', 'price' => '100 / 375,-'],
            ['name' => 'Chardonnay, Indigo Eyes - USA', 'price' => '105 / 395,-'],
            ['name' => 'Sancerre, Langlois-Chateau - FR.', 'price' => '120 / 550,-'],
            ['name' => 'Riesling, Alsace, Paul Blanck - FR.', 'price' => '435,-'],
            ['name' => 'Pouilly Fume, Langlois-Chateau - FR.', 'price' => '495,-'],
            ['name' => 'Chablis, Fourchaumes, 1. Cru, - FR.', 'price' => '850,-'],
        ]);

        $this->seedGroup($wine, 'Red Wine', false, 'right', 5, [
            ['name' => 'La cour, Pinot Noir - FR.', 'price' => '100 / 375,-'],
            ['name' => 'Barbera d. Asti, Piemonte, ITA.', 'price' => '110 / 425,-'],
            ['name' => 'Indigo Eyes, Zinfandel, USA.', 'price' => '115 / 450,-'],
            ['name' => 'Indigo Eyes, Pinot Noir, USA.', 'price' => '395,-'],
            ['name' => 'Ch.du Pape, Bosquet des Papes - FR.', 'price' => '695,-'],
            ['name' => 'Gevrey-Chambertin, Chansson - FR.', 'price' => '895,-'],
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

