<?php

return [
    // Super-admin magic link (see AdminLoginController). Set in .env only.
    'admin_token_hash' => env('PLAINPAGE_ADMIN_TOKEN_HASH', ''),
    'admin_email' => env('PLAINPAGE_ADMIN_EMAIL', ''),
];
