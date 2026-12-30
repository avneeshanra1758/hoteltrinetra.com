<?php
require_once __DIR__ . '/config/site.php';

$room_id = isset($_GET['id']) ? trim((string) $_GET['id']) : '';
$room = $room_id !== '' ? get_room_by_id($room_id) : null;

if (!$room) {
    http_response_code(404);
    $page_title = 'Room Not Found | Hotel Trinetra';
    $page_description = 'The requested room could not be found. Browse available rooms at Hotel Trinetra Manali.';
    $hero_transparent = false;
    $body_class = 'page-room-detail';
    require __DIR__ . '/includes/head.php';
    require __DIR__ . '/includes/header.php';
    ?>
    <main id="main-content">
        <section class="error-page">
            <div>
                <p class="eyebrow">Rooms</p>
                <h1>Room Not Found</h1>
                <p>Please choose a room from our accommodation list.</p>
                <div style="display:flex;flex-wrap:wrap;gap:0.75rem;justify-content:center;margin-top:1.5rem;">
                    <a class="btn btn-gold" href="rooms.php">View All Rooms</a>
                    <a class="btn btn-outline-dark" href="contact.php">Contact Us</a>
                </div>
            </div>
        </section>
    </main>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$page_title = $room['title'] . ' | Hotel Trinetra Manali';
$page_description = $room['description'];
$page_canonical = $site['domain'] . '/room-detail.php?id=' . rawurlencode($room['id']);
$page_og_image = $site['domain'] . '/' . ltrim($room['image'], '/');
$hero_transparent = true;
$body_class = 'page-room-detail';

$wa_room = whatsapp_url(
    $site['whatsapp'],
    "Hello Hotel Trinetra,\n\nI would like to enquire about a room booking.\n\nRoom Preference: " . $room['title'] . "\n\nPlease share the available room options and booking details.\n\nThank you."
);

$gallery = !empty($room['images']) ? $room['images'] : [$room['image']];
$other_rooms = array_values(array_filter(
    $site['rooms'],
    static fn(array $r): bool => ($r['id'] ?? '') !== $room['id']
));

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>

<main id="main-content">
    <section class="page-hero hero-animate" aria-label="<?= e($room['title']) ?>">
        <div class="hero-media">
            <img
                src="<?= asset($room['image']) ?>"
                alt="<?= e($room['title']) ?> at Hotel Trinetra"
                width="1600"
                height="1067"
                fetchpriority="high"
                decoding="async"
            >
        </div>
        <div class="hero-overlay" aria-hidden="true"></div>
        <div class="hero-content">
            <p class="eyebrow">Room Details</p>
            <h1 class="hero-title"><?= e($room['title']) ?></h1>
            <p class="hero-text"><?= e($room['description']) ?></p>
            <div class="hero-actions">
                <a class="btn btn-gold btn-lg" href="<?= e($wa_room) ?>" target="_blank" rel="noopener noreferrer" data-wa-room="<?= e($room['title']) ?>">
                    Enquire on WhatsApp
                </a>
                <a class="btn btn-outline-light btn-lg" href="rooms.php">All Rooms</a>
            </div>
        </div>
    </section>

    <section class="section section-ivory">
        <div class="container room-detail-layout">
            <div class="room-detail-main reveal">
                <div class="room-gallery-main">
                    <img
                        id="room-main-image"
                        src="<?= asset($gallery[0]) ?>"
                        alt="<?= e($room['title']) ?>"
                        width="1200"
                        height="800"
                        decoding="async"
                    >
                </div>
                <?php if (count($gallery) > 1): ?>
                    <div class="room-gallery-thumbs" role="list">
                        <?php foreach ($gallery as $i => $img): ?>
                            <button
                                type="button"
                                class="room-thumb<?= $i === 0 ? ' is-active' : '' ?>"
                                data-room-thumb
                                data-src="<?= asset($img) ?>"
                                aria-label="View photo <?= $i + 1 ?> of <?= e($room['title']) ?>"
                            >
                                <img src="<?= asset($img) ?>" alt="" width="200" height="140" loading="lazy" decoding="async">
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="room-detail-copy">
                    <p class="eyebrow">About This Room</p>
                    <h2 class="section-title"><?= e($room['title']) ?></h2>
                    <p><?= e($room['long_description'] ?? $room['description']) ?></p>
                    <?php if (!empty($room['best_for'])): ?>
                        <p class="room-best-for"><strong>Best for:</strong> <?= e($room['best_for']) ?></p>
                    <?php endif; ?>

                    <?php if (!empty($room['highlights'])): ?>
                        <h3 class="room-subheading">Highlights</h3>
                        <ul class="room-highlight-list">
                            <?php foreach ($room['highlights'] as $item): ?>
                                <li><?= e($item) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>

            <aside class="room-detail-aside reveal">
                <div class="room-aside-card">
                    <h2 class="room-aside-title">Room Amenities</h2>
                    <?php if (!empty($room['amenities'])): ?>
                        <ul class="room-aside-amenities">
                            <?php foreach ($room['amenities'] as $am): ?>
                                <li><?= e($am) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                    <p class="room-aside-note">
                        Prices and live availability are shared on enquiry. Sending a message does not confirm a booking.
                    </p>
                    <div class="room-aside-actions">
                        <a class="btn btn-gold btn-block" href="<?= e($wa_room) ?>" target="_blank" rel="noopener noreferrer" data-wa-room="<?= e($room['title']) ?>">
                            Check Availability
                        </a>
                        <a class="btn btn-outline-dark btn-block" href="<?= e($wa_room) ?>" target="_blank" rel="noopener noreferrer" data-wa-room="<?= e($room['title']) ?>">
                            Enquire for Price
                        </a>
                        <a class="btn btn-outline-dark btn-block" href="<?= e($site['phone_href']) ?>">
                            Call <?= e($site['phone']) ?>
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <?php if ($other_rooms): ?>
    <section class="section section-white">
        <div class="container">
            <div class="section-header reveal">
                <p class="eyebrow">More Rooms</p>
                <h2 class="section-title">You May Also Like</h2>
            </div>
            <div class="rooms-grid reveal-stagger">
                <?php foreach ($other_rooms as $other): ?>
                    <article class="room-card">
                        <div class="room-card-media">
                            <img
                                src="<?= asset($other['image']) ?>"
                                alt="<?= e($other['title']) ?>"
                                width="800"
                                height="600"
                                loading="lazy"
                                decoding="async"
                            >
                        </div>
                        <div class="room-card-body">
                            <h3><?= e($other['title']) ?></h3>
                            <p><?= e($other['description']) ?></p>
                            <div class="room-card-actions">
                                <a class="btn btn-outline-dark" href="<?= e(room_url($other['id'])) ?>">View Details</a>
                                <a class="btn btn-gold" href="#" data-wa-room="<?= e($other['title']) ?>">Enquire</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var main = document.getElementById('room-main-image');
    if (!main) return;
    document.querySelectorAll('[data-room-thumb]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var src = btn.getAttribute('data-src');
            if (!src) return;
            main.src = src;
            document.querySelectorAll('[data-room-thumb]').forEach(function (b) {
                b.classList.toggle('is-active', b === btn);
            });
        });
    });
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
