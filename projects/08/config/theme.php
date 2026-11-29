<?php

return [

    /*
    |--------------------------------------------------------------------------
    | App branding (preproduction step)
    |--------------------------------------------------------------------------
    |
    | "Bruise to Brief" carries the brand package produced by the branding
    | step: Bruise Purple, Brief Slate, Signal Amber and Paper White, with
    | Fraunces for headings and IBM Plex Sans for body text. The starter kit
    | layouts read these keys, so the app is branded without forking the kit.
    |
    */

    'name' => env('APP_NAME', 'Bruise to Brief'),

    'tagline' => env('APP_TAGLINE', 'Turn the work you are stuck on into one decision brief and one experiment worth running.'),

    // Path to the logo file, relative to the public directory.
    'logo' => env('APP_LOGO', '/images/logo.svg'),

    'colors' => [
        'primary' => env('THEME_PRIMARY', '#5A3E65'),      // Bruise Purple
        'secondary' => env('THEME_SECONDARY', '#2F3B45'),  // Brief Slate
        'accent' => env('THEME_ACCENT', '#F4B942'),        // Signal Amber
        'background' => env('THEME_BACKGROUND', '#F7F5F2'), // Paper White
        'surface' => env('THEME_SURFACE', '#FFFDF8'),
        'text' => env('THEME_TEXT', '#2F3B45'),
        'muted' => env('THEME_MUTED', '#6C6357'),
    ],

    'fonts' => [
        'sans' => env('THEME_FONT_SANS', "'IBM Plex Sans', system-ui, sans-serif"),
        'display' => env('THEME_FONT_DISPLAY', "'Fraunces', Georgia, serif"),
    ],

];
