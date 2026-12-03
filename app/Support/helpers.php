<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    /**
     * Read a platform setting (settings table with config fallback).
     */
    function setting(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('money')) {
    /**
     * Format an amount for display, e.g. money(49, 'USD') => "USD 49.00"
     * (free amounts render as "Free").
     */
    function money(float|int|string|null $amount, ?string $currency = null): string
    {
        $currency ??= setting('currency', config('wazifiq.currency', 'USD'));
        $amount = (float) $amount;

        if ($amount <= 0) {
            return 'Free';
        }

        return $currency.' '.number_format($amount, 2);
    }
}