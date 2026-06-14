<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Gemini API Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for Google Gemini AI service used by Affectra chatbot.
    | Set use_mock to true during development to use canned responses.
    |
    */

    'api_key' => env('GEMINI_API_KEY', ''),

    'model' => env('GEMINI_MODEL', 'gemini-3-flash-preview'),

    'fallback_models' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('GEMINI_FALLBACK_MODELS', 'gemini-2.5-flash,gemini-2.0-flash'))
    ))),

    'base_url' => env('GEMINI_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta'),

    'timeout' => env('GEMINI_TIMEOUT', 60),

    'max_tokens' => env('GEMINI_MAX_TOKENS', 1024),

    'temperature' => env('GEMINI_TEMPERATURE', 0.7),

    'use_mock' => env('GEMINI_USE_MOCK', false),

    /*
    |--------------------------------------------------------------------------
    | Chat Session Configuration
    |--------------------------------------------------------------------------
    */

    'session_duration_minutes' => 25,

    'closing_popup_delay_seconds' => (int) env('GEMINI_CLOSING_POPUP_DELAY_SECONDS', 12),

    'max_exchanges' => 40,

    'sliding_window_size' => 25,

];
