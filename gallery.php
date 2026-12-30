<?php
require_once __DIR__ . '/config/site.php';

$page_title = 'Photo Gallery | Hotel Trinetra Manali';
$page_description = 'Browse photos of Hotel Trinetra in Manali—guest rooms, lobby, dining spaces, exterior views, and mountain scenery from the property.';
$hero_transparent = true;
$body_class = 'page-gallery';

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>

<main id="main-content">
    <section class="page-hero hero-animate" aria-label="Gallery">
        <div class="hero-media">
            <img
                src="<?= asset('image/Hotel Trinetra Photos (47)-2.jpg') ?>"
                alt="Hotel Trinetra exterior against Manali hills"
                width="1600"
                height="1067"
                fetchpriority="high"
                decoding="async"
            >
        </div>
        <div class="hero-overlay" aria-hidden="true"></div>
        <div class="hero-content">
            <p class="eyebrow">Gallery</p>
            <h1 class="hero-title">Hotel Trinetra in Pictures</h1>
            <p class="hero-text">
                Explore rooms, interiors, and mountain views from our property. Click any photo to view it larger.
            </p>
        </div>
    </section>

    <section class="section section-ivory">
        <div class="container-wide">
            <div class="section-header centered reveal">
                <p class="eyebrow">Property Photographs</p>
                <h2 class="section-title">Moments from Manali</h2>
                <p class="section-lead">All images are original photographs of Hotel Trinetra.</p>
            </div>

            <div class="gallery-grid reveal-stagger">
                <?php foreach ($site['gallery'] as $img): ?>
                    <button
                        type="button"
                        class="gallery-item"
                        data-gallery-item
                        data-full="<?= asset($img['src']) ?>"
                        data-alt="<?= e($img['alt']) ?>"
                        aria-label="<?= e($img['alt']) ?>"
                    >
                        <img
                            src="<?= asset($img['src']) ?>"
                            alt="<?= e($img['alt']) ?>"
                            width="800"
                            height="600"
                            loading="lazy"
                            decoding="async"
                        >
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
