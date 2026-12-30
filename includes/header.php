<?php
if (!isset($site)) {
    require_once __DIR__ . '/../config/site.php';
}
$wa_default = whatsapp_url(
    $site['whatsapp'],
    "Hello Hotel Trinetra,\n\nI would like to enquire about a room booking.\n\nPlease share the available room options and booking details.\n\nThank you."
);
?>
<header class="site-header" id="site-header" data-transparent="<?= !empty($hero_transparent) ? 'true' : 'false' ?>">
    <?php if (!empty($site['marquee'])): ?>
    <div class="site-marquee" aria-label="Hotel announcements">
        <div class="site-marquee-track">
            <?php for ($loop = 0; $loop < 2; $loop++): ?>
                <div class="site-marquee-group" <?= $loop === 1 ? 'aria-hidden="true"' : '' ?>>
                    <?php foreach ($site['marquee'] as $msg): ?>
                        <span class="site-marquee-item">
                            <span class="site-marquee-dot" aria-hidden="true"></span>
                            <?= e($msg) ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            <?php endfor; ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="header-main">
        <div class="header-inner">
            <a class="brand" href="index.php" aria-label="<?= e($site['name']) ?> — Home">
                <img src="<?= asset($site['logo']) ?>" alt="<?= e($site['name']) ?>" class="brand-logo" width="220" height="66">
            </a>

            <nav class="main-nav" id="main-nav" aria-label="Primary">
                <div class="nav-drawer-head">
                    <img src="<?= asset($site['logo']) ?>" alt="" class="nav-drawer-logo" width="160" height="48">
                    <p class="nav-drawer-tag"><?= e($site['tagline']) ?></p>
                </div>

                <ul class="nav-list">
                    <?php foreach ($site['nav'] as $item): ?>
                        <li>
                            <a href="<?= e($item['href']) ?>" class="nav-link<?= is_active($item['href']) ? ' is-active' : '' ?>">
                                <?= e($item['label']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="nav-drawer-cta">
                    <a class="btn btn-gold btn-nav-cta" href="<?= e($wa_default) ?>" target="_blank" rel="noopener noreferrer" data-wa-default>
                        Enquire on WhatsApp
                    </a>
                    <a class="btn btn-outline-light btn-nav-call" href="<?= e($site['phone_href']) ?>">
                        Call <?= e($site['phone']) ?>
                    </a>
                </div>
            </nav>

            <div class="header-actions">
                <a class="header-call" href="<?= e($site['phone_href']) ?>" aria-label="Call Hotel Trinetra">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M6.5 4.5 9 7l-1.5 2.5c1.5 2.5 3.5 4.5 6 6L16 14l2.5 2.5c-.8 1.5-2.8 2.5-4.5 2.5C8.5 19 5 15.5 5 9c0-1.7 1-3.7 1.5-4.5z"/></svg>
                </a>
                <a class="btn btn-gold btn-header-cta" href="<?= e($wa_default) ?>" target="_blank" rel="noopener noreferrer" data-wa-default>
                    <svg class="btn-wa-icon" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12.04 2a9.9 9.9 0 0 0-8.5 14.9L2 22l5.25-1.38A9.9 9.9 0 1 0 12.04 2zm5.76 14.05c-.24.68-1.4 1.24-1.95 1.32-.5.07-1.14.1-1.84-.12-.42-.12-.97-.3-1.66-.58-2.92-1.26-4.82-4.2-4.97-4.4-.14-.2-1.18-1.57-1.18-3s.74-2.12 1-2.41c.26-.29.57-.36.76-.36h.55c.18 0 .42-.07.65.5.24.58.82 2 .89 2.14.07.14.12.31.02.5-.1.2-.15.32-.29.49-.14.17-.3.37-.43.5-.14.14-.29.3-.12.58.16.29.73 1.21 1.57 1.96 1.08.97 2 .1.27 1.4.14.29.45.12.62-.07.16-.2.72-.83.91-1.12.19-.29.38-.24.64-.14.26.1 1.68.79 1.97.94.29.14.48.21.55.33.07.12.07.72-.17 1.4z"/></svg>
                    Enquire on WhatsApp
                </a>
                <button class="nav-toggle" id="nav-toggle" type="button" aria-expanded="false" aria-controls="main-nav" aria-label="Open menu">
                    <span class="nav-toggle-bar"></span>
                    <span class="nav-toggle-bar"></span>
                    <span class="nav-toggle-bar"></span>
                </button>
            </div>
        </div>
    </div>
</header>
<div class="nav-overlay" id="nav-overlay" hidden></div>
