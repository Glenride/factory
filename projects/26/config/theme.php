<?php

return [

    /*
    |--------------------------------------------------------------------------
    | App branding (preproduction step)
    |--------------------------------------------------------------------------
    |
    | Branding is a PREPRODUCTION step: it happens before the build, not
    | after it. The branding step produces a brand package — app name, logo
    | file, colors, fonts — and this config carries those values. The base
    | pages (landing, sign-in, dashboard, settings, billing) read this
    | config, so each app built from the kit looks like itself without
    | forking the kit.
    |
    | The kit stays brand-neutral until the branding step's values are
    | applied. To brand an app:
    |
    |   1. Set APP_NAME / APP_TAGLINE (or edit the values below).
    |   2. Drop the app's logo file at public/images/logo.svg
    |      (or set APP_LOGO to its path).
    |   3. Set the THEME_* color and font values.
    |
    | Done. No per-app code branches, no copied layouts.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | PlainPage brand (PRD "Preproduction branding", redesigned Dec 3, 2026)
    |--------------------------------------------------------------------------
    |
    | Designed plain, not default plain: cream paper, near-black ink, one
    | restrained sienna accent. Serif headlines, system sans for body and
    | UI, mono for labels and scores. No gradients, no glass, no purple.
    | The page itself looks like the product it sells.
    |
    */
    'name' => env('APP_NAME', 'PlainPage'),

    'tagline' => env('APP_TAGLINE', 'Plain Page in a Day — a web page that sounds like a person wrote it.'),

    // Path to the logo file, relative to the public directory.
    'logo' => env('APP_LOGO', '/images/logo.svg'),

    'colors' => [
        'primary' => env('THEME_PRIMARY', '#1b1712'),
        'accent' => env('THEME_ACCENT', '#b84a2b'),
        'background' => env('THEME_BACKGROUND', '#faf5ec'),
        'surface' => env('THEME_SURFACE', '#fffdf7'),
        'text' => env('THEME_TEXT', '#1b1712'),
        'muted' => env('THEME_MUTED', '#6e6659'),
    ],

    'fonts' => [
        'sans' => env('THEME_FONT_SANS', "-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif"),
        'display' => env('THEME_FONT_DISPLAY', "Georgia, 'Times New Roman', Times, serif"),
        'mono' => env('THEME_FONT_MONO', "ui-monospace, 'SF Mono', 'Cascadia Mono', Menlo, Consolas, 'Liberation Mono', monospace"),
    ],

];
