<?php
if (!isset($site)) {
    require_once __DIR__ . '/../config/site.php';
}
$wa_footer = whatsapp_url(
    $site['whatsapp'],
    "Hello Hotel Trinetra,\n\nI would like to enquire about a room booking.\n\nPlease share the available room options and booking details.\n\nThank you."
);
$year = (int) date('Y');
?>
<footer class="site-footer">
    <div class="footer-ornament" aria-hidden="true"></div>

    <div class="container footer-top">
        <div class="footer-brand">
            <a href="index.php" class="footer-logo-link">
                <img src="<?= asset($site['logo']) ?>" alt="<?= e($site['name']) ?>" class="footer-logo" width="200" height="60">
            </a>
            <p class="footer-intro">
                <?= e($site['name']) ?> welcomes you to a comfortable stay in Manali.
                Enquire with our team for rooms, dates, and a peaceful mountain getaway.
            </p>
            <div class="footer-cta-row">
                <a class="btn btn-gold btn-sm" href="<?= e($wa_footer) ?>" target="_blank" rel="noopener noreferrer" data-wa-default>
                    Enquire on WhatsApp
                </a>
                <a class="btn btn-footer-outline btn-sm" href="<?= e($site['phone_href']) ?>">
                    Call Now
                </a>
            </div>
        </div>

        <div class="footer-grid">
            <div class="footer-col">
                <h3 class="footer-heading">Explore</h3>
                <ul class="footer-links">
                    <?php foreach ($site['nav'] as $item): ?>
                        <li><a href="<?= e($item['href']) ?>"><?= e($item['label']) ?></a></li>
                    <?php endforeach; ?>
                    <li><a href="privacy-policy.php">Privacy Policy</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h3 class="footer-heading">Contact</h3>
                <ul class="footer-contact">
                    <li>
                        <span class="footer-label">Phone</span>
                        <a href="<?= e($site['phone_href']) ?>"><?= e($site['phone']) ?></a>
                    </li>
                    <li>
                        <span class="footer-label">WhatsApp</span>
                        <a href="<?= e($wa_footer) ?>" target="_blank" rel="noopener noreferrer"><?= e($site['whatsapp_display']) ?></a>
                    </li>
                    <li>
                        <span class="footer-label">Email</span>
                        <a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a>
                    </li>
                </ul>
            </div>

            <div class="footer-col">
                <h3 class="footer-heading">Visit Us</h3>
                <address class="footer-address">
                    <?= e($site['address']) ?>
                </address>
                <a class="footer-map-link" href="<?= e($site['maps_url']) ?>" target="_blank" rel="noopener noreferrer">
                    Get Directions →
                </a>
                <?php if (!empty($site['instagram'])): ?>
                    <a class="footer-map-link" href="<?= e($site['instagram']) ?>" target="_blank" rel="noopener noreferrer" style="display:inline-block;margin-top:0.65rem;">
                        Instagram <?= e($site['instagram_handle'] ?? '') ?> →
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="container footer-map-wrap">
        <div class="footer-map-head">
            <h3 class="footer-heading footer-map-heading">Find Us on the Map</h3>
            <a class="footer-map-open" href="<?= e($site['maps_url']) ?>" target="_blank" rel="noopener noreferrer">Open in Google Maps</a>
        </div>
        <div class="footer-map">
            <iframe
                title="Hotel Trinetra location on Google Maps"
                src="<?= e($site['maps_embed']) ?>"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen
            ></iframe>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <p>&copy; <?= $year ?> <?= e($site['name']) ?>. All rights reserved.</p>
            <p class="footer-tagline"><?= e($site['tagline']) ?></p>
        </div>
    </div>
</footer>

<?php require __DIR__ . '/whatsapp.php'; ?>

<script>
    window.HOTEL_TRINETRA = {
        whatsapp: <?= json_encode($site['whatsapp']) ?>,
        hotelName: <?= json_encode($site['name']) ?>
    };
</script>
<script src="<?= asset('assets/js/whatsapp.js') ?>" defer></script>
<script src="<?= asset('assets/js/gallery.js') ?>" defer></script>
<script src="<?= asset('assets/js/main.js') ?>" defer></script>
</body>
</html>
