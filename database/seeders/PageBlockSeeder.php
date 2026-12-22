<?php

namespace Database\Seeders;

use App\Models\PageBlock;
use Illuminate\Database\Seeder;

class PageBlockSeeder extends Seeder
{
    public function run(): void
    {
        $blocks = [
            // HOME
            [
                'page_slug' => 'home',
                'block_key' => 'seo',
                'title' => 'Saigoner Bistro - Vietnamesisk Fine Dining & Tapas i København Ø',
                'subtitle' => 'Oplev Saigons farverige smage i hjertet af København. Vietnamesiske tapasretter, autentiske hovedretter og signaturcocktails på Øster Farimagsgade 12.',
            ],
            [
                'page_slug' => 'home',
                'block_key' => 'hero',
                'title' => 'Oplev <span class="text-gold">Saigons</span> farverige smage i hjertet af København',
                'subtitle' => 'Besøg Københavns nye vietnamesiske restaurant og gå på opdagelse i vores udvalg af tapasretter, der er nøje udvalgt og tilberedt efter traditionelle opskrifter der emmer af autentiske smage, som var du i på besøg i Saigons gastromiske hjemmekøkkener.',
                'image_path' => 'assets/images/bistro/dining-evening.jpg',
                'meta' => [
                    'spotlight_image' => 'assets/images/dishes/grilled-scallop.jpg',
                    'spotlight_items' => [
                        ['name' => 'Christmas Menu', 'price' => '550,-'],
                        ['name' => 'Tapas Menu', 'price' => '335,-'],
                    ],
                ],
            ],
            [
                'page_slug' => 'home',
                'block_key' => 'om_os',
                'title' => 'Vores passion, familie og hjem - En rejse til Saigon og tilbage igen',
                'body' => "Mit navn er Bao og efter 6 år som kok i Danmark har jeg kastet mig ud i dette nye eventyr, som jeg glæder mig til at dele med dig. Jeg er opvokset i Saigon og har gennem mange år udviklet min passion for traditionelle vietnamesiske smagsoplevelser, som jeg ønsker at kombinere og nytænke i et nordisk kontekst. Jeg begejstret for at tage dig med på denne rejse og byde dig velkommen i vores nye restaurant, som jeg ikke kun betragter som et spisested - men som mit eget hjem, hvor vores lille “familie” - som er teamet og sjælen bag Saigoner Bistro - vil tage i mod dig med hjertevarme og smil.\n\nJeg håber, at du vil nyde denne kulinariske rejse, hvor hvert måltid fortæller en historie om kærlighed til det autentiske vietnamesiske køkken. Trods den rolige og minimalistiske tilgang i min madlavning sigter jeg mod at skabe en oplevelse, der føles mere som en eksplosion af smagsnuancer, som du ikke møder i hverdagen.\n\nJeg byder dig af hjertet indenfor og tage med på denne rejse med mig og hele vores team. Vi vil bestræbe os på at få dig til at føle dig hjemme, afslappet og ekstrem veltilpas. Vi sætter pris på ros og ris og din tilfredshed betyder mere end bare endnu en kunde - men snarere en integreret del af vores udvidede familie.",
                'image_path' => 'assets/images/bistro/dining-daylight.jpg',
            ],
            [
                'page_slug' => 'home',
                'block_key' => 'chef_quote',
                'title' => 'Køkkenchef, Son Pham',
                'body' => 'Det betyder noget for mig og for smagen, at vi tillader mad at tage den tid det tager for at opnå den helt autentiske smag,',
                'image_path' => 'assets/images/bistro/chef-bar.jpg',
            ],
            [
                'page_slug' => 'home',
                'block_key' => 'saigoner_values',
                'title' => 'En Saigoner helt ind til hjertet!',
                'meta' => [
                    'items' => [
                        ['num' => '01', 'title' => 'Entusiastiske og glade', 'desc' => 'Saigon-folk er kendt for deres entusiasme og glæde. De er altid klar til at hjælpe og byde gæster velkommen i deres liv. Dette afspejles i deres smil og venlighed.'],
                        ['num' => '02', 'title' => 'Kreativt sind', 'desc' => 'Med en blanding af tradition og innovation har folk fra Saigon ofte en kreativ tilgang til mange områder, fra gadekunst til madlavning og mode. De stræber altid efter at fremme udvikling og innovation.'],
                        ['num' => '03', 'title' => 'Madelskere', 'desc' => 'Saigon-folk elsker mad og er ivrige efter at prøve nye retter. Byen er kendt for sin lækre og varierede gadekøkken.'],
                        ['num' => '04', 'title' => 'Sociale og gode kommunikatorer', 'desc' => 'Folk fra Saigon er kendt for deres sociale natur og evne til at kommunikere godt med andre. De er nemme at blive venner med og møde nye mennesker.'],
                        ['num' => '05', 'title' => 'Tålmodighed og udholdenhed', 'desc' => 'Livet i Saigon kan være ustabilt og udfordrende, men indbyggerne viser ofte tålmodighed og udholdenhed i mødet med vanskeligheder.'],
                        ['num' => '06', 'title' => 'Passion og dedikation', 'desc' => 'Saigon-folk lever med passion og dedikation, uanset om det handler om arbejde, samfund eller bevarelse af lokal kultur.'],
                    ],
                ],
            ],
            [
                'page_slug' => 'home',
                'block_key' => 'gallery_header',
                'title' => 'Kontraster på tallerken og i glas',
                'subtitle' => 'Hvad vores gæster siger',
            ],
            [
                'page_slug' => 'home',
                'block_key' => 'cta_finale',
                'title' => 'Reserver et bord til en uformel og hjertevarm aften med vores lækre tapas anretninger og velsmagende hovedretter.',
                'image_path' => 'assets/images/dishes/tapas-spread.jpg',
            ],

            // MENU
            [
                'page_slug' => 'menu',
                'block_key' => 'seo',
                'title' => 'Menu - Saigoner Bistro',
                'subtitle' => 'Udforsk Saigoner Bistros menukort med Tasting Menu, Tapas Menu, À la Carte, signaturcocktails og udvalgte vine.',
            ],
            [
                'page_slug' => 'menu',
                'block_key' => 'hero',
                'title' => 'Saigoner Bistro <span class="text-gold">Menu</span>',
                'subtitle' => 'Fra vores bord til dit',
                'image_path' => 'assets/images/dishes/tapas-spread.jpg',
            ],
            [
                'page_slug' => 'menu',
                'block_key' => 'cta_finale',
                'title' => 'Book dit bord til aftenens smagsrejse',
                'image_path' => 'assets/images/bistro/dining-evening.jpg',
            ],

            // TAKE AWAY
            [
                'page_slug' => 'take-away',
                'block_key' => 'seo',
                'title' => 'TAKE AWAY - Saigoner Bistro',
                'subtitle' => 'Velkommen til Saigoner Bistro Take Away. Bestil - Afhent - Enjoy autentiske vietnamesiske retter på Øster Farimagsgade 12, København Ø.',
            ],
            [
                'page_slug' => 'take-away',
                'block_key' => 'hero',
                'title' => 'Velkommen til vores <span class="text-gold">Take Away</span>',
                'image_path' => 'assets/images/dishes/tapas-spread.jpg',
            ],
            [
                'page_slug' => 'take-away',
                'block_key' => 'steps',
                'title' => 'BESTIL - AFHENT - ENJOY',
                'meta' => [
                    'items' => [
                        ['num' => '01', 'title' => 'Bestil', 'desc' => 'Vælg dine vietnamesiske favoritter online direkte via vores bestillingssystem – tilberedt fra bunden med friske råvarer.'],
                        ['num' => '02', 'title' => 'Afhent', 'desc' => 'Afhent din varme bestilling hos os ved kartoffelrækkerne på Øster Farimagsgade 12, 2100 København Ø.'],
                        ['num' => '03', 'title' => 'Enjoy', 'desc' => 'Nyd Saigons autentiske smage derhjemme i hyggelige rammer - Velbekomme & Xin chao!'],
                    ],
                ],
            ],
            [
                'page_slug' => 'take-away',
                'block_key' => 'pickup',
                'title' => 'Klar til afhentning',
                'subtitle' => 'Har du spørgsmål til allergener eller særlige ønsker? Ring til os på',
                'image_path' => 'assets/images/dishes/pho-bo.jpg',
            ],

            // KONTAKT
            [
                'page_slug' => 'kontakt',
                'block_key' => 'seo',
                'title' => 'KONTAKT - Saigoner Bistro',
                'subtitle' => 'Find Saigoner Bistro på Øster Farimagsgade 12, 2100 København Ø. Se åbningstider, book bord og læs artiklen fra ØsterbroLIV.',
            ],
            [
                'page_slug' => 'kontakt',
                'block_key' => 'hero',
                'title' => 'Book dit bord <span class="text-gold">i dag</span>',
                'subtitle' => 'og lad dine smagsløg rejse til Saigon for en enkel aften i dejligt selskab, hyggelig atmosfære og smilende betjening.',
                'image_path' => 'assets/images/bistro/dining-sconces.jpg',
            ],
            [
                'page_slug' => 'kontakt',
                'block_key' => 'press_article',
                'title' => 'LÆS MERE OM OS',
                'body' => <<<'HTML'
<p>12 timer inden, der bliver sagt, vær så god, har kokken Sơn Phạm sat sin ingredienserne til sin Phở suppe til at simre i det nye køkken på Øster Farimagsgade.</p>

<p>Her har Sàigòneer Bistro som et gastronomisk nytårsforsæt om at få københavnerne til at forelske sig i Vietnam slået dørene op til et hyggeligt sted, hvor små retter, der bedst kan sammenlignes med tapas, tager dig med på en smagsrejse, så snørklet, at den er taget direkte ud af en rejseguide for Ho Chi Min Stien.</p>

<p>Men, hvor du måske kommer for de vietnamesiske specialiteter, er der en reel risiko for, at du kommer tilbage på grund af de friske cocktails, der er specialdesignet til at passe til de små tapasanretninger.</p>

<blockquote class="press-pullquote">
  – Du kan måske godt se det lidt som en slags streetfood, bare serveret i hjemlige rammer. Det skal ikke være som en restaurant, men som en følelse af at være på besøg hjemme hos nogen i Vietnam, siger Sơn Phạm.
</blockquote>

<h3>Kontraster på en tallerken</h3>

<p>Han har boet i København i snart fem år og forsøger at tage én særlig ting fra danskerne med ind i køkkenet.</p>

<p>– Jeg har lært meget om hygge, griner han.</p>

<p>I Sàigòneer Bistro forsøger han at samle kontrastfyldte retter på et bord fyldt med klassiske ingredienser og traditionelle smagsnuancer.</p>

<p>– Men de fusioneres med moderne teknikker og sammensætninger og skulle gerne passe sammen med vores cocktails siger Sơn Phạm.</p>

<p>Hvis vi oversætter hans begejstrede engelske korrekt, lover han, at holdet i restauranten kredser om detaljer, når de tilbereder retterne fra bunden´.</p>

<blockquote class="press-pullquote">
  – Det betyder noget for mig og for smagen, at vi tillader mad at tage den tid det tager for at opnå den helt autentiske smag, siger han og tilføjer:
  <br>– Den skulle gerne smage hjemmelavet, men som en frisk oplevelse. Både i mad og cocktails.
</blockquote>

<p><strong style="color:var(--gold-bright);">Hvorfor er det vigtigt for dig med de her cocktails?</strong></p>

<p>– Det er mit engelske slet ikke godt nok til at forklare, men jeg elsker, at man kan smage, når det giver mening at mixe nuancerne i både smag og form. At tallerken og glas fuldender hinanden.</p>

<p>På Øster Farimagsgade fortæller Sơn Phạm, at naboerne har været ekstremt venlige og taget godt imod personalet.</p>

<p>– Når jeg spørger om hjælp, så tager de sig tid til at forklare mig tingene på engelsk. København er virkelig et smuk by, og man lærer meget af danskerne. Også madmæssigt. De laver noget af det bedste mad. Saigon betyder for mig livets krydderi, men er på en måde et helt madland i sig selv.</p>
HTML,
                'meta' => [
                    'author' => 'André Bentsen',
                    'author_email' => 'andre@osterbroliv.dk',
                    'sections' => [
                        ['type' => 'paragraph', 'text' => '12 timer inden, der bliver sagt, vær så god, har kokken Sơn Phạm sat sin ingredienserne til sin Phở suppe til at simre i det nye køkken på Øster Farimagsgade.'],
                        ['type' => 'paragraph', 'text' => 'Her har Sàigòneer Bistro som et gastronomisk nytårsforsæt om at få københavnerne til at forelske sig i Vietnam slået dørene op til et hyggeligt sted, hvor små retter, der bedst kan sammenlignes med tapas, tager dig med på en smagsrejse, så snørklet, at den er taget direkte ud af en rejseguide for Ho Chi Min Stien.'],
                        ['type' => 'paragraph', 'text' => 'Men, hvor du måske kommer for de vietnamesiske specialiteter, er der en reel risiko for, at du kommer tilbage på grund af de friske cocktails, der er specialdesignet til at passe til de små tapasanretninger.'],
                        ['type' => 'quote', 'text' => '– Du kan måske godt se det lidt som en slags streetfood, bare serveret i hjemlige rammer. Det skal ikke være som en restaurant, men som en følelse af at være på besøg hjemme hos nogen i Vietnam, siger Sơn Phạm.'],
                        ['type' => 'heading', 'text' => 'Kontraster på en tallerken'],
                        ['type' => 'paragraph', 'text' => 'Han har boet i København i snart fem år og forsøger at tage én særlig ting fra danskerne med ind i køkkenet.'],
                        ['type' => 'paragraph', 'text' => '– Jeg har lært meget om hygge, griner han.'],
                        ['type' => 'paragraph', 'text' => 'I Sàigòneer Bistro forsøger han at samle kontrastfyldte retter på et bord fyldt med klassiske ingredienser og traditionelle smagsnuancer.'],
                        ['type' => 'paragraph', 'text' => '– Men de fusioneres med moderne teknikker og sammensætninger og skulle gerne passe sammen med vores cocktails siger Sơn Phạm.'],
                        ['type' => 'paragraph', 'text' => 'Hvis vi oversætter hans begejstrede engelske korrekt, lover han, at holdet i restauranten kredser om detaljer, når de tilbereder retterne fra bunden´.'],
                        ['type' => 'quote', 'text' => "– Det betyder noget for mig og for smagen, at vi tillader mad at tage den tid det tager for at opnå den helt autentiske smag, siger han og tilføjer:\n– Den skulle gerne smage hjemmelavet, men som en frisk oplevelse. Både i mad og cocktails."],
                        ['type' => 'highlight', 'text' => 'Hvorfor er det vigtigt for dig med de her cocktails?'],
                        ['type' => 'paragraph', 'text' => '– Det er mit engelske slet ikke godt nok til at forklare, men jeg elsker, at man kan smage, når det giver mening at mixe nuancerne i både smag og form. At tallerken og glas fuldender hinanden.'],
                        ['type' => 'paragraph', 'text' => 'På Øster Farimagsgade fortæller Sơn Phạm, at naboerne har været ekstremt venlige og taget godt imod personalet.'],
                        ['type' => 'paragraph', 'text' => '– Når jeg spørger om hjælp, så tager de sig tid til at forklare mig tingene på engelsk. København er virkelig et smuk by, og man lærer meget af danskerne. Også madmæssigt. De laver noget af det bedste mad. Saigon betyder for mig livets krydderi, men er på en måde et helt madland i sig selv.'],
                    ],
                ],
            ],
        ];

        foreach ($blocks as $block) {
            PageBlock::updateOrCreate(
                ['page_slug' => $block['page_slug'], 'block_key' => $block['block_key']],
                $block
            );
        }
    }
}
