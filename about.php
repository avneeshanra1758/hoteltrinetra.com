<?php
require_once __DIR__ . '/config/site.php';

$page_title = 'About Us | Hotel Trinetra Manali';
$page_description = 'Learn about Hotel Trinetra in Manali—comfortable rooms, welcoming hospitality, and a peaceful setting on Kanyal Road, Rangri, Simsa Village.';
$hero_transparent = true;
$body_class = 'page-about';

$wa_default = whatsapp_url(
    $site['whatsapp'],
    "Hello Hotel Trinetra,\n\nI would like to enquire about a room booking.\n\nPlease share the available room options and booking details.\n\nThank you."
);

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>

<main id="main-content">
    <section class="page-hero hero-animate" aria-label="About Hotel Trinetra">
        <div class="hero-media">
            <img
                src="<?= asset('image/new/lobby-2.jpg') ?>"
                alt="Reception desk at Hotel Trinetra Manali"
                width="1600"
                height="1067"
                fetchpriority="high"
                decoding="async"
            >
        </div>
        <div class="hero-overlay" aria-hidden="true"></div>
        <div class="hero-content">
            <p class="eyebrow">About Us</p>
            <h1 class="hero-title">Hospitality Rooted in Warmth</h1>
            <p class="hero-text">
                Hotel Trinetra is a welcoming place to stay in Manali—created for guests who value comfort,
                calm interiors, and genuine care during their mountain holiday.
            </p>
        </div>
    </section>

    <section class="section section-ivory">
        <div class="container about-split">
            <div class="about-split-media reveal">
                <img
                    src="<?= asset('image/new/lobby-1.jpg') ?>"
                    alt="Hotel Trinetra lobby lounge and reception"
                    width="900"
                    height="1125"
                    loading="lazy"
                    decoding="async"
                >
            </div>
            <div class="content-prose reveal">
                <p class="eyebrow">Our Story</p>
                <h2 class="section-title">A Calm Base for Your Manali Visit</h2>
                <p>
                    Located on Kanyal Road in Rangri, Simsa Village, Hotel Trinetra offers guests a comfortable
                    stay amid the green hills of Manali. The property features a bright lobby, thoughtfully finished
                    guest rooms, and spaces designed for rest after days spent outdoors.
                </p>
                <p>
                    We believe good hospitality is simple: clean rooms, helpful hosts, and a peaceful atmosphere
                    where you can unwind. Whether you are arriving for a short escape or a longer holiday,
                    our team is ready to help with room enquiries and make your stay pleasant.
                </p>
                <p>
                    Our interiors blend warm wood tones, soft lighting, and modern comforts—creating an inviting
                    environment that feels both contemporary and at ease in the mountains.
                </p>
            </div>
        </div>
    </section>

    <section class="section section-white">
        <div class="container about-split">
            <div class="content-prose reveal">
                <p class="eyebrow">Our Promise</p>
                <h2 class="section-title">Experience Divine Hospitality</h2>
                <p>
                    Inspired by our name and tagline, we aim to make every guest feel looked after—from the moment
                    you enquire about availability to the day you check out.
                </p>
                <ul>
                    <li>Clear communication for room booking enquiries via WhatsApp, phone, or email</li>
                    <li>Comfortable rooms with modern essentials</li>
                    <li>A welcoming lobby and dining space on the property</li>
                    <li>A quiet mountain setting for restful nights</li>
                </ul>
                <p style="margin-top:1.5rem;">
                    <a class="btn btn-gold" href="<?= e($wa_default) ?>" target="_blank" rel="noopener noreferrer" data-wa-default>Enquire on WhatsApp</a>
                </p>
            </div>
            <div class="stack-images reveal">
                <img
                    src="<?= asset('image/Hotel Trinetra Photos (44)-2.jpg') ?>"
                    alt="Exterior view of Hotel Trinetra with balconies"
                    width="1000"
                    height="625"
                    loading="lazy"
                    decoding="async"
                >
                <img
                    src="<?= asset('image/new/dining-2.jpg') ?>"
                    alt="Dining area at Hotel Trinetra with warm ambience"
                    width="1000"
                    height="625"
                    loading="lazy"
                    decoding="async"
                >
            </div>
        </div>
    </section>

    <section class="section section-ivory">
        <div class="container" style="max-width:820px;">
            <div class="cta-banner reveal" style="min-height:280px;">
                <div class="cta-banner-media">
                    <img
                        src="<?= asset('image/Hotel Trinetra Photos (40)-2.jpg') ?>"
                        alt="Mountain view from Hotel Trinetra"
                        width="1400"
                        height="700"
                        loading="lazy"
                        decoding="async"
                    >
                </div>
                <div class="cta-banner-overlay" aria-hidden="true"></div>
                <div class="cta-banner-content">
                    <h2>Ready to Plan Your Stay?</h2>
                    <p>Tell us your dates and we will share available room options.</p>
                    <div class="cta-banner-actions">
                        <a class="btn btn-gold" href="contact.php">Contact Us</a>
                        <a class="btn btn-outline-light" href="rooms.php">View Rooms</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
