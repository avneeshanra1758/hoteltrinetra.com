<?php
if (!isset($site)) {
    require_once __DIR__ . '/../config/site.php';
}
$wa_float = whatsapp_url(
    $site['whatsapp'],
    "Hello Hotel Trinetra,\n\nI would like to enquire about a room booking.\n\nPlease share the available room options and booking details.\n\nThank you."
);
?>
<a class="floating-wa"
   href="<?= e($wa_float) ?>"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Enquire on WhatsApp"
   data-wa-default
   title="Enquire on WhatsApp">
    <svg class="floating-wa-icon" viewBox="0 0 32 32" aria-hidden="true" focusable="false">
        <path fill="currentColor" d="M16.01 3C9.39 3 4 8.3 4 14.82c0 2.08.56 4.1 1.62 5.9L4 29l8.5-2.22a12.2 12.2 0 0 0 3.51.51c6.62 0 12.01-5.3 12.01-11.82C28.02 8.3 22.63 3 16.01 3zm6.93 16.84c-.29.81-1.7 1.49-2.37 1.58-.61.08-1.38.12-2.23-.14-.51-.15-1.17-.36-2.01-.7-3.54-1.53-5.84-5.08-6.02-5.32-.17-.24-1.43-1.9-1.43-3.63s.9-2.57 1.22-2.92c.32-.35.7-.44.93-.44h.67c.22 0 .5-.08.78.6.29.7.99 2.42 1.08 2.6.09.17.14.38.03.61-.12.24-.18.38-.35.59-.17.2-.36.45-.52.61-.17.17-.35.36-.15.7.2.35.89 1.47 1.91 2.38 1.31 1.17 2.42 1.53 2.76 1.7.35.17.55.14.75-.09.2-.24.87-1.01 1.1-1.36.23-.35.46-.29.78-.17.32.12 2.04.96 2.39 1.14.35.17.58.26.67.41.08.15.08.87-.21 1.68z"/>
    </svg>
    <span class="floating-wa-label">WhatsApp</span>
</a>
