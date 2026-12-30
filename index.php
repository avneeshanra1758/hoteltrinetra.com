<?php
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/includes/icons.php';

$page_title = 'Hotel Trinetra | Boutique Stay in Manali';
$page_description = 'Hotel Trinetra in Manali offers comfortable rooms, warm hospitality, and a peaceful mountain setting on Kanyal Road, Rangri. Enquire for room booking via WhatsApp or phone.';
$page_canonical = $site['domain'] . '/';
$hero_transparent = true;
$include_schema = true;
$body_class = 'page-home';

$wa_default = whatsapp_url(
    $site['whatsapp'],
    "Hello Hotel Trinetra,\n\nI would like to enquire about a room booking.\n\nPlease share the available room options and booking details.\n\nThank you."
);

$gallery_preview = [
    $site['gallery'][0],  // deluxe balcony view
    $site['gallery'][1],  // new lobby
    $site['gallery'][3],  // new dining
    $site['gallery'][9],  // standard room
    $site['gallery'][6],  // exterior
    $site['gallery'][12], // deluxe room
];

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>

<main id="main-content">
    <!-- Hero -->
    <section class="hero hero-animate hero-has-video" aria-label="Welcome">
        <div class="hero-media">
            <video
                class="hero-video"
                autoplay
                muted
                loop
                playsinline
                webkit-playsinline
                preload="metadata"
                poster="<?= asset($site['hero_poster']) ?>"
                aria-label="Hotel Trinetra Manali ambience video"
            >
                <source src="<?= asset($site['hero_video']) ?>" type="video/mp4">
            </video>
            <img
                class="hero-fallback-img"
                src="<?= asset($site['hero_poster']) ?>"
                alt="Mountain view from a Hotel Trinetra guest room balcony in Manali"
                width="1600"
                height="1067"
                fetchpriority="high"
                decoding="async"
            >
        </div>
        <div class="hero-overlay" aria-hidden="true"></div>
        <div class="hero-content">
            <p class="eyebrow">Welcome to Hotel Trinetra</p>
            <h1 class="hero-title">Your Peaceful Mountain Escape in Manali</h1>
            <p class="hero-text">
                Settle into comfortable rooms, thoughtful hospitality, and the quiet beauty of the hills—
                a welcoming base for your Manali holiday.
            </p>
            <div class="hero-actions">
                <a class="btn btn-gold btn-lg" href="<?= e($wa_default) ?>" target="_blank" rel="noopener noreferrer" data-wa-default>
                    Enquire for Room Booking
                </a>
                <a class="btn btn-outline-light btn-lg" href="rooms.php">Explore Our Rooms</a>
            </div>
        </div>
        <button class="scroll-indicator" type="button" data-scroll-to="#intro" aria-label="Scroll to introduction">
            <span>Scroll</span>
            <span class="scroll-indicator-line" aria-hidden="true"></span>
        </button>
    </section>

    <!-- Introduction / About -->
    <section class="section section-about" id="intro">
        <div class="about-mountains" aria-hidden="true"></div>
        <div class="container about-layout">
            <div class="about-visual reveal">
                <div class="about-visual-frame">
                    <img
                        src="<?= asset('image/new/lobby-2.jpg') ?>"
                        alt="Hotel Trinetra lobby with reception desk and lounge seating"
                        width="900"
                        height="1125"
                        loading="lazy"
                        decoding="async"
                    >
                    <div class="about-logo-badge">
                        <img
                            src="<?= asset($site['logo']) ?>"
                            alt="<?= e($site['name']) ?>"
                            class="about-logo-img"
                            width="160"
                            height="48"
                        >
                        <span class="about-logo-place">Manali</span>
                    </div>
                </div>
            </div>

            <div class="about-content reveal">
                <p class="about-kicker">
                    <span class="about-kicker-line" aria-hidden="true"></span>
                    About the Hotel
                    <span class="about-kicker-line" aria-hidden="true"></span>
                </p>
                <h2 class="about-heading">A Peaceful Stay in the Heart of Manali</h2>
                <div class="about-text">
                    <p>
                        Nestled amidst the serene mountains of Manali, Hotel Trinetra offers a calm and comfortable stay
                        for travellers seeking peace, nature, and genuine hospitality.
                    </p>
                    <p>
                        Blending modern comfort with warm Himachali hospitality, we welcome you to experience a restful
                        mountain escape—whether you are visiting as a couple, with family, or with friends.
                    </p>
                </div>

                <div class="about-divider" aria-hidden="true">
                    <svg class="about-divider-leaf" viewBox="0 0 24 24" fill="currentColor" width="18" height="18">
                        <path d="M12 2c2.8 4.2 8 5.5 8 10.2 0 4.2-3.6 7.8-8 7.8S4 16.4 4 12.2C4 7.5 9.2 6.2 12 2z"/>
                    </svg>
                </div>

                <div class="about-stats">
                    <div class="about-stat">
                        <span class="about-stat-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 21s7-5.2 7-11a7 7 0 1 0-14 0c0 5.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                        </span>
                        <strong>Location</strong>
                        <span>Manali, Himachal Pradesh</span>
                    </div>
                    <div class="about-stat">
                        <span class="about-stat-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="m3 18 6-9 4 5 3-4 5 8H3z"/></svg>
                        </span>
                        <strong>Kanyal Road</strong>
                        <span>Scenic &amp; Convenient</span>
                    </div>
                    <div class="about-stat">
                        <span class="about-stat-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M6.5 4.5 9 7l-1.5 2.5c1.5 2.5 3.5 4.5 6 6L16 14l2.5 2.5c-.8 1.5-2.8 2.5-4.5 2.5C8.5 19 5 15.5 5 9c0-1.7 1-3.7 1.5-4.5z"/></svg>
                        </span>
                        <strong>Enquiries</strong>
                        <span>We're Here to Help</span>
                    </div>
                </div>

                <a class="btn btn-about-cta" href="about.php">
                    Discover Our Hotel
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Rooms -->
    <section class="section section-rooms" id="rooms-preview">
        <div class="rooms-bg" aria-hidden="true"></div>

        <div class="container rooms-container">
            <div class="rooms-header reveal">
                <p class="rooms-kicker">
                    <span class="rooms-kicker-line" aria-hidden="true"></span>
                    Rooms &amp; Accommodation
                    <span class="rooms-kicker-line" aria-hidden="true"></span>
                </p>
                <div class="rooms-title-row">
                    <h2 class="rooms-heading">
                        Spaces Made for Restful
                        <em>Mountain Nights</em>
                    </h2>
                </div>
                <p class="rooms-lead">
                    Browse our guest rooms below. Share your preferred dates on WhatsApp to check availability and pricing—
                    we do not list rates online so every enquiry gets personal attention.
                </p>
            </div>

            <div class="rooms-grid rooms-grid-2 rooms-grid-premium reveal-stagger">
                <?php foreach ($site['rooms'] as $room): ?>
                    <article class="room-card room-card-premium">
                        <div class="room-card-media">
                            <?php if (!empty($room['popular'])): ?>
                                <span class="room-badge">★ Most Popular</span>
                            <?php endif; ?>
                            <img
                                src="<?= asset($room['image']) ?>"
                                alt="<?= e($room['title']) ?> at Hotel Trinetra"
                                width="800"
                                height="600"
                                loading="lazy"
                                decoding="async"
                            >
                        </div>
                        <div class="room-card-body">
                            <h3><?= e($room['title']) ?></h3>
                            <p><?= e($room['description']) ?></p>
                            <?php if (!empty($room['amenities'])): ?>
                                <ul class="room-amenity-grid">
                                    <?php foreach (array_slice($room['amenities'], 0, 6) as $am): ?>
                                        <li>
                                            <span class="room-amenity-icon"><?= amenity_icon_svg(amenity_icon_key($am)) ?></span>
                                            <span><?= e($am) ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                            <div class="room-card-actions">
                                <a class="btn btn-room-primary" href="#" data-wa-room="<?= e($room['title']) ?>">Enquire for Price <span aria-hidden="true">→</span></a>
                                <a class="btn btn-room-secondary" href="<?= e(room_url($room['id'])) ?>">View Details <span aria-hidden="true">→</span></a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="section-cta-row rooms-footer-cta">
                <a class="btn btn-room-all" href="rooms.php">View All Rooms <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>

    <!-- Why Choose -->
    <section class="section section-ivory">
        <div class="container">
            <div class="section-header centered reveal">
                <p class="eyebrow">Why Choose Us</p>
                <h2 class="section-title">Why Guests Choose Hotel Trinetra</h2>
                <p class="section-lead">
                    A peaceful setting, welcoming service, and comfortable rooms—simple essentials for a memorable Manali stay.
                </p>
            </div>
            <div class="feature-grid reveal-stagger">
                <?php foreach ($site['why_choose'] as $item): ?>
                    <article class="feature-card">
                        <div class="feature-icon"><?= icon_svg($item['icon']) ?></div>
                        <h3><?= e($item['title']) ?></h3>
                        <p><?= e($item['text']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Instagram Reels -->
    <?php $ig_clips = instagram_clips_for_home(); ?>
    <style>
      /* Critical Instagram layout — centered, no page stretch */
      #instagram.section-instagram{width:100%;max-width:100%;overflow-x:hidden;box-sizing:border-box}
      #instagram .ig-carousel{width:100%;max-width:720px;margin:1.25rem auto 1.5rem;position:relative;padding:0 46px;box-sizing:border-box;overflow:hidden}
      #instagram .ig-reels-wrap{width:100%;max-width:100%;overflow-x:auto;overflow-y:hidden;text-align:center;-webkit-overflow-scrolling:touch;scroll-snap-type:x mandatory;scrollbar-width:none;touch-action:pan-x}
      #instagram .ig-reels-wrap::-webkit-scrollbar{display:none}
      #instagram .ig-reels-track{display:inline-flex;flex-flow:row nowrap;gap:18px;padding:8px 0 16px;box-sizing:border-box;vertical-align:top;text-align:left}
      #instagram .ig-reel-card{flex:0 0 175px;width:175px;scroll-snap-align:center;box-sizing:border-box}
      #instagram .ig-reel-frame{position:relative;width:100%;height:312px;border-radius:16px;overflow:hidden;background:#0f1a17;border:1px solid rgba(197,164,109,.28);box-shadow:0 12px 28px rgba(15,42,36,.16)}
      #instagram .ig-reel-video,#instagram .ig-reel-embed{position:absolute;left:0;top:0;right:0;bottom:0;width:100%!important;height:100%!important;border:0;object-fit:cover;background:#0f1a17}
      #instagram .ig-nav{position:absolute;top:50%;transform:translateY(-60%);z-index:3;width:42px;height:42px;border:0;border-radius:50%;background:rgba(15,42,36,.9);color:#fff;cursor:pointer;display:grid;place-items:center;box-shadow:0 6px 16px rgba(0,0,0,.2)}
      #instagram .ig-nav-prev{left:0}#instagram .ig-nav-next{right:0}
      @media (max-width:768px){
        #instagram .ig-carousel{padding:0 38px}
        #instagram .ig-reel-card{flex:0 0 158px;width:158px}
        #instagram .ig-reel-frame{height:282px}
        #instagram .ig-nav{width:34px;height:34px}
      }
    </style>
    <section class="section section-instagram is-visible" id="instagram" aria-label="Instagram videos" data-ig-section>
        <div class="container">
            <div class="section-header centered">
                <p class="eyebrow">Follow Our Journey</p>
                <h2 class="section-title">Moments from Instagram</h2>
                <p class="section-lead">
                    Watch life at Hotel Trinetra—guest smiles, mountain mornings, and warm hospitality from
                    <a href="<?= e($site['instagram']) ?>" target="_blank" rel="noopener noreferrer"><?= e($site['instagram_handle']) ?></a>.
                </p>
            </div>

            <?php if (!empty($ig_clips)): ?>
            <div class="ig-carousel" data-ig-carousel>
                <button type="button" class="ig-nav ig-nav-prev" data-ig-prev aria-label="Previous reel">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m15 6-6 6 6 6"/></svg>
                </button>
                <button type="button" class="ig-nav ig-nav-next" data-ig-next aria-label="Next reel">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
                </button>

                <div class="ig-reels-wrap" data-ig-reels>
                    <div class="ig-reels-track" data-ig-track>
                        <?php foreach ($ig_clips as $clip): ?>
                            <article class="ig-reel-card">
                                <div class="ig-reel-frame">
                                    <?php if (!empty($clip['has_local'])): ?>
                                        <video
                                            class="ig-reel-video"
                                            muted
                                            loop
                                            playsinline
                                            webkit-playsinline
                                            autoplay
                                            preload="metadata"
                                            <?php if (!empty($clip['has_poster'])): ?>poster="<?= asset($clip['poster']) ?>"<?php endif; ?>
                                            data-ig-video
                                            aria-label="<?= e($clip['title']) ?>"
                                        >
                                            <source src="<?= asset($clip['src']) ?>" type="video/mp4">
                                        </video>
                                        <button
                                            type="button"
                                            class="ig-reel-mute is-muted"
                                            data-ig-mute
                                            aria-label="Unmute video"
                                            aria-pressed="true"
                                        >
                                            <span class="ig-mute-icon ig-mute-icon--off" aria-hidden="true">
                                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7">
                                                    <path d="M11 5 6 9H3v6h3l5 4V5z"/>
                                                    <path d="m16 9 5 5M21 9l-5 5"/>
                                                </svg>
                                            </span>
                                            <span class="ig-mute-icon ig-mute-icon--on" aria-hidden="true">
                                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7">
                                                    <path d="M11 5 6 9H3v6h3l5 4V5z"/>
                                                    <path d="M15.5 8.5a5 5 0 0 1 0 7"/>
                                                    <path d="M18.5 6a8.5 8.5 0 0 1 0 12"/>
                                                </svg>
                                            </span>
                                        </button>
                                    <?php else: ?>
                                        <iframe
                                            class="ig-reel-embed"
                                            src="<?= e($clip['embed']) ?>"
                                            title="<?= e($clip['title']) ?>"
                                            loading="lazy"
                                            allowfullscreen
                                            scrolling="no"
                                        ></iframe>
                                    <?php endif; ?>
                                    <a
                                        class="ig-reel-open"
                                        href="<?= e($clip['url']) ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="Open reel on Instagram"
                                    >
                                        <span class="ig-reel-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7">
                                                <rect x="3" y="3" width="18" height="18" rx="5"/>
                                                <circle cx="12" cy="12" r="4"/>
                                                <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
                                            </svg>
                                        </span>
                                    </a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div class="section-cta-row">
                <a class="btn btn-outline-dark" href="<?= e($site['instagram']) ?>" target="_blank" rel="noopener noreferrer">
                    Follow on Instagram
                </a>
            </div>
        </div>
    </section>

    <!-- Gallery preview -->
    <section class="section section-white">
        <div class="container">
            <div class="section-header reveal">
                <p class="eyebrow">Gallery</p>
                <h2 class="section-title">A Glimpse of Hotel Trinetra</h2>
                <p class="section-lead">Rooms, interiors, and mountain views from the property.</p>
            </div>
            <div class="gallery-grid gallery-grid--preview reveal-stagger">
                <?php foreach ($gallery_preview as $img): ?>
                    <button
                        type="button"
                        class="gallery-item"
                        data-gallery-item
                        data-full="<?= asset($img['src']) ?>"
                        data-alt="<?= e($img['alt']) ?>"
                        aria-label="<?= e($img['alt']) ?>"
                    >
                        <img src="<?= asset($img['src']) ?>" alt="<?= e($img['alt']) ?>" width="800" height="600" loading="lazy" decoding="async">
                    </button>
                <?php endforeach; ?>
            </div>
            <div class="section-cta-row">
                <a class="btn btn-outline-dark" href="gallery.php">Open Full Gallery</a>
            </div>
        </div>
    </section>

    <!-- Manali Experience -->
    <section class="section section-experience" id="manali-experience">
        <div class="experience-bg" aria-hidden="true"></div>

        <div class="container experience-layout">
            <div class="experience-copy reveal">
                <p class="experience-kicker">
                    <span class="experience-kicker-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="m3 18 6-9 4 5 3-4 5 8H3z"/></svg>
                    </span>
                    <span class="experience-kicker-line" aria-hidden="true"></span>
                    Manali Experience
                    <span class="experience-kicker-line" aria-hidden="true"></span>
                </p>

                <h2 class="experience-heading">
                    Your Mountain Getaway
                    <em>Starts Here</em>
                </h2>

                <div class="experience-text">
                    <p>
                        Manali is known for crisp air, forested slopes, and a relaxed pace that invites you to slow down.
                        Hotel Trinetra offers a comfortable place to return to after days spent outdoors.
                    </p>
                    <p>
                        From our location on Kanyal Road in the Rangri–Simsa area, you can plan day trips across the region
                        and come back to a calm room, warm hospitality, and space to unwind.
                    </p>
                </div>

                <p class="experience-location">
                    <span class="experience-location-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 21s7-5.2 7-11a7 7 0 1 0-14 0c0 5.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    </span>
                    Located on Kanyal Road, Rangri · Simsa Village, Manali
                </p>

                <div class="experience-features">
                    <div class="experience-feature">
                        <span class="experience-feature-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="m3 18 6-9 4 5 3-4 5 8H3z"/></svg>
                        </span>
                        <span>Stunning Mountain Views</span>
                    </div>
                    <div class="experience-feature">
                        <span class="experience-feature-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 18V9a2 2 0 0 1 2-2h4a3 3 0 0 1 3 3v1h7a2 2 0 0 1 2 2v5M3 14h18"/></svg>
                        </span>
                        <span>Comfortable Rooms</span>
                    </div>
                    <div class="experience-feature">
                        <span class="experience-feature-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M8 9h8v8H8z"/><path d="M10 9V7a2 2 0 0 1 4 0v2M9 21h6"/></svg>
                        </span>
                        <span>Warm Hospitality &amp; Relaxation</span>
                    </div>
                    <div class="experience-feature">
                        <span class="experience-feature-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 21s7-5.2 7-11a7 7 0 1 0-14 0c0 5.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                        </span>
                        <span>Prime Location in Manali</span>
                    </div>
                </div>

                <a class="btn btn-experience" href="contact.php">
                    Plan Your Stay
                    <span aria-hidden="true">→</span>
                </a>
            </div>

            <div class="experience-visual reveal">
                <div class="experience-stack">
                    <div class="experience-stack-back">
                        <img
                            src="<?= asset('image/Hotel Trinetra Photos (40)-2.jpg') ?>"
                            alt="Mountain view from Hotel Trinetra"
                            width="700"
                            height="900"
                            loading="lazy"
                            decoding="async"
                        >
                        <span class="experience-stack-label">Manali</span>
                    </div>
                    <div class="experience-stack-front">
                        <img
                            src="<?= asset('image/new/dining-3.jpg') ?>"
                            alt="Hotel Trinetra dining space with warm ambience"
                            width="900"
                            height="700"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="section section-testimonials" id="testimonials">
        <div class="testimonials-bg" aria-hidden="true"></div>
        <div class="container">
            <div class="section-header centered reveal">
                <p class="eyebrow">Guest Words</p>
                <h2 class="section-title">What Our Guests Say</h2>
                <p class="section-lead">
                    Warm stays, helpful hosts, and peaceful mountain mornings—here’s what travellers share about Hotel Trinetra.
                </p>
            </div>

            <div class="testimonials-grid reveal-stagger">
                <?php foreach ($site['testimonials'] as $item): ?>
                    <article class="testimonial-card">
                        <span class="testimonial-quote-mark" aria-hidden="true">“</span>
                        <p class="testimonial-text"><?= e($item['quote']) ?></p>
                        <div class="testimonial-author">
                            <span class="testimonial-avatar" aria-hidden="true">
                                <?= e(initial_letter($item['name'])) ?>
                            </span>
                            <div>
                                <strong><?= e($item['name']) ?></strong>
                                <span>
                                    <?= e($item['place']) ?>
                                    <?php if (!empty($item['stay'])): ?>
                                        · <?= e($item['stay']) ?>
                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Guest CTA -->
    <section class="section section-white">
        <div class="container">
            <div class="cta-banner reveal">
                <div class="cta-banner-media">
                    <img
                        src="<?= asset('image/new/dining-1.jpg') ?>"
                        alt="Hotel Trinetra dining area with warm lighting"
                        width="1400"
                        height="700"
                        loading="lazy"
                        decoding="async"
                    >
                </div>
                <div class="cta-banner-overlay" aria-hidden="true"></div>
                <div class="cta-banner-content">
                    <p class="eyebrow">Book Your Dates</p>
                    <h2>Make Your Manali Stay Special</h2>
                    <p>Planning a trip to Manali? Contact our team to enquire about your preferred dates and room options.</p>
                    <div class="cta-banner-actions">
                        <a class="btn btn-gold" href="<?= e($wa_default) ?>" target="_blank" rel="noopener noreferrer" data-wa-default>Enquire on WhatsApp</a>
                        <a class="btn btn-outline-light" href="<?= e($site['phone_href']) ?>">Call the Hotel</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Location -->
    <section class="section section-ivory" id="location">
        <div class="container">
            <div class="section-header reveal">
                <p class="eyebrow">Find Us</p>
                <h2 class="section-title">Location</h2>
                <p class="section-lead">Visit us in the Rangri–Simsa area of Manali.</p>
            </div>
            <div class="location-grid reveal">
                <div class="location-card">
                    <h3>Hotel Trinetra</h3>
                    <ul class="location-list">
                        <li>
                            <span class="label">Address</span>
                            <address><?= e($site['address']) ?></address>
                        </li>
                        <li>
                            <span class="label">Phone</span>
                            <a href="<?= e($site['phone_href']) ?>"><?= e($site['phone']) ?></a>
                        </li>
                        <li>
                            <span class="label">Email</span>
                            <a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a>
                        </li>
                    </ul>
                    <div style="display:flex;flex-wrap:wrap;gap:0.75rem;margin-top:1.25rem;">
                        <a class="btn btn-gold" href="<?= e($site['maps_url']) ?>" target="_blank" rel="noopener noreferrer">Get Directions</a>
                        <a class="btn btn-outline-dark" href="<?= e($wa_default) ?>" target="_blank" rel="noopener noreferrer" data-wa-default>WhatsApp</a>
                    </div>
                </div>
                <div class="map-frame map-frame-embed">
                    <iframe
                        title="Hotel Trinetra on Google Maps"
                        src="<?= e($site['maps_embed']) ?>"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen
                    ></iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Enquiry form -->
    <section class="section section-white" id="enquiry">
        <div class="container" style="max-width:820px;">
            <div class="reveal">
                <?php
                $form_id = 'home-enquiry';
                $form_title = 'Enquire About Your Stay';
                require __DIR__ . '/includes/enquiry-form.php';
                ?>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
