<?php
http_response_code(404);
require_once __DIR__ . '/config/site.php';

$page_title = 'Page Not Found | Hotel Trinetra';
$page_description = 'The page you requested could not be found. Return to Hotel Trinetra Manali homepage or contact us for room enquiries.';
$hero_transparent = false;
$body_class = 'page-404';

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>

<main id="main-content">
    <section class="error-page">
        <div>
            <p class="eyebrow">Error 404</p>
            <h1>Page Not Found</h1>
            <p>The page you are looking for may have been moved or no longer exists.</p>
            <div style="display:flex;flex-wrap:wrap;gap:0.75rem;justify-content:center;margin-top:1.5rem;">
                <a class="btn btn-gold" href="index.php">Back to Home</a>
                <a class="btn btn-outline-dark" href="contact.php">Contact Us</a>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
