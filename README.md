# Hotel Trinetra — Website

Premium static PHP website for **Hotel Trinetra**, Manali. Built with clean PHP includes, HTML5, CSS3, and vanilla JavaScript. Room booking enquiries open WhatsApp with a pre-filled message—no database or payment gateway.

## Run locally (XAMPP)

1. Place this folder at `C:\xampp\htdocs\hotel` (already the case if you are reading this here).
2. Start **Apache** in the XAMPP Control Panel.
3. Open in your browser:

   `http://localhost/hotel/`

   or

   `http://localhost/hotel/index.php`

PHP must be available through Apache (default XAMPP setup). No Composer or npm install is required.

## Where to change hotel details

Edit one file:

**`config/site.php`**

Update:

- Hotel name, tagline, phone, WhatsApp number, email, address
- Google Maps search query
- Production domain (used for canonical URLs, Open Graph, sitemap references)
- Navigation links
- Room titles, descriptions, images, and amenities
- Gallery image list
- Amenities / “Why choose us” content

After changing the WhatsApp or phone number here, it updates across the site (header, footer, floating button, forms, and CTAs).

## Hero video

The homepage hero uses `assets/videos/hero.mp4` (poster: hotel photo).  
Replace that file to change the video. Keep it muted/autoplay-friendly for mobile.

**Note:** The current video file is large (~96MB). For faster loading on live hosting, compress it (720p/1080p H.264) before upload.

## Update rooms

Room listing: `rooms.php`  
Room detail pages: `room-detail.php?id=mountain-view` (also `comfort`, `spacious`)

In `config/site.php`, edit the `$site['rooms']` array:

```php
[
    'id'          => 'mountain-view',
    'title'       => 'Mountain View Room',
    'image'       => 'image/Hotel Trinetra Photos (40)-2.jpg',
    'description' => '...',
    'amenities'   => ['Private balcony', 'Mountain view', ...],
],
```

Do not invent prices unless confirmed—enquiry buttons open WhatsApp instead.

## Update images

- Original photos live in **`image/`** (filenames preserved).
- Logo: **`logo.png`** (also copied to `assets/logo/logo.png`).
- Prefer the smaller `*-2.jpg` versions for web pages where available.
- Gallery entries are listed in `$site['gallery']` inside `config/site.php`.
- Hero and section images are referenced in each PHP page; change the `src` path to swap photos.

## Project structure

```
hotel/
├── index.php, about.php, rooms.php, gallery.php, amenities.php
├── contact.php, privacy-policy.php, 404.php
├── config/site.php
├── includes/   (head, header, footer, enquiry form, WhatsApp float, icons)
├── assets/css, assets/js, assets/logo, assets/favicon
├── image/      (hotel photographs)
├── logo.png
├── robots.txt, sitemap.xml, .htaccess
└── README.md
```

## WhatsApp enquiries

- Number used: `919319627787`
- Forms validate name, phone, dates (check-out after check-in), and guests
- Submit opens WhatsApp in a new tab with the formatted enquiry message
- Room cards and CTAs use the same helper (`assets/js/whatsapp.js`)
- The site never pretends a room is booked or paid for

## Deploy to hosting

1. Upload the entire `hotel` folder contents to your hosting `public_html` (or subdomain root).
2. In `config/site.php`, set `'domain'` to your live URL (e.g. `https://hoteltrinetra.com`).
3. Update `robots.txt` and `sitemap.xml` if the live domain differs.
4. Adjust `.htaccess` `ErrorDocument 404` path if the site is at the domain root:

   `ErrorDocument 404 /404.php`

5. Ensure PHP 7.4+ (8.x recommended) is enabled. No database setup needed.

## Notes

- Logo artwork is gold on black; the header and footer use a deep forest background so it displays correctly.
- Favicons are generated under `assets/favicon/`.
- Respect `prefers-reduced-motion` is built into the CSS animations.


Live demo: https://hoteltrinetra.com/
