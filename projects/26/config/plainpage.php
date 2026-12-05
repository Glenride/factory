<?php

return [
    // Super-admin magic link (see AdminLoginController). Set in .env only.
    'admin_token_hash' => env('PLAINPAGE_ADMIN_TOKEN_HASH', ''),
    'admin_email' => env('PLAINPAGE_ADMIN_EMAIL', ''),

    // AI rewrite (OpenAI). Fail-closed when the key is absent.
    'openai_key' => env('OPENAI_API_KEY', ''),
    'openai_model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
];
