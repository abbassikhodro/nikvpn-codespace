<?php
/**
 * Template Name: Home Page
 *
 * The front-page template for Flavor Store.
 *
 * @package FlavorStore
 */

get_header();
?>

<!-- ============  HERO SLIDER  ============ -->
<section class="fs-hero" id="hero">
    <!-- Particle background -->
    <div id="particles-js" class="fs-hero__particles"></div>

    <div class="swiper fs-hero__swiper">
        <div class="swiper-wrapper">

            <!-- Slide 1 — Clash of Clans -->
            <div class="swiper-slide fs-hero__slide" data-color-accent="#f5c518">
                <div class="fs-hero__bg" style="background-image:url('https://images.unsplash.com/photo-1542751371-adc38448a05e?w=1920&q=80');">
                    <div class="fs-hero__overlay fs-hero__overlay--coc"></div>
                </div>
                <div class="container fs-hero__content">
                    <span class="fs-hero__badge" data-aos="fade-down" data-aos-delay="100">
                        <i class="fas fa-fire"></i> #1 Trusted Seller
                    </span>
                    <h1 class="fs-hero__title" data-aos="fade-up" data-aos-delay="200">
                        Buy <span class="text-gradient">Clash of Clans</span><br>Accounts
                    </h1>
                    <p class="fs-hero__subtitle" data-aos="fade-up" data-aos-delay="350">
                        Max TH16 accounts, rare skins &amp; heroes — delivered instantly to your inbox.
                    </p>
                    <div class="fs-hero__actions" data-aos="fade-up" data-aos-delay="500">
                        <a href="#games" class="fs-btn fs-btn--gradient fs-btn--lg fs-btn--glow">
                            <i class="fas fa-bolt"></i> Browse Accounts
                        </a>
                        <a href="#deals" class="fs-btn fs-btn--outline fs-btn--lg">
                            <i class="fas fa-tags"></i> Hot Deals
                        </a>
                    </div>
                    <div class="fs-hero__stats" data-aos="fade-up" data-aos-delay="650">
                        <div class="fs-hero__stat">
                            <span class="fs-hero__stat-num" data-count="15000">0</span>+
                            <span class="fs-hero__stat-label">Accounts Sold</span>
                        </div>
                        <div class="fs-hero__stat">
                            <span class="fs-hero__stat-num" data-count="4500">0</span>+
                            <span class="fs-hero__stat-label">Happy Customers</span>
                        </div>
                        <div class="fs-hero__stat">
                            <span class="fs-hero__stat-num" data-count="99">0</span>%
                            <span class="fs-hero__stat-label">Positive Reviews</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2 — Clash Royale -->
            <div class="swiper-slide fs-hero__slide" data-color-accent="#2196f3">
                <div class="fs-hero__bg" style="background-image:url('https://images.unsplash.com/photo-1511512578047-dfb367046420?w=1920&q=80');">
                    <div class="fs-hero__overlay fs-hero__overlay--cr"></div>
                </div>
                <div class="container fs-hero__content">
                    <span class="fs-hero__badge">
                        <i class="fas fa-crown"></i> Premium Accounts
                    </span>
                    <h1 class="fs-hero__title">
                        Dominate <span class="text-gradient-blue">Clash Royale</span><br>Arena
                    </h1>
                    <p class="fs-hero__subtitle">
                        Maxed decks, legendary cards, and top-ladder accounts ready to play.
                    </p>
                    <div class="fs-hero__actions">
                        <a href="#games" class="fs-btn fs-btn--gradient-blue fs-btn--lg fs-btn--glow">
                            <i class="fas fa-bolt"></i> Shop Now
                        </a>
                        <a href="#features" class="fs-btn fs-btn--outline fs-btn--lg">
                            <i class="fas fa-shield-halved"></i> Why Choose Us
                        </a>
                    </div>
                </div>
            </div>

            <!-- Slide 3 — Call of Duty Mobile -->
            <div class="swiper-slide fs-hero__slide" data-color-accent="#ff5722">
                <div class="fs-hero__bg" style="background-image:url('https://images.unsplash.com/photo-1552820728-8b83bb6b2b28?w=1920&q=80');">
                    <div class="fs-hero__overlay fs-hero__overlay--cod"></div>
                </div>
                <div class="container fs-hero__content">
                    <span class="fs-hero__badge">
                        <i class="fas fa-crosshairs"></i> Battle Ready
                    </span>
                    <h1 class="fs-hero__title">
                        Call of Duty <span class="text-gradient-red">Mobile</span><br>Accounts
                    </h1>
                    <p class="fs-hero__subtitle">
                        Legendary weapons, rare skins, and high-rank accounts at unbeatable prices.
                    </p>
                    <div class="fs-hero__actions">
                        <a href="#games" class="fs-btn fs-btn--gradient-red fs-btn--lg fs-btn--glow">
                            <i class="fas fa-bolt"></i> Get Yours Now
                        </a>
                        <a href="#deals" class="fs-btn fs-btn--outline fs-btn--lg">
                            <i class="fas fa-percent"></i> Deals
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <!-- Slider controls -->
        <div class="fs-hero__nav">
            <div class="fs-hero__nav-prev"><i class="fas fa-chevron-left"></i></div>
            <div class="fs-hero__nav-next"><i class="fas fa-chevron-right"></i></div>
        </div>
        <div class="swiper-pagination fs-hero__pagination"></div>
    </div>

    <!-- Scroll indicator -->
    <div class="fs-hero__scroll">
        <span>Scroll Down</span>
        <div class="fs-hero__scroll-line"></div>
    </div>
</section>

<!-- ============  MARQUEE TICKER  ============ -->
<div class="fs-ticker">
    <div class="fs-ticker__track">
        <div class="fs-ticker__content">
            <span><i class="fas fa-fire"></i> Flash Sale — 30% OFF all CoC accounts</span>
            <span><i class="fas fa-bolt"></i> New Fortnite OG skins just dropped</span>
            <span><i class="fas fa-star"></i> 15,000+ accounts sold &amp; counting</span>
            <span><i class="fas fa-shield-halved"></i> 100% Secure transactions</span>
            <span><i class="fas fa-truck-fast"></i> Instant delivery guaranteed</span>
            <span><i class="fas fa-fire"></i> Flash Sale — 30% OFF all CoC accounts</span>
            <span><i class="fas fa-bolt"></i> New Fortnite OG skins just dropped</span>
            <span><i class="fas fa-star"></i> 15,000+ accounts sold &amp; counting</span>
            <span><i class="fas fa-shield-halved"></i> 100% Secure transactions</span>
            <span><i class="fas fa-truck-fast"></i> Instant delivery guaranteed</span>
        </div>
    </div>
</div>

<!-- ============  GAME CATEGORIES  ============ -->
<section class="fs-games" id="games">
    <div class="container">
        <div class="fs-section-header" data-aos="fade-up">
            <span class="fs-section-header__badge"><i class="fas fa-gamepad"></i> Browse Games</span>
            <h2 class="fs-section-header__title">Choose Your <span class="text-gradient">Game</span></h2>
            <p class="fs-section-header__desc">Select a game category to explore premium accounts, boosting services, and exclusive items.</p>
        </div>

        <div class="fs-games__grid">

            <!-- Clash of Clans -->
            <a href="#" class="fs-game-card" data-aos="fade-up" data-aos-delay="100">
                <div class="fs-game-card__glow fs-game-card__glow--gold"></div>
                <div class="fs-game-card__image">
                    <img src="https://images.unsplash.com/photo-1538481199705-c710c4e965fc?w=600&q=80" alt="Clash of Clans" loading="lazy">
                    <div class="fs-game-card__overlay"></div>
                </div>
                <div class="fs-game-card__content">
                    <div class="fs-game-card__icon">⚔️</div>
                    <h3 class="fs-game-card__title">Clash of Clans</h3>
                    <p class="fs-game-card__desc">TH7–TH16 • Max Heroes • Rare Skins</p>
                    <div class="fs-game-card__meta">
                        <span class="fs-game-card__tag fs-game-card__tag--hot"><i class="fas fa-fire"></i> Hot</span>
                        <span class="fs-game-card__count">240+ accounts</span>
                    </div>
                    <span class="fs-game-card__arrow"><i class="fas fa-arrow-right"></i></span>
                </div>
            </a>

            <!-- Clash Royale -->
            <a href="#" class="fs-game-card" data-aos="fade-up" data-aos-delay="200">
                <div class="fs-game-card__glow fs-game-card__glow--blue"></div>
                <div class="fs-game-card__image">
                    <img src="https://images.unsplash.com/photo-1493711662062-fa541adb3fc8?w=600&q=80" alt="Clash Royale" loading="lazy">
                    <div class="fs-game-card__overlay"></div>
                </div>
                <div class="fs-game-card__content">
                    <div class="fs-game-card__icon">👑</div>
                    <h3 class="fs-game-card__title">Clash Royale</h3>
                    <p class="fs-game-card__desc">Max Cards • Legendary Decks • Top Ladder</p>
                    <div class="fs-game-card__meta">
                        <span class="fs-game-card__tag"><i class="fas fa-crown"></i> Popular</span>
                        <span class="fs-game-card__count">180+ accounts</span>
                    </div>
                    <span class="fs-game-card__arrow"><i class="fas fa-arrow-right"></i></span>
                </div>
            </a>

            <!-- Call of Duty Mobile -->
            <a href="#" class="fs-game-card" data-aos="fade-up" data-aos-delay="300">
                <div class="fs-game-card__glow fs-game-card__glow--red"></div>
                <div class="fs-game-card__image">
                    <img src="https://images.unsplash.com/photo-1542751110-97427bbecf20?w=600&q=80" alt="Call of Duty Mobile" loading="lazy">
                    <div class="fs-game-card__overlay"></div>
                </div>
                <div class="fs-game-card__content">
                    <div class="fs-game-card__icon">🎯</div>
                    <h3 class="fs-game-card__title">Call of Duty Mobile</h3>
                    <p class="fs-game-card__desc">Legendary Guns • Rare Skins • High Rank</p>
                    <div class="fs-game-card__meta">
                        <span class="fs-game-card__tag fs-game-card__tag--new"><i class="fas fa-bolt"></i> New</span>
                        <span class="fs-game-card__count">120+ accounts</span>
                    </div>
                    <span class="fs-game-card__arrow"><i class="fas fa-arrow-right"></i></span>
                </div>
            </a>

            <!-- Brawl Stars -->
            <a href="#" class="fs-game-card" data-aos="fade-up" data-aos-delay="400">
                <div class="fs-game-card__glow fs-game-card__glow--green"></div>
                <div class="fs-game-card__image">
                    <img src="https://images.unsplash.com/photo-1550745165-9bc0b252726f?w=600&q=80" alt="Brawl Stars" loading="lazy">
                    <div class="fs-game-card__overlay"></div>
                </div>
                <div class="fs-game-card__content">
                    <div class="fs-game-card__icon">💥</div>
                    <h3 class="fs-game-card__title">Brawl Stars</h3>
                    <p class="fs-game-card__desc">All Brawlers • Max Power • Star Powers</p>
                    <div class="fs-game-card__meta">
                        <span class="fs-game-card__tag"><i class="fas fa-star"></i> Trending</span>
                        <span class="fs-game-card__count">95+ accounts</span>
                    </div>
                    <span class="fs-game-card__arrow"><i class="fas fa-arrow-right"></i></span>
                </div>
            </a>

            <!-- Dota 2 -->
            <a href="#" class="fs-game-card" data-aos="fade-up" data-aos-delay="500">
                <div class="fs-game-card__glow fs-game-card__glow--purple"></div>
                <div class="fs-game-card__image">
                    <img src="https://images.unsplash.com/photo-1542751371-adc38448a05e?w=600&q=80" alt="Dota 2" loading="lazy">
                    <div class="fs-game-card__overlay"></div>
                </div>
                <div class="fs-game-card__content">
                    <div class="fs-game-card__icon">🛡️</div>
                    <h3 class="fs-game-card__title">Dota 2</h3>
                    <p class="fs-game-card__desc">High MMR • Rare Arcanas • Battle Pass</p>
                    <div class="fs-game-card__meta">
                        <span class="fs-game-card__tag"><i class="fas fa-gem"></i> Premium</span>
                        <span class="fs-game-card__count">75+ accounts</span>
                    </div>
                    <span class="fs-game-card__arrow"><i class="fas fa-arrow-right"></i></span>
                </div>
            </a>

            <!-- Fortnite -->
            <a href="#" class="fs-game-card" data-aos="fade-up" data-aos-delay="600">
                <div class="fs-game-card__glow fs-game-card__glow--cyan"></div>
                <div class="fs-game-card__image">
                    <img src="https://images.unsplash.com/photo-1589241062272-c0a000072dfa?w=600&q=80" alt="Fortnite" loading="lazy">
                    <div class="fs-game-card__overlay"></div>
                </div>
                <div class="fs-game-card__content">
                    <div class="fs-game-card__icon">🏆</div>
                    <h3 class="fs-game-card__title">Fortnite</h3>
                    <p class="fs-game-card__desc">OG Skins • Rare Emotes • V-Bucks Loaded</p>
                    <div class="fs-game-card__meta">
                        <span class="fs-game-card__tag fs-game-card__tag--hot"><i class="fas fa-fire"></i> Hot</span>
                        <span class="fs-game-card__count">200+ accounts</span>
                    </div>
                    <span class="fs-game-card__arrow"><i class="fas fa-arrow-right"></i></span>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- ============  HOT DEALS  ============ -->
<section class="fs-deals" id="deals">
    <div class="container">
        <div class="fs-section-header" data-aos="fade-up">
            <span class="fs-section-header__badge"><i class="fas fa-tags"></i> Limited Time</span>
            <h2 class="fs-section-header__title">Today's <span class="text-gradient-red">Hot Deals</span></h2>
            <p class="fs-section-header__desc">Grab these premium accounts before they're gone — new deals every day!</p>
        </div>

        <div class="fs-deals__grid">

            <!-- Deal Card 1 -->
            <div class="fs-deal-card" data-aos="zoom-in" data-aos-delay="100">
                <div class="fs-deal-card__badge">-30%</div>
                <div class="fs-deal-card__image">
                    <img src="https://images.unsplash.com/photo-1538481199705-c710c4e965fc?w=400&q=80" alt="CoC TH16 Max" loading="lazy">
                    <div class="fs-deal-card__game-badge">Clash of Clans</div>
                </div>
                <div class="fs-deal-card__body">
                    <h3 class="fs-deal-card__title">TH16 Max Account</h3>
                    <p class="fs-deal-card__desc">Fully maxed TH16, all heroes level 95, 6 builder base, rare scenery & skins.</p>
                    <div class="fs-deal-card__tags">
                        <span><i class="fas fa-check"></i> Maxed Heroes</span>
                        <span><i class="fas fa-check"></i> Rare Skins</span>
                        <span><i class="fas fa-check"></i> Full Access</span>
                    </div>
                    <div class="fs-deal-card__footer">
                        <div class="fs-deal-card__price">
                            <span class="fs-deal-card__price-old">$149</span>
                            <span class="fs-deal-card__price-now">$104</span>
                        </div>
                        <a href="#" class="fs-btn fs-btn--gradient fs-btn--sm">
                            <i class="fas fa-cart-plus"></i> Buy Now
                        </a>
                    </div>
                </div>
            </div>

            <!-- Deal Card 2 -->
            <div class="fs-deal-card" data-aos="zoom-in" data-aos-delay="200">
                <div class="fs-deal-card__badge fs-deal-card__badge--blue">-25%</div>
                <div class="fs-deal-card__image">
                    <img src="https://images.unsplash.com/photo-1493711662062-fa541adb3fc8?w=400&q=80" alt="Clash Royale Max" loading="lazy">
                    <div class="fs-deal-card__game-badge">Clash Royale</div>
                </div>
                <div class="fs-deal-card__body">
                    <h3 class="fs-deal-card__title">Max Level 14 Account</h3>
                    <p class="fs-deal-card__desc">All cards maxed, 50+ emotes, multiple star-level cards, top-ladder ready.</p>
                    <div class="fs-deal-card__tags">
                        <span><i class="fas fa-check"></i> Max Cards</span>
                        <span><i class="fas fa-check"></i> 50+ Emotes</span>
                    </div>
                    <div class="fs-deal-card__footer">
                        <div class="fs-deal-card__price">
                            <span class="fs-deal-card__price-old">$89</span>
                            <span class="fs-deal-card__price-now">$67</span>
                        </div>
                        <a href="#" class="fs-btn fs-btn--gradient-blue fs-btn--sm">
                            <i class="fas fa-cart-plus"></i> Buy Now
                        </a>
                    </div>
                </div>
            </div>

            <!-- Deal Card 3 -->
            <div class="fs-deal-card" data-aos="zoom-in" data-aos-delay="300">
                <div class="fs-deal-card__badge fs-deal-card__badge--cyan">-40%</div>
                <div class="fs-deal-card__image">
                    <img src="https://images.unsplash.com/photo-1589241062272-c0a000072dfa?w=400&q=80" alt="Fortnite OG" loading="lazy">
                    <div class="fs-deal-card__game-badge">Fortnite</div>
                </div>
                <div class="fs-deal-card__body">
                    <h3 class="fs-deal-card__title">OG Skull Trooper Account</h3>
                    <p class="fs-deal-card__desc">Rare OG skins — Skull Trooper, Renegade Raider, Black Knight, 200+ skins total.</p>
                    <div class="fs-deal-card__tags">
                        <span><i class="fas fa-check"></i> OG Skins</span>
                        <span><i class="fas fa-check"></i> 200+ Skins</span>
                    </div>
                    <div class="fs-deal-card__footer">
                        <div class="fs-deal-card__price">
                            <span class="fs-deal-card__price-old">$250</span>
                            <span class="fs-deal-card__price-now">$150</span>
                        </div>
                        <a href="#" class="fs-btn fs-btn--gradient-cyan fs-btn--sm">
                            <i class="fas fa-cart-plus"></i> Buy Now
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <div class="fs-deals__cta" data-aos="fade-up">
            <a href="#" class="fs-btn fs-btn--outline fs-btn--lg">
                View All Deals <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- ============  FEATURES / WHY US  ============ -->
<section class="fs-features" id="features">
    <div class="container">
        <div class="fs-section-header" data-aos="fade-up">
            <span class="fs-section-header__badge"><i class="fas fa-shield-halved"></i> Trust &amp; Safety</span>
            <h2 class="fs-section-header__title">Why Choose <span class="text-gradient">Flavor Store</span>?</h2>
            <p class="fs-section-header__desc">We've built a reputation for reliability, speed, and customer satisfaction.</p>
        </div>

        <div class="fs-features__grid">
            <div class="fs-feature-card" data-aos="fade-up" data-aos-delay="100">
                <div class="fs-feature-card__icon">
                    <i class="fas fa-bolt"></i>
                </div>
                <h3 class="fs-feature-card__title">Instant Delivery</h3>
                <p class="fs-feature-card__desc">Get your account credentials within minutes of payment. Automated delivery system ensures zero wait time.</p>
            </div>

            <div class="fs-feature-card" data-aos="fade-up" data-aos-delay="200">
                <div class="fs-feature-card__icon">
                    <i class="fas fa-shield-halved"></i>
                </div>
                <h3 class="fs-feature-card__title">100% Secure</h3>
                <p class="fs-feature-card__desc">Encrypted transactions, full account verification, and buyer protection guarantee on every purchase.</p>
            </div>

            <div class="fs-feature-card" data-aos="fade-up" data-aos-delay="300">
                <div class="fs-feature-card__icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3 class="fs-feature-card__title">24/7 Support</h3>
                <p class="fs-feature-card__desc">Our dedicated team is always available via live chat, Telegram, and Discord to help you out.</p>
            </div>

            <div class="fs-feature-card" data-aos="fade-up" data-aos-delay="400">
                <div class="fs-feature-card__icon">
                    <i class="fas fa-rotate-left"></i>
                </div>
                <h3 class="fs-feature-card__title">Money-Back Guarantee</h3>
                <p class="fs-feature-card__desc">Not satisfied? Get a full refund within 24 hours. Your satisfaction is our top priority.</p>
            </div>

            <div class="fs-feature-card" data-aos="fade-up" data-aos-delay="500">
                <div class="fs-feature-card__icon">
                    <i class="fas fa-wallet"></i>
                </div>
                <h3 class="fs-feature-card__title">Best Prices</h3>
                <p class="fs-feature-card__desc">Competitive pricing with regular flash sales and discount codes. Price-match guarantee available.</p>
            </div>

            <div class="fs-feature-card" data-aos="fade-up" data-aos-delay="600">
                <div class="fs-feature-card__icon">
                    <i class="fas fa-user-check"></i>
                </div>
                <h3 class="fs-feature-card__title">Verified Accounts</h3>
                <p class="fs-feature-card__desc">Every account is manually verified before listing. What you see is exactly what you get.</p>
            </div>
        </div>
    </div>
</section>

<!-- ============  TESTIMONIALS  ============ -->
<section class="fs-testimonials" id="testimonials">
    <div class="container">
        <div class="fs-section-header" data-aos="fade-up">
            <span class="fs-section-header__badge"><i class="fas fa-star"></i> Testimonials</span>
            <h2 class="fs-section-header__title">What Our <span class="text-gradient">Customers</span> Say</h2>
        </div>

        <div class="swiper fs-testimonials__swiper" data-aos="fade-up" data-aos-delay="200">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="fs-testimonial-card">
                        <div class="fs-testimonial-card__stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="fs-testimonial-card__text">"Bought a TH15 max account and the delivery was instant. The account was exactly as described. Will definitely buy again!"</p>
                        <div class="fs-testimonial-card__author">
                            <div class="fs-testimonial-card__avatar">A</div>
                            <div>
                                <strong>Alex M.</strong>
                                <span>Clash of Clans</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="fs-testimonial-card">
                        <div class="fs-testimonial-card__stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="fs-testimonial-card__text">"Best Fortnite account seller I've ever used. Got my OG skin account in under 5 minutes. Amazing support team too!"</p>
                        <div class="fs-testimonial-card__author">
                            <div class="fs-testimonial-card__avatar">S</div>
                            <div>
                                <strong>Sarah K.</strong>
                                <span>Fortnite</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="fs-testimonial-card">
                        <div class="fs-testimonial-card__stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-stroke"></i>
                        </div>
                        <p class="fs-testimonial-card__text">"Great prices for Dota 2 accounts. The MMR was exactly what they listed. Changed email and password smoothly. Highly recommend."</p>
                        <div class="fs-testimonial-card__author">
                            <div class="fs-testimonial-card__avatar">M</div>
                            <div>
                                <strong>Mike R.</strong>
                                <span>Dota 2</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="fs-testimonial-card">
                        <div class="fs-testimonial-card__stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="fs-testimonial-card__text">"Purchased a Brawl Stars account with all brawlers maxed. Everything was legit. Customer service responded in minutes."</p>
                        <div class="fs-testimonial-card__author">
                            <div class="fs-testimonial-card__avatar">J</div>
                            <div>
                                <strong>James L.</strong>
                                <span>Brawl Stars</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination fs-testimonials__pagination"></div>
        </div>
    </div>
</section>

<!-- ============  FAQ  ============ -->
<section class="fs-faq" id="faq">
    <div class="container">
        <div class="fs-section-header" data-aos="fade-up">
            <span class="fs-section-header__badge"><i class="fas fa-circle-question"></i> FAQ</span>
            <h2 class="fs-section-header__title">Frequently Asked <span class="text-gradient">Questions</span></h2>
        </div>

        <div class="fs-faq__list" data-aos="fade-up" data-aos-delay="200">
            <div class="fs-faq__item">
                <button class="fs-faq__question" aria-expanded="false">
                    <span>How fast is the delivery?</span>
                    <i class="fas fa-plus"></i>
                </button>
                <div class="fs-faq__answer">
                    <p>Most accounts are delivered instantly after payment confirmation. In rare cases, manual verification may take up to 15 minutes.</p>
                </div>
            </div>
            <div class="fs-faq__item">
                <button class="fs-faq__question" aria-expanded="false">
                    <span>Is it safe to buy accounts?</span>
                    <i class="fas fa-plus"></i>
                </button>
                <div class="fs-faq__answer">
                    <p>Yes! We provide full account credentials and guide you through securing the account with your own email and password. All accounts are verified before listing.</p>
                </div>
            </div>
            <div class="fs-faq__item">
                <button class="fs-faq__question" aria-expanded="false">
                    <span>What payment methods do you accept?</span>
                    <i class="fas fa-plus"></i>
                </button>
                <div class="fs-faq__answer">
                    <p>We accept Visa, MasterCard, PayPal, cryptocurrency (Bitcoin, USDT), and various local payment methods depending on your region.</p>
                </div>
            </div>
            <div class="fs-faq__item">
                <button class="fs-faq__question" aria-expanded="false">
                    <span>Do you offer refunds?</span>
                    <i class="fas fa-plus"></i>
                </button>
                <div class="fs-faq__answer">
                    <p>Yes, we offer a 24-hour money-back guarantee. If the account doesn't match the description, you'll get a full refund — no questions asked.</p>
                </div>
            </div>
            <div class="fs-faq__item">
                <button class="fs-faq__question" aria-expanded="false">
                    <span>Can the account be recovered by the original owner?</span>
                    <i class="fas fa-plus"></i>
                </button>
                <div class="fs-faq__answer">
                    <p>No. We ensure all accounts have their original email changed and all recovery options transferred to you. We also provide a lifetime warranty against recovery attempts.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============  CTA / NEWSLETTER  ============ -->
<section class="fs-cta" id="cta">
    <div class="container">
        <div class="fs-cta__inner" data-aos="zoom-in">
            <div class="fs-cta__particles"></div>
            <h2 class="fs-cta__title">Ready to <span class="text-gradient">Level Up</span>?</h2>
            <p class="fs-cta__desc">Join thousands of gamers who trust Flavor Store. Subscribe to get exclusive deals and early access to new accounts.</p>
            <form class="fs-cta__form" action="#" method="post">
                <div class="fs-cta__input-group">
                    <input type="email" placeholder="Enter your email" required aria-label="Email address">
                    <button type="submit" class="fs-btn fs-btn--gradient">
                        <i class="fas fa-paper-plane"></i> Subscribe
                    </button>
                </div>
            </form>
            <p class="fs-cta__note">No spam, ever. Unsubscribe anytime.</p>
        </div>
    </div>
</section>

<?php get_footer(); ?>
