<?php
/**
 * Inline SVG icons for amenity / feature cards
 */
function icon_svg(string $name): string
{
    $icons = [
        'bed' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M3 18V9a2 2 0 0 1 2-2h4a3 3 0 0 1 3 3v1h7a2 2 0 0 1 2 2v5"/><path d="M3 14h18M7 7v3"/></svg>',
        'mountain' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="m3 20 6.5-10 3.5 5 2.5-3.5L21 20H3z"/><path d="M14 9.5 16 7l2 2"/></svg>',
        'lobby' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M4 20V8l8-4 8 4v12"/><path d="M9 20v-6h6v6"/><path d="M4 10h16"/></svg>',
        'dining' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M8 3v8a2 2 0 0 0 2 2h0a2 2 0 0 0 2-2V3"/><path d="M10 13v8M16 3v18M16 8h2a2 2 0 0 1 0 4h-2"/></svg>',
        'essentials' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="5" width="18" height="12" rx="2"/><path d="M8 21h8M12 17v4"/></svg>',
        'parking' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M9 17V7h4a3 3 0 0 1 0 6H9"/></svg>',
        'elevator' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="m9 10 3-3 3 3M9 14l3 3 3-3"/></svg>',
        'whatsapp' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M7 18.5 5 21l.5-4A8 8 0 1 1 9 19.5"/><path d="M9.5 10.5c.5 2 2 3.5 4 4l1.2-.8c.3-.2.6-.1.8.1l1 1.2c.2.3.2.6 0 .9A4.8 4.8 0 0 1 14 17.5 5.5 5.5 0 0 1 8.5 12c.1-.5.5-.8.9-.9l1.2-.2c.3 0 .5.2.6.5l.3 1.1z"/></svg>',
        'heart' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M12 20s-7-4.4-7-9.2A3.8 3.8 0 0 1 12 8a3.8 3.8 0 0 1 7 2.8C19 15.6 12 20 12 20z"/></svg>',
        'design' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M4 20h4L19 9a2.1 2.1 0 0 0 0-3l-1-1a2.1 2.1 0 0 0-3 0L4 16v4z"/><path d="m13 7 4 4"/></svg>',
        'chat' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M5 18v-1a7 7 0 1 1 3 5.7L5 21v-3z"/><path d="M9 10h6M9 13h4"/></svg>',
    ];

    return $icons[$name] ?? $icons['heart'];
}
