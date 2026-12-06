<?php

return [

    /*
    |--------------------------------------------------------------------------
    | WorkOS AuthKit
    |--------------------------------------------------------------------------
    |
    | Sign-in goes through WorkOS AuthKit (social login, magic links,
    | passkeys, SSO). Values come from the WorkOS dashboard (API Keys and
    | Redirects). The redirect URL registered in WorkOS must match
    | WORKOS_REDIRECT_URI exactly.
    |
    | The kit keeps the session in Laravel's own encrypted session
    | cookie. It stores no WorkOS access/refresh tokens, so there is no
    | sealed-session cookie password to set. An app that needs to
    | validate a WorkOS sealed session directly can use
    | UserManagement::loadSealedSession() /
    | UserManagement::authenticateWithSessionCookie() with its own
    | cookie password.
    |
    */

    'client_id' => env('WORKOS_CLIENT_ID'),

    'api_key' => env('WORKOS_API_KEY'),

    // The exact callback URL registered in Albert Pass. It comes from
    // WORKOS_REDIRECT_URI, or from APP_URL + /authenticate so a public https
    // domain only has to set APP_URL. Never hard-coded, never derived from
    // the request Host header.
    'redirect_uri' => env('WORKOS_REDIRECT_URI', env('WORKOS_REDIRECT_URL', env('APP_URL').'/authenticate')),

    // Kept under its old name for the controllers and older env files.
    'redirect_url' => env('WORKOS_REDIRECT_URI', env('WORKOS_REDIRECT_URL', env('APP_URL').'/authenticate')),

];
