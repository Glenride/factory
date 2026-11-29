<?php

return [

    /*
    |--------------------------------------------------------------------------
    | App branding (preproduction step)
    |--------------------------------------------------------------------------
    |
    | Stake Ledger — the brand package from the PRD's Preproduction branding
    | section: Ink #111827 (primary), Brass #C9A227 (accent), Parchment #F6F4EA
    | (background), Signal Red #B3261E (alert), Slate #374151 (secondary/muted),
    | Space Grotesk for headings, IBM Plex Mono for numbers and claim text.
    |
    | The values below are the defaults; every one can be overridden in .env
    | (APP_NAME, THEME_PRIMARY, THEME_ACCENT, ...). The base pages read this
    | config, so the app looks like itself from the first run.
    |
    */

    'name' => env('APP_NAME', 'Stake Ledger'),

    'tagline' => env('APP_TAGLINE', 'Claims with stakes, names on the ledger.'),

    // Path to the logo file, relative to the public directory.
    'logo' => env('APP_LOGO', '/images/logo.svg'),

    'colors' => [
        'primary' => env('THEME_PRIMARY', '#111827'),    // Ink
        'accent' => env('THEME_ACCENT', '#C9A227'),      // Brass
        'background' => env('THEME_BACKGROUND', '#F6F4EA'), // Parchment
        'surface' => env('THEME_SURFACE', '#FFFFFF'),
        'text' => env('THEME_TEXT', '#111827'),          // Ink
        'muted' => env('THEME_MUTED', '#374151'),        // Slate
        'alert' => env('THEME_ALERT', '#B3261E'),        // Signal Red
    ],

    'fonts' => [
        'sans' => env('THEME_FONT_SANS', "'Space Grotesk', system-ui, sans-serif"),
        'display' => env('THEME_FONT_DISPLAY', "'Space Grotesk', system-ui, sans-serif"),
        'mono' => env('THEME_FONT_MONO', "'IBM Plex Mono', monospace"),
    ],

];
