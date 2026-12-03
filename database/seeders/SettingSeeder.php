<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Platform settings defaults. Editable from Super Admin → Settings.
     */
    public function run(): void
    {
        $defaults = [
            'site_name' => 'Wazifiq',
            'site_tagline' => 'Learn. Get certified. Get hired.',
            'support_email' => env('PLATFORM_SUPPORT_EMAIL', 'support@wazifiq.com'),
            'currency' => env('PLATFORM_CURRENCY', 'USD'),
            'banner_enabled' => '0',
            'banner_text' => '',
            'about_mission' => 'Wazifiq exists to make world-class skills verifiable: learn from expert instructors, prove your ability through rigorous exams, carry a QR-verified certificate, and get discovered by global employers — all in one ecosystem.',
            'bank_name' => '',
            'bank_account' => '',
            'payment_instructions' => 'Bank transfer details will be shown here once configured by the platform administrator. Online card payments (Stripe) become available as soon as payment keys are configured.',
            'footer_credit' => 'Developed by Zain Shami',
        ];

        foreach ($defaults as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}