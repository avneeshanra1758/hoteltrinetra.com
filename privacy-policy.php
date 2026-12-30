<?php
require_once __DIR__ . '/config/site.php';

$page_title = 'Privacy Policy | Hotel Trinetra Manali';
$page_description = 'Privacy policy for Hotel Trinetra Manali website. Learn how enquiry information shared via forms and WhatsApp is handled.';
$hero_transparent = false;
$body_class = 'page-privacy';

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>

<main id="main-content">
    <section class="section section-ivory" style="padding-top:calc(var(--header-h) + 3rem);">
        <div class="container content-prose">
            <p class="eyebrow">Legal</p>
            <h1 class="section-title">Privacy Policy</h1>
            <p>Last updated: <?= e(date('F j, Y')) ?></p>

            <p>
                Hotel Trinetra (“we”, “our”, or “us”) respects your privacy. This page explains how information
                you share through this website is used when you enquire about rooms or contact us.
            </p>

            <h2>Information You Provide</h2>
            <p>
                When you use our enquiry form, your details (such as name, phone number, stay dates, number of guests,
                room preference, and message) are used to prepare a WhatsApp message that you send to our hotel team.
                The form does not store submissions in a database on this website.
            </p>

            <h2>WhatsApp, Phone &amp; Email</h2>
            <p>
                If you contact us via WhatsApp, phone, or email, the information you share is used solely to respond
                to your enquiry and assist with booking-related communication.
            </p>

            <h2>Cookies &amp; Analytics</h2>
            <p>
                This website is a static PHP site and does not require an account. If analytics or similar tools are
                added later, this policy will be updated to describe them.
            </p>

            <h2>Third-Party Services</h2>
            <p>
                Links to WhatsApp, Google Maps, and email open third-party services governed by their own privacy policies.
                We encourage you to review those policies when using those services.
            </p>

            <h2>Data Retention</h2>
            <p>
                Enquiry conversations that reach us through WhatsApp, phone, or email may be retained as needed to
                manage guest communication and stay arrangements.
            </p>

            <h2>Your Choices</h2>
            <p>
                You may choose not to submit an enquiry form. You can also contact us directly by phone or email
                without using the website form.
            </p>

            <h2>Contact</h2>
            <p>
                For privacy-related questions, contact us at
                <a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a>
                or <?= e($site['phone']) ?>.
            </p>

            <p>
                Address: <?= e($site['address']) ?>
            </p>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
