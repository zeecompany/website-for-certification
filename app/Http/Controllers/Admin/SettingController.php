<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(private readonly AuditService $audit)
    {
    }

    public function edit(Request $request): View
    {
        abort_unless($request->user()?->isAdmin() ?? false, 403);

        $settings = Setting::query()->pluck('value', 'key');

        return view('admin.settings.edit', compact('settings'));
    }

    /** Update platform settings (audited with old/new diff). */
    public function update(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin() ?? false, 403);

        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:80'],
            'site_tagline' => ['nullable', 'string', 'max:160'],
            'support_email' => ['required', 'email', 'max:190'],
            'currency' => ['required', 'string', 'size:3'],
            'banner_enabled' => ['nullable', 'in:0,1'],
            'banner_text' => ['nullable', 'string', 'max:300'],
            'about_mission' => ['nullable', 'string', 'max:2000'],
            'bank_name' => ['nullable', 'string', 'max:160'],
            'bank_account' => ['nullable', 'string', 'max:160'],
            'payment_instructions' => ['nullable', 'string', 'max:4000'],
            'footer_credit' => ['nullable', 'string', 'max:160'],
        ]);

        $data['banner_enabled'] = $data['banner_enabled'] ?? '0';

        $old = Setting::query()->pluck('value', 'key')->toArray();

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => (string) $value]);
        }

        Cache::forget(Setting::CACHE_KEY);

        $diff = [];
        foreach ($data as $key => $value) {
            if (($old[$key] ?? null) !== (string) $value) {
                $diff[$key] = ['old' => $old[$key] ?? null, 'new' => (string) $value];
            }
        }

        $this->audit->log('settings.updated', 'Platform settings updated: '.implode(', ', array_keys($diff)).'.', null, $diff);

        return back()->with('success', 'Settings saved.');
    }
}