<?php

namespace Database\Seeders;

use App\Models\Review;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        Review::query()->delete();

        $reviews = [
            [
                'author_name' => 'Martin',
                'avatar_initials' => 'M',
                'source' => 'Dinnerbooking',
                'rating' => 5,
                'content' => '“Dejligt besøg med især rigtig god og levende betjening. Lækre forretter og god hovedret. Alt i alt en fin oplevelse og helt sikkert anbefalelsesværdig”',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'author_name' => 'André Bentsen',
                'avatar_initials' => 'AB',
                'source' => 'ØsterbroLIV · KøbenhavnLIV',
                'rating' => 5,
                'content' => '“Du kan godt gøre dig klar til at blive forført af Vietnam, én lille bid ad gangen. Suppen alene har simret i 12 timer, inden du får den serveret med et smil, men det er Sàigòners cocktails, der sender dig ned af Ho Chi Min stien.”',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'author_name' => 'Sofie & Kasper',
                'avatar_initials' => 'S',
                'source' => 'Dinnerbooking',
                'rating' => 5,
                'content' => '“Fantastisk stemning ved kartoffelrækkerne! Vi delte Tasting Menu med grillet kammusling, sprøde forårsruller og cremet kokoskarry – og signaturcocktailsene sad lige i skabet. Vi kommer helt sikkert igen.”',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'author_name' => 'Henrik',
                'avatar_initials' => 'H',
                'source' => 'Google Anmeldelse',
                'rating' => 5,
                'content' => '“Autentisk vietnamesisk smag i rolige, hyggelige rammer. Deres Phở bò har en utrolig dybde i bouillonen, og personalet får én til at føle sig helt hjemme fra første øjeblik.”',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($reviews as $review) {
            Review::create($review);
        }
    }
}

