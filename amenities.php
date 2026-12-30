<?php
require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/includes/icons.php';

$page_title = 'Amenities | Hotel Trinetra Manali';
$page_description = 'Discover amenities at Hotel Trinetra Manali—comfortable rooms, lobby, dining space, parking, mountain-view balconies, and easy WhatsApp booking enquiries.';
$hero_transparent = true;
$body_class = 'page-amenities';

$wa_default = whatsapp_url(
    $site['whatsapp'],
    "Hello Hotel Trinetra,\n\nI would like to enquire about a room booking.\n\nPlease share the available room options and booking details.\n\nThank you."
);

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>

<main id="main-content">
    <section class="page-hero hero-animate" aria-label="Amenities">
        <div class="hero-media">
            <img
                src="<?= asset('image/Hotel Trinetra Photos (36)-2.jpg') ?>"
                alt="Dining space at Hotel Trinetra with mountain greenery views"
                width="1600"
                height="1067"
                fetchpriority="high"
                decoding="async"
            >
        </div>
        <div class="hero-overlay" aria-hidden="true"></div>
        <div class="hero-content">
            <p class="eyebrow">Amenities</p>
            <h1 class="hero-title">Thoughtful Comforts for Your Stay</h1>
            <p class="hero-text">
                Facilities and features you can expect at Hotel Trinetra—based on what is available at the property.
            </p>
        </div>
    </section>

    <section class="section section-ivory">
        <div class="container">
            <div class="section-header centered reveal">
                <p class="eyebrow">What We Offer</p>
                <h2 class="section-title">Amenities &amp; Facilities</h2>
                <p class="section-lead">
                    The items below reflect spaces and features visible at the hotel. For specific requests,
                    please mention them when you enquire.
                </p>
            </div>

            <div class="amenities-grid reveal-stagger">
                <?php foreach ($site['amenities'] as $item): ?>
                    <article class="feature-card">
                        <div class="feature-icon"><?= icon_svg($item['icon']) ?></div>
                        <h3><?= e($item['title']) ?></h3>
                        <p><?= e($item['text']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section section-white">
        <div class="container about-split">
            <div class="stack-images reveal">
                <img
                    src="<?= asset('image/new/lobby-2.jpg') ?>"
                    alt="Lobby seating at Hotel Trinetra"
                    width="1000"
                    height="625"
                    loading="lazy"
                    decoding="async"
                >
                <img
                    src="<?= asset('image/Hotel Trinetra Photos (28).jpg') ?>"
                    alt="Guest room with seating and ensuite bathroom"
                    width="1000"
                    height="625"
                    loading="lazy"
                    decoding="async"
                >
            </div>
            <div class="content-prose reveal">
                <p class="eyebrow">Guest Comfort</p>
                <h2 class="section-title">Designed for Easy Mountain Stays</h2>
                <p>
                    From the reception lobby to your guest room, Hotel Trinetra focuses on practical comfort—
                    quality bedding, seating areas, in-room essentials, and shared spaces where you can relax.
                </p>
                <p>
                    Select rooms include balconies with views of the surrounding hills. On-site parking and
                    elevator access support a smoother arrival with luggage.
                </p>
                <p style="margin-top:1.5rem;">
                    <a class="btn btn-gold" href="<?= e($wa_default) ?>" target="_blank" rel="noopener noreferrer" data-wa-default>Enquire on WhatsApp</a>
                    <a class="btn btn-outline-dark" href="contact.php" style="margin-left:0.5rem;">Contact Us</a>
                </p>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
