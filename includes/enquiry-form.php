<?php
if (!isset($site)) {
    require_once __DIR__ . '/../config/site.php';
}
$form_id = $form_id ?? 'enquiry-form';
$form_title = $form_title ?? 'Send a Room Enquiry';
$form_intro = $form_intro ?? 'Share your details below. We will open WhatsApp with your enquiry ready to send—please tap Send in WhatsApp to reach our team.';
?>
<section class="enquiry-block" aria-labelledby="<?= e($form_id) ?>-title">
    <div class="enquiry-intro">
        <p class="eyebrow">Room Booking Enquiry</p>
        <h2 id="<?= e($form_id) ?>-title" class="section-title"><?= e($form_title) ?></h2>
        <p class="section-lead"><?= e($form_intro) ?></p>
    </div>

    <form class="enquiry-form" id="<?= e($form_id) ?>" novalidate data-whatsapp-form>
        <div class="form-grid">
            <div class="form-field">
                <label for="<?= e($form_id) ?>-name">Full Name <span aria-hidden="true">*</span></label>
                <input type="text" id="<?= e($form_id) ?>-name" name="name" autocomplete="name" required maxlength="80" placeholder="Your full name">
                <span class="field-error" data-error-for="name" hidden></span>
            </div>

            <div class="form-field">
                <label for="<?= e($form_id) ?>-phone">Phone Number <span aria-hidden="true">*</span></label>
                <input type="tel" id="<?= e($form_id) ?>-phone" name="phone" autocomplete="tel" required maxlength="20" placeholder="+91 XXXXX XXXXX" inputmode="tel">
                <span class="field-error" data-error-for="phone" hidden></span>
            </div>

            <div class="form-field">
                <label for="<?= e($form_id) ?>-checkin">Check-in Date <span aria-hidden="true">*</span></label>
                <input type="date" id="<?= e($form_id) ?>-checkin" name="checkin" required>
                <span class="field-error" data-error-for="checkin" hidden></span>
            </div>

            <div class="form-field">
                <label for="<?= e($form_id) ?>-checkout">Check-out Date <span aria-hidden="true">*</span></label>
                <input type="date" id="<?= e($form_id) ?>-checkout" name="checkout" required>
                <span class="field-error" data-error-for="checkout" hidden></span>
            </div>

            <div class="form-field">
                <label for="<?= e($form_id) ?>-guests">Number of Guests <span aria-hidden="true">*</span></label>
                <input type="number" id="<?= e($form_id) ?>-guests" name="guests" min="1" max="20" value="2" required>
                <span class="field-error" data-error-for="guests" hidden></span>
            </div>

            <div class="form-field">
                <label for="<?= e($form_id) ?>-room">Room Preference <span class="optional">(optional)</span></label>
                <select id="<?= e($form_id) ?>-room" name="room">
                    <option value="">No preference</option>
                    <?php foreach ($site['rooms'] as $room): ?>
                        <option value="<?= e($room['title']) ?>"><?= e($room['title']) ?></option>
                    <?php endforeach; ?>
                    <option value="Other / Please advise">Other / Please advise</option>
                </select>
            </div>

            <div class="form-field form-field-full">
                <label for="<?= e($form_id) ?>-message">Additional Message <span class="optional">(optional)</span></label>
                <textarea id="<?= e($form_id) ?>-message" name="message" rows="4" maxlength="500" placeholder="Tell us about your travel plans or special requests"></textarea>
            </div>
        </div>

        <p class="form-note" role="note">
            Submitting opens WhatsApp with your enquiry message. You must send the message in WhatsApp to contact the hotel. This does not confirm a booking or payment.
        </p>

        <div class="form-actions">
            <button type="submit" class="btn btn-gold btn-lg">
                Send Enquiry on WhatsApp
            </button>
        </div>

        <p class="form-status" data-form-status hidden aria-live="polite"></p>
    </form>
</section>
