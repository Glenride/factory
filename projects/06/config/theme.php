<?php

/*
|--------------------------------------------------------------------------
| Theme
|--------------------------------------------------------------------------
|
| Branding for every factory app. Set the values in .env (THEME_*); the
| defaults below are the Day-2 Ops identity from projects/06/PRD.md:
| Rust #B34A27, Slate #2F3A45, Paper #F4F1EA, Signal #E8A33D, Ink #111827,
| Space Grotesk headings, IBM Plex Mono for tables and data.
|
*/

return [
    'name' => env('APP_NAME', 'Day-2 Ops'),
    'tagline' => env('APP_TAGLINE', 'Keep the app you shipped running for the next three years.'),
    'logo' => env('APP_LOGO', '/images/logo.svg'),

    'colors' => [
        'primary' => env('THEME_PRIMARY', '#B34A27'),   // Rust
        'accent' => env('THEME_ACCENT', '#E8A33D'),     // Signal
        'background' => env('THEME_BACKGROUND', '#F4F1EA'), // Paper
        'surface' => env('THEME_SURFACE', '#FFFFFF'),
        'text' => env('THEME_TEXT', '#111827'),         // Ink
        'muted' => env('THEME_MUTED', '#2F3A45'),       // Slate
    ],

    'fonts' => [
        'sans' => env('THEME_FONT_SANS', "system-ui, -apple-system, 'Segoe UI', sans-serif"),
        'display' => env('THEME_FONT_DISPLAY', "'Space Grotesk', system-ui, sans-serif"),
        'mono' => env('THEME_FONT_MONO', "'IBM Plex Mono', 'SFMono-Regular', monospace"),
    ],
];
