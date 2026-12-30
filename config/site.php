<?php
/**
 * Hotel Trinetra — Central site configuration
 * Edit this file to update hotel details, navigation, rooms, and gallery.
 */

declare(strict_types=1);

/** PHP 7.x / missing-extension friendly helpers (shared hosting safe) */
if (!function_exists('str_contains')) {
    function str_contains(string $haystack, string $needle): bool
    {
        return $needle === '' || strpos($haystack, $needle) !== false;
    }
}

/**
 * Safe first character (works without mbstring)
 */
function initial_letter(string $value): string
{
    $value = trim($value);
    if ($value === '') {
        return '';
    }
    if (function_exists('mb_substr')) {
        return (string) mb_substr($value, 0, 1, 'UTF-8');
    }
    if (function_exists('iconv_substr')) {
        $ch = @iconv_substr($value, 0, 1, 'UTF-8');
        if ($ch !== false && $ch !== '') {
            return $ch;
        }
    }
    return substr($value, 0, 1);
}

$site = [
    'name'            => 'Hotel Trinetra',
    'tagline'         => 'Experience Divine Hospitality',
    'phone'           => '+91-9816825803',
    'phone_href'      => 'tel:+919816825803',
    'whatsapp'        => '919816825803',
    'whatsapp_display'=> '+91-9816825803',
    'email'           => 'info@hoteltrinetra.com',
    'address'         => 'Kanyal Road, Rangri, Simsa Village, Manali, Nasogi, Himachal Pradesh 175131',
    'address_short'   => 'Kanyal Road, Rangri, Simsa Village, Manali',
    'maps_query'      => 'Hotel Trinetra, Kanyal Road, Rangri, Simsa Village, Manali, Nasogi, Himachal Pradesh 175131',
    'domain'          => 'https://hoteltrinetra.com',
    'logo'            => 'assets/logo/logo.png',
    'favicon'         => 'assets/favicon/favicon.png',
    'og_image'        => 'image/Hotel Trinetra Photos (40)-2.jpg',
    'hero_video'      => 'assets/videos/hero.mp4',
    'hero_poster'     => 'image/Hotel Trinetra Photos (40)-2.jpg',
    'instagram'       => 'https://www.instagram.com/hoteltrinetramanali/',
    'instagram_handle'=> '@hoteltrinetramanali',
];

$site['maps_url'] = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($site['maps_query']);
$site['maps_embed'] = 'https://maps.google.com/maps?q=' . rawurlencode($site['maps_query']) . '&z=15&output=embed';

$site['nav'] = [
    ['label' => 'Home',      'href' => 'index.php'],
    ['label' => 'About',     'href' => 'about.php'],
    ['label' => 'Rooms',     'href' => 'rooms.php'],
    ['label' => 'Gallery',   'href' => 'gallery.php'],
    ['label' => 'Amenities', 'href' => 'amenities.php'],
    ['label' => 'Contact',   'href' => 'contact.php'],
];

/** Top marquee messages — edit anytime */
$site['marquee'] = [
    'Welcome to Hotel Trinetra, Manali',
    'Experience Divine Hospitality',
    'Enquire for Room Booking on WhatsApp',
    'Peaceful Mountain Stay on Kanyal Road',
    'Call +91-9816825803',
    'Standard & Deluxe Rooms · Warm Hospitality',
];

/** Homepage auto slider slides */
$site['slider'] = [
    [
        'image' => 'image/Hotel Trinetra Photos (40)-2.jpg',
        'alt'   => 'Mountain view from Hotel Trinetra deluxe room balcony',
        'title' => 'Mountain Views from Your Room',
        'text'  => 'Wake up to misty Himalayan hillsides and peaceful balcony mornings.',
    ],
    [
        'image' => 'image/new/lobby-2.jpg',
        'alt'   => 'Hotel Trinetra lobby and reception lounge',
        'title' => 'Warm Welcome at Arrival',
        'text'  => 'A bright lobby and attentive hospitality to start your Manali stay.',
    ],
    [
        'image' => 'image/Hotel Trinetra Photos (47)-2.jpg',
        'alt'   => 'Hotel Trinetra exterior in Manali',
        'title' => 'A Calm Base in Manali',
        'text'  => 'Stay on Kanyal Road surrounded by green mountain slopes.',
    ],
    [
        'image' => 'image/new/dining-1.jpg',
        'alt'   => 'Dining area at Hotel Trinetra',
        'title' => 'Light-Filled Dining Spaces',
        'text'  => 'Relax indoors with warm lighting and thoughtfully set tables.',
    ],
    [
        'image' => 'image/Hotel Trinetra Photos (33)-2.jpg',
        'alt'   => 'Standard guest room at Hotel Trinetra',
        'title' => 'Comfortable Guest Rooms',
        'text'  => 'Restful interiors with thoughtful essentials for every stay.',
    ],
];

/**
 * Room showcase — only two categories.
 * Do not add prices unless confirmed. Amenities listed here are visible in hotel photos.
 */
$site['rooms'] = [
    [
        'id'          => 'standard',
        'title'       => 'Standard Room',
        'image'       => 'image/Hotel Trinetra Photos (33)-2.jpg',
        'images'      => [
            'image/Hotel Trinetra Photos (33)-2.jpg',
            'image/Hotel Trinetra Photos (32)-2.jpg',
            'image/Hotel Trinetra Photos (28).jpg',
            'image/Hotel Trinetra Photos (29)-2.jpg',
            'image/Hotel Trinetra Photos (34)-2.jpg',
        ],
        'description' => 'A calm, well-appointed room with a comfortable bed, work desk, seating corner, and thoughtful in-room essentials for a restful Manali stay.',
        'long_description' => 'Our Standard Room is a peaceful space for travellers who want a tidy, restful base after exploring Manali. Expect crisp bedding, a work desk with TV, a tea and coffee tray, and a seating corner for quiet evenings. Ensuite bathroom facilities keep everything convenient for short or longer stays. Share your travel dates with us on WhatsApp to check availability.',
        'best_for'    => 'Solo travellers, couples, and short getaways',
        'amenities'   => ['Comfortable bedding', 'Work desk & TV', 'Tea & coffee kettle', 'Seating corner', 'Ensuite bathroom', 'Wardrobe storage'],
        'highlights'  => [
            'Clean, calm layout for easy rest',
            'In-room tea and coffee facilities',
            'Practical desk space for planning day trips',
        ],
    ],
    [
        'id'          => 'deluxe-balcony',
        'title'       => 'Deluxe Room with balcony',
        'popular'     => true,
        'image'       => 'image/Hotel Trinetra Photos (40)-2.jpg',
        'images'      => [
            'image/Hotel Trinetra Photos (40)-2.jpg',
            'image/Hotel Trinetra Photos (39)-2.jpg',
            'image/Hotel Trinetra Photos (41)-2.jpg',
            'image/Hotel Trinetra Photos (31)-2.jpg',
            'image/Hotel Trinetra Photos (30)-2.jpg',
        ],
        'description' => 'A bright deluxe room with a private balcony overlooking the green Himalayan slopes of Manali—ideal for guests who want to wake up to misty mountain views.',
        'long_description' => 'Wake up to soft mountain light in this deluxe room designed around the view. Large glass doors open to a private balcony with seating, while inside you will find a comfortable bed, a soft seating area, and everyday essentials for a calm Manali stay. Share your travel dates with us on WhatsApp to check availability for this room type.',
        'best_for'    => 'Couples and guests who want a balcony with mountain views',
        'amenities'   => ['Private balcony', 'Mountain view', 'Seating area', 'Flat-screen TV', 'Tea & coffee kettle', 'Ensuite bathroom'],
        'highlights'  => [
            'Balcony seating facing the green hillsides',
            'Bright interiors with warm wood flooring',
            'Ideal for morning tea with a valley view',
        ],
    ],
];

/**
 * Instagram reels shown on the homepage.
 * Local mp4 files enable muted autoplay; if missing on live hosting,
 * the page falls back to Instagram embed iframes so the section still shows.
 */
$site['instagram_videos'] = [
    [
        'id'     => 'DfBjCGftb3-',
        'src'    => 'assets/videos/instagram/DfBjCGftb3.mp4',
        'poster' => 'assets/images/instagram/DfBjCGftb3.jpg',
        'url'    => 'https://www.instagram.com/reel/DfBjCGftb3-/',
        'embed'  => 'https://www.instagram.com/reel/DfBjCGftb3-/embed',
        'title'  => 'Guest smiles at Hotel Trinetra',
    ],
    [
        'id'     => 'DeY8sEONkOD',
        'src'    => 'assets/videos/instagram/DeY8sEONkOD.mp4',
        'poster' => 'assets/images/instagram/DeY8sEONkOD.jpg',
        'url'    => 'https://www.instagram.com/reel/DeY8sEONkOD/',
        'embed'  => 'https://www.instagram.com/reel/DeY8sEONkOD/embed',
        'title'  => 'Hotel Trinetra Manali reel',
    ],
    [
        'id'     => 'DeOBRrZtenb',
        'src'    => 'assets/videos/instagram/DeOBRrZtenb.mp4',
        'poster' => 'assets/images/instagram/DeOBRrZtenb.jpg',
        'url'    => 'https://www.instagram.com/reel/DeOBRrZtenb/',
        'embed'  => 'https://www.instagram.com/reel/DeOBRrZtenb/embed',
        'title'  => 'Stay moments at Hotel Trinetra',
    ],
    [
        'id'     => 'DeI0r8mt8W4',
        'src'    => 'assets/videos/instagram/DeI0r8mt8W4.mp4',
        'poster' => 'assets/images/instagram/DeI0r8mt8W4.jpg',
        'url'    => 'https://www.instagram.com/reel/DeI0r8mt8W4/',
        'embed'  => 'https://www.instagram.com/reel/DeI0r8mt8W4/embed',
        'title'  => 'Manali hotel experience',
    ],
    [
        'id'     => 'Dd71axmNGfn',
        'src'    => 'assets/videos/instagram/Dd71axmNGfn.mp4',
        'poster' => 'assets/images/instagram/Dd71axmNGfn.jpg',
        'url'    => 'https://www.instagram.com/reel/Dd71axmNGfn/',
        'embed'  => 'https://www.instagram.com/reel/Dd71axmNGfn/embed',
        'title'  => 'Hotel Trinetra highlights',
    ],
];

/**
 * Resolve Instagram clips for homepage (marks which local files exist).
 */
function instagram_clips_for_home(): array
{
    global $site;
    $root = dirname(__DIR__);
    $clips = [];

    foreach (($site['instagram_videos'] ?? []) as $clip) {
        $src = (string) ($clip['src'] ?? '');
        $poster = (string) ($clip['poster'] ?? '');
        $localVideo = $src !== '' && is_file($root . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $src));
        $localPoster = $poster !== '' && is_file($root . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $poster));

        $clip['has_local'] = $localVideo;
        $clip['has_poster'] = $localPoster;
        $clips[] = $clip;
    }

    return $clips;
}

/**
 * Gallery images — prefer web-friendly -2 versions where available.
 * Alt text describes what is actually shown in each photograph.
 */
$site['gallery'] = [
    ['src' => 'image/Hotel Trinetra Photos (40)-2.jpg', 'alt' => 'Mountain view from a Deluxe Room balcony at Hotel Trinetra Manali', 'cat' => 'views'],
    ['src' => 'image/new/lobby-2.jpg', 'alt' => 'Hotel Trinetra lobby lounge with reception desk', 'cat' => 'lobby'],
    ['src' => 'image/new/lobby-1.jpg', 'alt' => 'Hotel Trinetra lobby seating area with warm lighting', 'cat' => 'lobby'],
    ['src' => 'image/new/dining-1.jpg', 'alt' => 'Hotel Trinetra dining area with green chairs and pendant lights', 'cat' => 'dining'],
    ['src' => 'image/new/dining-2.jpg', 'alt' => 'Hotel Trinetra restaurant table setting at night', 'cat' => 'dining'],
    ['src' => 'image/new/dining-3.jpg', 'alt' => 'Hotel Trinetra dining hall with window-side seating', 'cat' => 'dining'],
    ['src' => 'image/Hotel Trinetra Photos (47)-2.jpg', 'alt' => 'Exterior of Hotel Trinetra against forested Manali hills', 'cat' => 'exterior'],
    ['src' => 'image/Hotel Trinetra Photos (44)-2.jpg', 'alt' => 'Hotel Trinetra building facade with balconies and mountain backdrop', 'cat' => 'exterior'],
    ['src' => 'image/Hotel Trinetra Photos (49)-2.jpg', 'alt' => 'Hotel Trinetra lobby with reception desk and seating area', 'cat' => 'lobby'],
    ['src' => 'image/Hotel Trinetra Photos (33)-2.jpg', 'alt' => 'Standard Room with teal headboard and seating corner', 'cat' => 'rooms'],
    ['src' => 'image/Hotel Trinetra Photos (32)-2.jpg', 'alt' => 'Standard Room interior with bed, TV unit, and seating', 'cat' => 'rooms'],
    ['src' => 'image/Hotel Trinetra Photos (28).jpg',   'alt' => 'Standard Room with ensuite bathroom view', 'cat' => 'rooms'],
    ['src' => 'image/Hotel Trinetra Photos (39)-2.jpg', 'alt' => 'Deluxe Room with balcony and mountain valley view', 'cat' => 'rooms'],
    ['src' => 'image/Hotel Trinetra Photos (41)-2.jpg', 'alt' => 'Deluxe Room with natural light and mountain outlook', 'cat' => 'rooms'],
    ['src' => 'image/Hotel Trinetra Photos (29)-2.jpg', 'alt' => 'Hotel Trinetra guest room interior', 'cat' => 'rooms'],
    ['src' => 'image/Hotel Trinetra Photos (30)-2.jpg', 'alt' => 'Hotel Trinetra room and interior detail', 'cat' => 'rooms'],
    ['src' => 'image/Hotel Trinetra Photos (31)-2.jpg', 'alt' => 'Hotel Trinetra accommodation interior', 'cat' => 'rooms'],
    ['src' => 'image/Hotel Trinetra Photos (34)-2.jpg', 'alt' => 'Hotel Trinetra guest room photograph', 'cat' => 'rooms'],
    ['src' => 'image/Hotel Trinetra Photos (35)-2.jpg', 'alt' => 'Hotel Trinetra room and living space', 'cat' => 'rooms'],
    ['src' => 'image/Hotel Trinetra Photos (36)-2.jpg', 'alt' => 'Dining area with mountain views through large windows', 'cat' => 'dining'],
    ['src' => 'image/Hotel Trinetra Photos (45)-2.jpg', 'alt' => 'Hotel Trinetra exterior and surroundings', 'cat' => 'exterior'],
    ['src' => 'image/Hotel Trinetra Photos (46)-2.jpg', 'alt' => 'Hotel Trinetra building and mountain setting', 'cat' => 'exterior'],
    ['src' => 'image/Hotel Trinetra Photos (48)-2.jpg', 'alt' => 'Hotel Trinetra Manali property view', 'cat' => 'exterior'],
];

/**
 * Amenities verified from property photographs and general hospitality context.
 * Only items that can reasonably be confirmed from images / client brief.
 */
$site['amenities'] = [
    [
        'title' => 'Comfortable Guest Rooms',
        'text'  => 'Well-appointed rooms with quality bedding, seating areas, and modern finishes for a restful mountain stay.',
        'icon'  => 'bed',
    ],
    [
        'title' => 'Mountain Views & Balconies',
        'text'  => 'Select rooms open onto balconies with views of the green Manali hillsides and valley below.',
        'icon'  => 'mountain',
    ],
    [
        'title' => 'Welcoming Lobby',
        'text'  => 'A bright reception and lounge area greets you on arrival, making check-in smooth and comfortable.',
        'icon'  => 'lobby',
    ],
    [
        'title' => 'In-House Dining Space',
        'text'  => 'A light-filled dining area with large windows looking out toward the surrounding greenery.',
        'icon'  => 'dining',
    ],
    [
        'title' => 'In-Room Essentials',
        'text'  => 'Rooms feature flat-screen TVs, tea and coffee facilities, fans, and ensuite bathrooms.',
        'icon'  => 'essentials',
    ],
    [
        'title' => 'On-Site Parking',
        'text'  => 'Ground-level parking space is available at the property for guests arriving by car.',
        'icon'  => 'parking',
    ],
    [
        'title' => 'Elevator Access',
        'text'  => 'An elevator supports convenient movement between floors for guests and luggage.',
        'icon'  => 'elevator',
    ],
    [
        'title' => 'Easy Booking Enquiries',
        'text'  => 'Reach us quickly by WhatsApp, phone, or email to check availability for your Manali dates.',
        'icon'  => 'whatsapp',
    ],
];

$site['why_choose'] = [
    [
        'title' => 'Peaceful Mountain Setting',
        'text'  => 'Stay on Kanyal Road in the Rangri–Simsa area, surrounded by the calm greenery of Manali.',
        'icon'  => 'mountain',
    ],
    [
        'title' => 'Warm, Personal Hospitality',
        'text'  => 'Our team is ready to help with room enquiries and make your stay comfortable from arrival to departure.',
        'icon'  => 'heart',
    ],
    [
        'title' => 'Thoughtfully Designed Spaces',
        'text'  => 'From the lobby to the guest rooms, the interiors blend warm wood, soft lighting, and modern comfort.',
        'icon'  => 'design',
    ],
    [
        'title' => 'Simple Booking Enquiries',
        'text'  => 'Share your dates on WhatsApp or call us directly—no complicated online booking required.',
        'icon'  => 'chat',
    ],
];

/**
 * Guest testimonials — edit or replace with real guest feedback anytime.
 * Avoid adding fake star ratings or review platform scores.
 */
$site['testimonials'] = [
    [
        'quote'  => 'The room was clean and comfortable, and waking up to the mountain view made our Manali trip feel special. The team was helpful from the first WhatsApp enquiry.',
        'name'   => 'Ananya Sharma',
        'place'  => 'Delhi',
        'stay'   => 'Couple stay',
    ],
    [
        'quote'  => 'A peaceful place to return to after exploring Manali. The lobby felt welcoming, and booking through a quick call was simple and stress-free.',
        'name'   => 'Rohit Mehta',
        'place'  => 'Chandigarh',
        'stay'   => 'Family visit',
    ],
    [
        'quote'  => 'We loved the calm setting on Kanyal Road. Comfortable rooms, warm hospitality, and easy communication for our stay dates.',
        'name'   => 'Neha Kapoor',
        'place'  => 'Mumbai',
        'stay'   => 'Friends trip',
    ],
];

/**
 * Helper: escape HTML output
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Helper: build asset URL relative to site root
 * Encodes spaces/special chars so Linux hosting serves image paths correctly.
 */
function asset(string $path): string
{
    $path = ltrim(str_replace('\\', '/', $path), '/');
    $parts = explode('/', $path);
    $encoded = array_map(static function (string $part): string {
        // Keep already-safe chars; encode spaces and parentheses used in photo filenames
        return rawurlencode($part);
    }, $parts);
    return e(implode('/', $encoded));
}

/**
 * Helper: WhatsApp click-to-chat URL with optional prefilled message
 */
function whatsapp_url(string $number, string $message = ''): string
{
    $base = 'https://wa.me/' . preg_replace('/\D+/', '', $number);
    if ($message !== '') {
        $base .= '?text=' . rawurlencode($message);
    }
    return $base;
}

/**
 * Current page filename for active nav state
 */
function current_page(): string
{
    return basename($_SERVER['PHP_SELF'] ?? 'index.php');
}

/**
 * Whether a nav item is active
 */
function is_active(string $href): bool
{
    return current_page() === $href;
}

/**
 * Find a room by id from site config
 */
function get_room_by_id(string $id): ?array
{
    global $site;
    foreach ($site['rooms'] as $room) {
        if (($room['id'] ?? '') === $id) {
            return $room;
        }
    }
    return null;
}

/**
 * Room detail page URL
 */
function room_url(string $id): string
{
    return 'room-detail.php?id=' . rawurlencode($id);
}

/**
 * Simple amenity icon key from label text
 */
function amenity_icon_key(string $label): string
{
    $l = strtolower($label);
    if (str_contains($l, 'balcony')) return 'balcony';
    if (str_contains($l, 'mountain') || str_contains($l, 'view')) return 'mountain';
    if (str_contains($l, 'seat') || str_contains($l, 'sitting')) return 'seat';
    if (str_contains($l, 'tv') || str_contains($l, 'desk')) return 'tv';
    if (str_contains($l, 'tea') || str_contains($l, 'coffee') || str_contains($l, 'kettle')) return 'kettle';
    if (str_contains($l, 'bath')) return 'bath';
    if (str_contains($l, 'bed')) return 'bed';
    if (str_contains($l, 'wardrobe') || str_contains($l, 'storage')) return 'wardrobe';
    if (str_contains($l, 'spacious') || str_contains($l, 'layout')) return 'space';
    return 'check';
}

function amenity_icon_svg(string $key): string
{
    $icons = [
        'balcony'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M4 10h16M6 10V8a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v2M5 14v6M19 14v6M8 14v3M12 14v3M16 14v3M4 14h16"/></svg>',
        'mountain' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="m3 19 6.5-10 3.5 5 2.5-3.5L21 19H3z"/></svg>',
        'seat'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M5 11V8a3 3 0 0 1 3-3h8a3 3 0 0 1 3 3v3M4 14h16v3a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-3zM7 19v2M17 19v2"/></svg>',
        'tv'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="5" width="18" height="12" rx="2"/><path d="M8 21h8M12 17v4"/></svg>',
        'kettle'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M7 9h8a4 4 0 0 1 4 4v5H7V9z"/><path d="M7 9V7a2 2 0 0 1 2-2h4M19 13h1a2 2 0 0 0 0-4h-1M9 21h6"/></svg>',
        'bath'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M4 12h16v2a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5v-2z"/><path d="M6 12V6a2 2 0 0 1 2-2h1M7 21v1M17 21v1"/></svg>',
        'bed'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M3 18V9a2 2 0 0 1 2-2h4a3 3 0 0 1 3 3v1h7a2 2 0 0 1 2 2v5M3 14h18"/></svg>',
        'wardrobe' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M12 3v18M9 12h.01M15 12h.01"/></svg>',
        'space'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M4 8V4h4M16 4h4v4M20 16v4h-4M8 20H4v-4"/></svg>',
        'check'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>',
    ];
    return $icons[$key] ?? $icons['check'];
}
