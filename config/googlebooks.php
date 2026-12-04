<?php

return [
    'api_key' => env('GOOGLE_BOOKS_API_KEY'),
    'timeout' => (int) env('GOOGLE_BOOKS_TIMEOUT', 15),
    'retries' => (int) env('GOOGLE_BOOKS_RETRIES', 3),
    'retry_delay_ms' => (int) env('GOOGLE_BOOKS_RETRY_DELAY_MS', 500),
    'request_delay_ms' => (int) env('GOOGLE_BOOKS_REQUEST_DELAY_MS', 250),
];
