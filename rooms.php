<?php
require_once __DIR__ . '/config/site.php';

$page_title = 'Rooms & Accommodation | Hotel Trinetra Manali';
$page_description = 'Explore guest rooms at Hotel Trinetra Manali. Enquire on WhatsApp for availability, pricing, and room options for your preferred dates.';
$hero_transparent = true;
$body_class = 'page-rooms';

$wa_default = whatsapp_url(
    $site['whatsapp'],
    "Hello Hotel Trinetra,\n\nI would like to enquire about a room booking.\n\nPlease share the available room options and booking details.\n\nThank you."
);

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>

<main id="main-content">
    <section class="page-hero hero-animate" aria-label="Rooms">
        <div class="hero-media">
            <img
                src="<?= asset('image/Hotel Trinetra Photos (40)-2.jpg') ?>"
                alt="Deluxe Room with balcony at Hotel Trinetra Manali"
                width="1600"
                height="1067"
                fetchpriority="high"
                decoding="async"
            >
        </div>
        <div class="hero-overlay" aria-hidden="true"></div>
        <div class="hero-content">
            <p class="eyebrow">Rooms &amp; Accommodation</p>
            <h1 class="hero-title">Rest Well in the Mountains</h1>
            <p class="hero-text">
                Comfortable guest rooms with modern essentials. Contact us to check availability and pricing for your dates—
                we respond personally on WhatsApp and phone.
            </p>
        </div>
    </section>

    <section class="section section-ivory">
        <div class="container">
            <div class="section-header reveal">
                <p class="eyebrow">Our Rooms</p>
                <h2 class="section-title">Choose a Room That Suits Your Stay</h2>
                <p class="section-lead">
                    Room titles below describe the spaces shown in our photographs. Amenities listed are based on
                    what is visible in the property images. Prices and live availability are shared on enquiry.
                </p>
            </div>

            <div class="rooms-grid rooms-grid-2" style="margin-bottom:3rem;">
                <?php foreach ($site['rooms'] as $room): ?>
                    <article class="room-card reveal" id="<?= e($room['id']) ?>">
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
                                <ul class="room-amenities">
                                    <?php foreach ($room['amenities'] as $am): ?>
                                        <li><?= e($am) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                            <div class="room-card-actions">
                                <a class="btn btn-outline-dark" href="<?= e(room_url($room['id'])) ?>">View Details</a>
                                <a class="btn btn-gold" href="#" data-wa-room="<?= e($room['title']) ?>">Enquire for Price</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="enquiry-block reveal" style="max-width:820px;margin-inline:auto;">
                <p class="section-lead" style="margin-bottom:1rem;">
                    Prefer to send full details? Use the enquiry form on our contact page, or message us directly.
                </p>
                <div style="display:flex;flex-wrap:wrap;gap:0.75rem;">
                    <a class="btn btn-gold" href="<?= e($wa_default) ?>" target="_blank" rel="noopener noreferrer" data-wa-default>Enquire on WhatsApp</a>
                    <a class="btn btn-outline-dark" href="contact.php">Open Enquiry Form</a>
                    <a class="btn btn-outline-dark" href="<?= e($site['phone_href']) ?>">Call <?= e($site['phone']) ?></a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
