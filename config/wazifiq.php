<?php

/*
|--------------------------------------------------------------------------
| Wazifiq Platform Configuration
|--------------------------------------------------------------------------
|
| Platform-wide defaults. Runtime-editable values (site name, support
| email, currency, banner, ...) live in the `settings` table and are
| managed by administrators from the Super Admin panel; this file only
| provides fallbacks and technical constants.
|
*/

return [

    // Default currency for marketplace prices when no setting exists.
    'currency' => env('PLATFORM_CURRENCY', 'USD'),

    // Support email used for contact form delivery and payment notices.
    'support_email' => env('PLATFORM_SUPPORT_EMAIL', 'support@wazifiq.com'),

    // Certificate numbering: WF-<year>-<sequence>
    'certificate' => [
        'prefix' => 'WF',
        'issuer' => 'Wazifiq Certification Authority',
        // A certificate is issued when the learner completes 100% of the
        // course lessons AND passes the course exam (if the course has one).
        'require_full_lesson_completion' => true,
    ],

    // Exam defaults.
    'exam' => [
        'default_duration_minutes' => 30,
        'default_pass_percent' => 70,
        'default_max_attempts' => 3,
    ],

    // File uploads.
    'uploads' => [
        'thumbnail_max_kb' => 4096,
        'cv_max_kb' => 8192,
        'cv_mimes' => ['pdf', 'doc', 'docx'],
        'video_allowed_extensions' => ['mp4', 'webm', 'mov'],
    ],

    // Payment behaviour.
    'payments' => [
        // When Stripe keys are present the platform uses Stripe Checkout.
        // When they are absent, checkout falls back to a manual/bank-transfer
        // flow: the platform records a *pending* payment and an administrator
        // confirms it. No transaction is ever marked paid automatically
        // without a verified provider event or an explicit admin action.
        'stripe' => [
            'key' => env('STRIPE_KEY'),
            'secret' => env('STRIPE_SECRET'),
            'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
        ],
    ],

];