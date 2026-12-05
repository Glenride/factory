<?php

return [
    // Super-admin magic link (see AdminLoginController). Set in .env only.
    'admin_token_hash' => env('PLAINPAGE_ADMIN_TOKEN_HASH', ''),
    'admin_email' => env('PLAINPAGE_ADMIN_EMAIL', ''),

    // AI rewrite: OpenAI gpt-4o-mini first (free-token program), free
    // OpenRouter models as fallback. Fail-closed when neither key is set.
    'openai_key' => env('OPENAI_API_KEY', ''),
    'openai_model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
    'openrouter_key' => env('OPENROUTER_API_KEY', ''),
    'rewrite_models' => array_filter(array_map('trim', explode(',', (string) env(
        'PLAINPAGE_REWRITE_MODELS',
        'meta-llama/llama-3.3-70b-instruct:free,deepseek/deepseek-chat-v3-0324:free,openrouter/free'
    )))),
];
