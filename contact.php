<?php
require_once __DIR__ . '/config/site.php';

$page_title = 'Contact Us | Hotel Trinetra Manali';
$page_description = 'Contact Hotel Trinetra Manali for room booking enquiries. Call, email, or send a WhatsApp enquiry with your check-in dates and guest details.';
$hero_transparent = true;
$body_class = 'page-contact';

$wa_default = whatsapp_url(
    $site['whatsapp'],
    "Hello Hotel Trinetra,\n\nI would like to enquire about a room booking.\n\nPlease share the available room options and booking details.\n\nThank you."
);

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>

<main id="main-content">
    <section class="page-hero hero-animate" aria-label="Contact">
        <div class="hero-media">
            <img
                src="<?= asset('image/Hotel Trinetra Photos (44)-2.jpg') ?>"
                alt="Hotel Trinetra building exterior in Manali"
                width="1600"
                height="1067"
                fetchpriority="high"
                decoding="async"
            >
        </div>
        <div class="hero-overlay" aria-hidden="true"></div>
        <div class="hero-content">
            <p class="eyebrow">Contact Us</p>
            <h1 class="hero-title">We Would Love to Hear From You</h1>
            <p class="hero-text">
                Enquire about rooms and dates by WhatsApp, phone, or email. Our team will help you plan your Manali stay.
            </p>
        </div>
    </section>

    <section class="section section-ivory">
        <div class="container location-grid">
            <div class="location-card reveal">
                <h2 class="section-title" style="font-size:1.75rem;">Get in Touch</h2>
                <ul class="location-list">
                    <li>
                        <span class="label">Phone / WhatsApp</span>
                        <a href="<?= e($site['phone_href']) ?>"><?= e($site['phone']) ?></a>
                    </li>
                    <li>
                        <span class="label">Email</span>
                        <a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a>
                    </li>
                    <li>
                        <span class="label">Address</span>
                        <address><?= e($site['address']) ?></address>
                    </li>
                </ul>
                <div style="display:flex;flex-wrap:wrap;gap:0.75rem;margin-top:1.25rem;">
                    <a class="btn btn-gold" href="<?= e($wa_default) ?>" target="_blank" rel="noopener noreferrer" data-wa-default>Enquire on WhatsApp</a>
                    <a class="btn btn-outline-dark" href="<?= e($site['phone_href']) ?>">Call Now</a>
                    <a class="btn btn-outline-dark" href="<?= e($site['maps_url']) ?>" target="_blank" rel="noopener noreferrer">Get Directions</a>
                </div>
            </div>
            <div class="map-frame map-frame-embed reveal">
                <iframe
                    title="Hotel Trinetra on Google Maps"
                    src="<?= e($site['maps_embed']) ?>"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen
                ></iframe>
            </div>
        </div>
    </section>

    <section class="section section-white" id="enquiry">
        <div class="container" style="max-width:820px;">
            <div class="reveal">
                <?php
                $form_id = 'contact-enquiry';
                $form_title = 'Send a Room Booking Enquiry';
                $form_intro = 'Fill in your details and tap the button below. WhatsApp will open with a ready-to-send message—please send it to reach our team. This does not confirm a booking.';
                require __DIR__ . '/includes/enquiry-form.php';
                ?>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
