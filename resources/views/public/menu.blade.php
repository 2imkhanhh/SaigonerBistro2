@extends('layouts.public')

@section('title', 'Menu - Saigoner Bistro')
@section('meta_description', 'Udforsk Saigoner Bistros menukort med Tasting Menu, Tapas Menu, À la Carte, signaturcocktails og udvalgte vine.')

@section('content')
    <!-- Dark Culinary Hero -->
    <section class="hero hero--sub">
      <div class="hero__media">
        <img src="{{ asset('assets/images/dishes/tapas-spread.jpg') }}" alt="Saigoner Bistro tapasbord og vin" class="hero__bg">
        <div class="hero__scrim"></div>
      </div>
      <div class="container hero__grid">
        <div class="hero__content">
          <h1 class="hero__title" style="margin-bottom:0;">Saigoner Bistro <span class="text-gold">Menu</span></h1>
        </div>
      </div>
    </section>

    <!-- Sticky Frosted Category Bar -->
    <div class="menu-nav-bar">
      <div class="container">
        <div class="menu-tabs" role="tablist" aria-label="Menukategorier">
          <button type="button" class="menu-tab is-active" data-menu-tab="all" role="tab" aria-selected="true">Alle
            Menuer</button>
          <button type="button" class="menu-tab" data-menu-tab="tasting" role="tab" aria-selected="false">Tasting &amp;
            Tapas</button>
          <button type="button" class="menu-tab" data-menu-tab="alacarte" role="tab" aria-selected="false">À la
            Carte</button>
          <button type="button" class="menu-tab" data-menu-tab="cocktails" role="tab"
            aria-selected="false">Cocktails</button>
          <button type="button" class="menu-tab" data-menu-tab="wine" role="tab" aria-selected="false">Vine</button>
        </div>
      </div>
    </div>

    <!-- Fine Dining Menu Folio -->
    <section class="section section--glow" id="menu-folio">
      <div class="container">

        <!-- 1. TASTING & TAPAS MENUS -->
        <div class="menu-panel" data-menu-panel="tasting">
          <div class="row g-4 mb-5 align-items-stretch">
            <div class="col-lg-6">
              <article class="folio-sheet">
                <div class="folio-header">
                  <div>
                    <h2 style="margin-bottom:0;">Tasting Menu</h2>
                  </div>
                  <div class="folio-price">495,-</div>
                </div>

                <div class="menu-group">
                  <h3 class="menu-group__heading">Appetizer</h3>
                  <div class="dish-row">
                    <div class="dish-row__name">Grilled scallop</div>
                    <p class="dish-row__desc">Grilled scallop with peanutbutter, springonions and chilli salsa</p>
                  </div>
                </div>

                <div class="menu-group">
                  <h3 class="menu-group__heading">Snack-Plate</h3>
                  <div class="dish-row">
                    <div class="dish-row__name">Chả giò</div>
                    <p class="dish-row__desc">Crispy spring rolls with sweet potato, glass noodle and black mushroom</p>
                  </div>
                  <div class="dish-row">
                    <div class="dish-row__name">Hoành thánh tôm thịt</div>
                    <p class="dish-row__desc">Crispy wontons with shrimp, pork, garlic, soya and oyster sauce</p>
                  </div>
                  <div class="dish-row">
                    <div class="dish-row__name">Gỏi cuốn</div>
                    <p class="dish-row__desc">Summer roll with avocado, tofu, rice noodle. Dipping with hoisin sauce and
                      peanut butter</p>
                  </div>
                  <div class="dish-row">
                    <div class="dish-row__name">Gỏi đu đủ</div>
                    <p class="dish-row__desc">Spicy shrimps with papaya, carrots, vietnamese herbs and fishsauce
                      dressing</p>
                  </div>
                </div>

                <div class="menu-group">
                  <h3 class="menu-group__heading">Main Course</h3>
                  <div class="dish-row">
                    <div class="dish-row__name">Gà cà ri</div>
                    <p class="dish-row__desc">Chicken breast supreme in creamy coconut-curry, lemongrass, garlic &amp;
                      chilli.</p>
                  </div>
                  <div class="dish-row">
                    <div class="dish-row__name">Cơm dừa</div>
                    <p class="dish-row__desc">Rustic coconut rice with spring onions and a touch of Vietnamese seasoning
                    </p>
                  </div>
                </div>

                <div class="menu-group">
                  <h3 class="menu-group__heading">Sweet Moments</h3>
                  <div class="dish-row">
                    <p class="dish-row__desc" style="font-style:italic; color:var(--ink-soft);">Vietnamese-style
                      panacotta with strawberry jams</p>
                  </div>
                </div>

                <div class="folio-pairing">
                  <div>
                    <span class="font-display text-gold" style="font-size:1.5rem; letter-spacing:0.1em;">WINE MENU
                      PAIRING</span>
                  </div>
                  <div
                    style="display:flex; gap:22px; font-family:var(--font-display); font-size:1.35rem; letter-spacing:0.06em;">
                    <span>3 glass: <strong class="text-gold">295,-</strong></span>
                    <span>4 glass: <strong class="text-gold">375,-</strong></span>
                  </div>
                </div>
              </article>
            </div>

            <div class="col-lg-6">
              <article class="folio-sheet">
                <div class="folio-header">
                  <div>
                    <h2 style="margin-bottom:0;">Tapas Menu</h2>
                  </div>
                  <div class="folio-price">275,-</div>
                </div>

                <div class="menu-group">
                  <h3 class="menu-group__heading">Starter</h3>
                  <div class="dish-row">
                    <div class="dish-row__name">Bao sandwich with pork BBQ</div>
                  </div>
                </div>

                <div class="menu-group">
                  <h3 class="menu-group__heading">Snack-Plate</h3>
                  <div class="dish-row">
                    <div class="dish-row__name">Summer-roll</div>
                    <p class="dish-row__desc">Summer-roll with avocado, cucumber, herbs and rice noodles.</p>
                  </div>
                  <div class="dish-row">
                    <div class="dish-row__name">Spring rolls</div>
                    <p class="dish-row__desc">Spring rolls with sweet potato, glass noodle and black mushroom.</p>
                  </div>
                  <div class="dish-row">
                    <div class="dish-row__name">Crispy wonton</div>
                    <p class="dish-row__desc">Crispy wonton with shrimp and pork</p>
                  </div>
                </div>

                <div class="menu-group">
                  <h3 class="menu-group__heading">Mixed Salad</h3>
                  <div class="dish-row">
                    <p class="dish-row__desc">Cabbage, carrot, herbs and rice noodles - fishsauce dressing</p>
                  </div>
                </div>

                <div class="menu-group">
                  <h3 class="menu-group__heading menu-group__heading--vn">Phở bò</h3>
                  <div class="dish-row">
                    <p class="dish-row__desc">Slow-cooked beef broth with star anise, cinnamon, and ginger, served with
                      thinly sliced beef and fresh herbs.</p>
                  </div>
                </div>

                <div style="margin-top:28px; overflow:hidden; border-radius:4px;">
                  <img src="{{ asset('assets/images/dishes/bao-buns.jpg') }}" alt="Bao buns med marineret svinekød og koriander"
                    style="width:100%; aspect-ratio:4/3; object-fit:cover; object-position:center 72%;">
                </div>
              </article>
            </div>
          </div>
        </div>

        <!-- 2. À LA CARTE -->
        <div class="menu-panel" data-menu-panel="alacarte">
          <div class="row g-4 mb-5 align-items-stretch">
            <div class="col-lg-6">
              <article class="folio-sheet">
                <div class="folio-header">
                  <div>
                    <h2 style="margin-bottom:0;">À la Carte — Appetizers</h2>
                  </div>
                </div>

                <div class="dish-row">
                  <div class="dish-row__top"><span class="dish-row__name">Summer rolls - 2 pcs</span><span
                      class="dish-row__dots"></span><span class="dish-row__price">75 kr</span></div>
                  <p class="dish-row__desc">Avocado, tofu, salad, mint &amp; cucumber.</p>
                </div>
                <div class="dish-row">
                  <div class="dish-row__top"><span class="dish-row__name">Bao buns - 2 stk</span><span
                      class="dish-row__dots"></span><span class="dish-row__price">75 kr</span></div>
                  <p class="dish-row__desc">With marinated pork and kimchi.</p>
                </div>
                <div class="dish-row">
                  <div class="dish-row__top"><span class="dish-row__name">Bao buns veggie - 2 stk</span><span
                      class="dish-row__dots"></span><span class="dish-row__price">75 kr</span></div>
                  <p class="dish-row__desc">Avocado, crispy vietnamese salad &amp; sesame sauce.</p>
                </div>
                <div class="dish-row">
                  <div class="dish-row__top"><span class="dish-row__name">Wok fried broccoli</span><span
                      class="dish-row__dots"></span><span class="dish-row__price">65 kr</span></div>
                  <p class="dish-row__desc">With oyster sauce and garlic.</p>
                </div>
                <div class="dish-row">
                  <div class="dish-row__top"><span class="dish-row__name">Crispy spring rolls - 4 pcs</span><span
                      class="dish-row__dots"></span><span class="dish-row__price">75 kr</span></div>
                  <p class="dish-row__desc">Sweet potato, carrot, glass noodle and wood-ear mushroom.</p>
                </div>
                <div class="dish-row">
                  <div class="dish-row__top"><span class="dish-row__name">Crispy wontons - 4 pcs</span><span
                      class="dish-row__dots"></span><span class="dish-row__price">75 kr</span></div>
                  <p class="dish-row__desc">With shrimps, pork, soya and oyster sauce.</p>
                </div>
                <div class="dish-row">
                  <div class="dish-row__top"><span class="dish-row__name">Sweet wings - 5 pcs</span><span
                      class="dish-row__dots"></span><span class="dish-row__price">75 kr</span></div>
                  <p class="dish-row__desc">Chicken wings with sweet &amp; caramel fish sauce.</p>
                </div>
                <div class="dish-row">
                  <div class="dish-row__top"><span class="dish-row__name">Spicy shrimps - 2 stk</span><span
                      class="dish-row__dots"></span><span class="dish-row__price">75 kr</span></div>
                  <p class="dish-row__desc">With papaya, carrots, vietnamese herbs and fishsauce dressing</p>
                </div>
                <div class="dish-row">
                  <div class="dish-row__top"><span class="dish-row__name">Fried Tofu sticks - 3 stk</span><span
                      class="dish-row__dots"></span><span class="dish-row__price">65 kr</span></div>
                  <p class="dish-row__desc">With rice noodle and goma sesame sauce.</p>
                </div>
              </article>
            </div>

            <div class="col-lg-6">
              <article class="folio-sheet">
                <div class="folio-header">
                  <div>
                    <h2 style="margin-bottom:0;">À la Carte — Main Courses &amp; Dessert</h2>
                  </div>
                </div>

                <div class="menu-group">
                  <h3 class="menu-group__heading">Main Courses</h3>
                  <div class="dish-row">
                    <div class="dish-row__top"><span class="dish-row__name">Phở bò</span><span
                        class="dish-row__dots"></span><span class="dish-row__price">175 kr</span></div>
                    <p class="dish-row__desc">Slow-cooked beef broth with star anise, cinnamon, and ginger, served with
                      thinly sliced beef and fresh herbs.</p>
                  </div>
                  <div class="dish-row">
                    <div class="dish-row__top"><span class="dish-row__name">Cơm sườn</span><span
                        class="dish-row__dots"></span><span class="dish-row__price">175 kr</span></div>
                    <p class="dish-row__desc">Marinated pork with lemongrass, garlic, soya, &amp; oyster sauce.</p>
                  </div>
                  <div class="dish-row">
                    <div class="dish-row__top"><span class="dish-row__name">Chicken in coconut curry</span><span
                        class="dish-row__dots"></span><span class="dish-row__price">175 kr</span></div>
                    <p class="dish-row__desc">Creamy coconut-curry, lemongrass, garlic &amp; chilli.</p>
                  </div>
                  <div class="dish-row">
                    <div class="dish-row__top"><span class="dish-row__name">Tofu in coconut curry</span><span
                        class="dish-row__dots"></span><span class="dish-row__price">175 kr</span></div>
                    <p class="dish-row__desc">Creamy coconut-curry, lemongrass, garlic &amp; chilli.</p>
                  </div>
                  <div class="dish-row">
                    <div class="dish-row__top"><span class="dish-row__name">Vermicelli noodle salad</span><span
                        class="dish-row__dots"></span><span class="dish-row__price">175 kr</span></div>
                    <p class="dish-row__desc">With pork sticks, cabbage, carrot, herbs &amp; bean sprouts. Veggie option
                      available.</p>
                  </div>
                  <div class="dish-row">
                    <div class="dish-row__top"><span class="dish-row__name">Giant shrimps in wok</span><span
                        class="dish-row__dots"></span><span class="dish-row__price">210 kr</span></div>
                    <p class="dish-row__desc">Served with vegetables &amp; passionfruit sauce</p>
                  </div>
                </div>

                <div class="menu-group">
                  <h3 class="menu-group__heading">Dessert</h3>
                  <div class="dish-row">
                    <div class="dish-row__top"><span class="dish-row__name">Fried rice balls with sesame and custard
                        with fried pineapple</span><span class="dish-row__dots"></span><span class="dish-row__price">55
                        kr</span></div>
                  </div>
                  <div class="dish-row">
                    <div class="dish-row__top"><span class="dish-row__name">Seasonal dessert</span><span
                        class="dish-row__dots"></span><span class="dish-row__price">75 kr</span></div>
                  </div>
                </div>
              </article>
            </div>
          </div>
        </div>

        <!-- 3. COCKTAIL LOUNGE MENU -->
        <div class="menu-panel" data-menu-panel="cocktails">
          <div class="row g-4 mb-5 align-items-stretch">
            <div class="col-lg-8">
              <article class="folio-sheet">
                <div class="folio-header">
                  <div>
                    <h2 style="margin-bottom:0;">Cocktail Menu</h2>
                  </div>
                </div>

                <div class="row g-4">
                  <div class="col-md-6">
                    <div class="menu-group">
                      <h3 class="menu-group__heading">Classic Cocktails</h3>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Gin &amp; Tonic</span><span
                            class="dish-row__dots"></span><span class="dish-row__price">110,-</span></div>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Mojito</span><span
                            class="dish-row__dots"></span><span class="dish-row__price">115,-</span></div>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Aperol Spritz</span><span
                            class="dish-row__dots"></span><span class="dish-row__price">115,-</span></div>
                      </div>
                    </div>

                    <div class="menu-group">
                      <h3 class="menu-group__heading">Non-Alcoholic</h3>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Passionate Saigoneer</span><span
                            class="dish-row__dots"></span><span class="dish-row__price">75,-</span></div>
                        <p class="dish-row__desc">Passionfruit syrup, lime, grape tonic, sparkling water</p>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Fresh &amp; Young</span><span
                            class="dish-row__dots"></span><span class="dish-row__price">75,-</span></div>
                        <p class="dish-row__desc">Watermelon syrup, lime, mint, sparkling water</p>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Lemonade with a Twist</span><span
                            class="dish-row__dots"></span><span class="dish-row__price">60,-</span></div>
                        <p class="dish-row__desc">Lime, sugar syrup, kefir leafs, chili, lemongrass - choose sparkling
                          or still water</p>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Just Call Me</span><span
                            class="dish-row__dots"></span><span class="dish-row__price">85,-</span></div>
                        <p class="dish-row__desc">Non alcoholic spiced rum, elderflower syrup, lemon, ginger ale</p>
                      </div>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="menu-group">
                      <h3 class="menu-group__heading">Signature Cocktails</h3>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">The Saigoneer</span><span
                            class="dish-row__dots"></span><span class="dish-row__price">115,-</span></div>
                        <p class="dish-row__desc">Rum, coconut, lime, grenadine, sparkling water</p>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Lit-My-Chi</span><span
                            class="dish-row__dots"></span><span class="dish-row__price">125,-</span></div>
                        <p class="dish-row__desc">Smokey Whiskey, lychee, lemon, Angostura, ginger ale</p>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">The Kim Chili</span><span
                            class="dish-row__dots"></span><span class="dish-row__price">115,-</span></div>
                        <p class="dish-row__desc">Gin, cucumber, lime, egg white, sweet &amp; salty chili rim</p>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Red Ocean sour</span><span
                            class="dish-row__dots"></span><span class="dish-row__price">125,-</span></div>
                        <p class="dish-row__desc">Vodka, Cherry syrup, lime &amp; thyme foam</p>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">White Rose</span><span
                            class="dish-row__dots"></span><span class="dish-row__price">115,-</span></div>
                        <p class="dish-row__desc">Rum, condensed milk, rose water, lemon, sp. water, cinnamon</p>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Mangito</span><span
                            class="dish-row__dots"></span><span class="dish-row__price">115,-</span></div>
                        <p class="dish-row__desc">Dark rum, mango, fresh mint, lime, sugar, sparkling water</p>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">The C-Vitamin Boost</span><span
                            class="dish-row__dots"></span><span class="dish-row__price">125,-</span></div>
                        <p class="dish-row__desc">Rum, egg whites, lime, kumquat syrup, coconut, limoncello, Prosecco
                        </p>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Spice Me Up</span><span
                            class="dish-row__dots"></span><span class="dish-row__price">125,-</span></div>
                        <p class="dish-row__desc">Tequila, lime, chili, mango, triple sec</p>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Quat after Kum</span><span
                            class="dish-row__dots"></span><span class="dish-row__price">125,-</span></div>
                        <p class="dish-row__desc">Vodka, lychee syrup, kumquat, lime, egg white &amp; sparkling wine</p>
                      </div>
                    </div>
                  </div>
                </div>
              </article>
            </div>

            <div class="col-lg-4">
              <div class="folio-side-photo">
                <img src="{{ asset('assets/images/dishes/lychee-cocktail.jpg') }}" alt="Signaturcocktail med litchi og appelsin"
                  loading="lazy">
                <div class="folio-side-photo__caption">
                  <h3 style="margin-bottom:6px;">Specialdesignet til vores tapas</h3>
                  <p style="font-size:0.9rem;">Friske asiatiske noter af litchi, kumquat, citrongræs og chili.</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- 4. WINE MENU -->
        <div class="menu-panel" data-menu-panel="wine">
          <div class="row g-4 mb-5 align-items-stretch">
            <div class="col-lg-4">
              <div class="folio-side-photo">
                <img src="{{ asset('assets/images/bistro/dining-evening.jpg') }}" alt="Vinglas og mørke borde hos Saigoner Bistro"
                  loading="lazy">
                <div class="folio-side-photo__caption">
                  <h3 style="margin-bottom:6px;">Udvalgte vine</h3>
                  <p style="font-size:0.9rem;">Priser er angivet som Glas / Flaske.</p>
                </div>
              </div>
            </div>

            <div class="col-lg-8">
              <article class="folio-sheet">
                <div class="folio-header">
                  <div>
                    <h2 style="margin-bottom:0;">Wine Menu</h2>
                  </div>
                  <span
                    style="font-size:0.88rem; color:var(--ink-muted); letter-spacing:0.08em; text-transform:uppercase;">Glas
                    / Flaske</span>
                </div>

                <div class="row g-4">
                  <div class="col-md-6">
                    <div class="menu-group">
                      <h3 class="menu-group__heading">Bubbles</h3>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Bedel Champagne, Br.
                            Selection</span><span class="dish-row__dots"></span><span class="dish-row__price">125 /
                            595,-</span></div>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Michel Gonet Champagne</span><span
                            class="dish-row__dots"></span><span class="dish-row__price">795,-</span></div>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Prosecco Terra Serena, Extra
                            Dry</span><span class="dish-row__dots"></span><span class="dish-row__price">105 /
                            395,-</span></div>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Cava Dibon, Rosé</span><span
                            class="dish-row__dots"></span><span class="dish-row__price">375,-</span></div>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Cremant de Limoux</span><span
                            class="dish-row__dots"></span><span class="dish-row__price">395,-</span></div>
                      </div>
                    </div>

                    <div class="menu-group">
                      <h3 class="menu-group__heading">Rosé</h3>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Ch. Roubine, “R”, Provence</span><span
                            class="dish-row__dots"></span><span class="dish-row__price">105 / 490,-</span></div>
                      </div>
                    </div>

                    <div class="menu-group">
                      <h3 class="menu-group__heading">Sweet Wine</h3>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Banyuls “Robert Pages” FR.</span><span
                            class="dish-row__dots"></span><span class="dish-row__price">95 / 495,-</span></div>
                      </div>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="menu-group">
                      <h3 class="menu-group__heading">White Wine</h3>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">La cour des Dames, Blanc -
                            FR.</span><span class="dish-row__dots"></span><span class="dish-row__price">90 /
                            325,-</span></div>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Riesling, Thanisch - DE.</span><span
                            class="dish-row__dots"></span><span class="dish-row__price">100 / 375,-</span></div>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Chardonnay, Indigo Eyes -
                            USA</span><span class="dish-row__dots"></span><span class="dish-row__price">105 /
                            395,-</span></div>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Sancerre, Langlois-Chateau -
                            FR.</span><span class="dish-row__dots"></span><span class="dish-row__price">120 /
                            550,-</span></div>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Riesling, Alsace, Paul Blanck -
                            FR.</span><span class="dish-row__dots"></span><span class="dish-row__price">435,-</span>
                        </div>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Pouilly Fume, Langlois-Chateau -
                            FR.</span><span class="dish-row__dots"></span><span class="dish-row__price">495,-</span>
                        </div>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Chablis, Fourchaumes, 1. Cru, -
                            FR.</span><span class="dish-row__dots"></span><span class="dish-row__price">850,-</span>
                        </div>
                      </div>
                    </div>

                    <div class="menu-group">
                      <h3 class="menu-group__heading">Red Wine</h3>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">La cour, Pinot Noir - FR.</span><span
                            class="dish-row__dots"></span><span class="dish-row__price">100 / 375,-</span></div>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Barbera d. Asti, Piemonte,
                            ITA.</span><span class="dish-row__dots"></span><span class="dish-row__price">110 /
                            425,-</span></div>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Indigo Eyes, Zinfandel, USA.</span><span
                            class="dish-row__dots"></span><span class="dish-row__price">115 / 450,-</span></div>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Indigo Eyes, Pinot Noir,
                            USA.</span><span class="dish-row__dots"></span><span class="dish-row__price">395,-</span>
                        </div>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Ch.du Pape, Bosquet des Papes -
                            FR.</span><span class="dish-row__dots"></span><span class="dish-row__price">695,-</span>
                        </div>
                      </div>
                      <div class="dish-row">
                        <div class="dish-row__top"><span class="dish-row__name">Gevrey-Chambertin, Chansson -
                            FR.</span><span class="dish-row__dots"></span><span class="dish-row__price">895,-</span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </article>
            </div>
          </div>
        </div>

      </div>
    </section>

    <!-- Dish & Atmosphere Bento Showcase -->
    <section class="section section--obsidian">
      <div class="container">
        <div class="section-header" data-reveal>
          <h2>Fra vores bord til dit</h2>
        </div>

        <div class="bento-gallery" data-reveal>
          <div class="bento-card bento-card--portrait" data-lightbox="menu-photos"
            data-caption="Cremet kokoskarry med citrongræs, hvidløg og chili">
            <img src="{{ asset('assets/images/dishes/coconut-curry.jpg') }}" alt="Vietnamesisk kokoskarry med chili og koriander"
              loading="lazy">
            <div class="bento-card__meta">
              <div>
                <div class="bento-card__title">Coconut Curry</div><span class="bento-card__sub">Kylling eller tofu i
                  cremet kokoskarry</span>
              </div>
              <span class="bento-card__zoom" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                  <path d="M12 5v14M5 12h14" />
                </svg>
              </span>
            </div>
          </div>
          <div class="bento-card bento-card--portrait" data-lightbox="menu-photos"
            data-caption="Friske cocktails fra Saigoner Bistros bar">
            <img src="{{ asset('assets/images/dishes/blue-cocktails.jpg') }}" alt="To friske blå cocktails med mynte" loading="lazy">
            <div class="bento-card__meta">
              <div>
                <div class="bento-card__title">Cocktail Bar</div><span class="bento-card__sub">Friske smage og
                  krydderier</span>
              </div>
              <span class="bento-card__zoom" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                  <path d="M12 5v14M5 12h14" />
                </svg>
              </span>
            </div>
          </div>
          <div class="bento-card bento-card--portrait" data-lightbox="menu-photos"
            data-caption="Varm og intim bistrostemning på Øster Farimagsgade 12">
            <img src="{{ asset('assets/images/bistro/dining-sconces.jpg') }}" alt="Hyggelige borde med varm belysning og træpaneler"
              loading="lazy">
            <div class="bento-card__meta">
              <div>
                <div class="bento-card__title">Hygge på Østerbro</div><span class="bento-card__sub">Øster Farimagsgade
                  12</span>
              </div>
              <span class="bento-card__zoom" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                  <path d="M12 5v14M5 12h14" />
                </svg>
              </span>
            </div>
          </div>
          <div class="bento-card bento-card--portrait" data-lightbox="menu-photos"
            data-caption="Bao buns med marineret svinekød">
            <img src="{{ asset('assets/images/dishes/bao-buns.jpg') }}" alt="Dampede bao buns" loading="lazy">
            <div class="bento-card__meta">
              <div>
                <div class="bento-card__title">Bao Buns</div><span class="bento-card__sub">Pork BBQ eller veggie</span>
              </div>
              <span class="bento-card__zoom" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                  <path d="M12 5v14M5 12h14" />
                </svg>
              </span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Bottom CTA -->
    <section class="cta-finale">
      <img src="{{ asset('assets/images/bistro/dining-evening.jpg') }}" alt="Aftendækning hos Saigoner Bistro" class="cta-finale__bg">
      <div class="cta-finale__overlay"></div>
      <div class="container">
        <div class="cta-finale__inner" data-reveal>
          <h2 style="margin-bottom:2rem;">Book dit bord til aftenens smagsrejse</h2>
          <div class="btn-row btn-row--center">
            <a href="https://live.tebi.co/ecom/reservations/662376_9d857a9c17abefe701308232e953c8c048909cb44379c7cc7f8ed5cdf0fb355d"
              class="btn-lux btn-lux--crimson" target="_blank" rel="noopener noreferrer">Book Bord</a>
            <a href="{{ route('kontakt') }}" class="btn-lux btn-lux--gold">Find os &amp; Åbningstider</a>
          </div>
        </div>
      </div>
    </section>
@endsection

