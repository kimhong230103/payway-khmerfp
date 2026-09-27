<?php

return [
    // "sandbox" or "production" — controls which PayWay host we call.
    'env' => env('PAYWAY_ENV', 'sandbox'),

    'merchant_id' => env('PAYWAY_MERCHANT_ID'),

    // The API key ABA calls the "public key" in some docs and "api_key" in
    // others — it is the HMAC secret. Never logged, never sent to the client.
    'api_key' => env('PAYWAY_API_KEY'),

    'base_url' => env('PAYWAY_ENV', 'sandbox') === 'production'
        ? 'https://checkout.payway.com.kh'
        : 'https://checkout-sandbox.payway.com.kh',

    // Minutes a generated checkout link stays valid for (PayWay: 3 min–30 days).
    'lifetime_minutes' => (int) env('PAYWAY_LIFETIME_MINUTES', 30),

    // Currency for this form. KHR must be a whole number (PayWay error 46/47).
    'currency' => env('PAYWAY_CURRENCY', 'KHR'),
];
