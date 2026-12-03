@extends('layouts.app')

@section('title', 'Platform settings')

@section('content')
<div class="page-head">
    <div>
        <h1>Platform settings</h1>
        <p class="page-sub">Site identity, payments and messaging. Every change is stored with an audited old → new diff.</p>
    </div>
</div>

<form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf
    @method('PUT')

    <div class="grid gap-6" style="grid-template-columns:1fr 1fr;align-items:start">
        <div class="flex flex-col gap-6">
            <div class="card card-pad">
                <h3 style="font-size:1.05rem">Site identity</h3>
                <div class="form-group mt-3">
                    <label class="label" for="set-site-name">Site name <span class="req">*</span></label>
                    <input class="input @error('site_name') is-invalid @enderror" id="set-site-name" name="site_name" maxlength="80" required
                           value="{{ old('site_name', $settings['site_name'] ?? 'Wazifiq') }}">
                    @error('site_name')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="label" for="set-tagline">Tagline</label>
                    <input class="input" id="set-tagline" name="site_tagline" maxlength="160"
                           value="{{ old('site_tagline', $settings['site_tagline'] ?? '') }}" placeholder="Learn. Get certified. Get hired.">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="label" for="set-support">Support email <span class="req">*</span></label>
                        <input class="input @error('support_email') is-invalid @enderror" id="set-support" name="support_email" type="email" maxlength="190" required
                               value="{{ old('support_email', $settings['support_email'] ?? '') }}">
                        @error('support_email')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="label" for="set-currency">Platform currency <span class="req">*</span> <span class="text-muted text-xs">(ISO 4217)</span></label>
                        <input class="input" id="set-currency" name="currency" maxlength="3" minlength="3" required
                               value="{{ old('currency', $settings['currency'] ?? 'SAR') }}">
                        @error('currency')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-group" style="margin-bottom:0">
                    <label class="label" for="set-footer">Footer credit line</label>
                    <input class="input" id="set-footer" name="footer_credit" maxlength="160"
                           value="{{ old('footer_credit', $settings['footer_credit'] ?? 'Developed by Zain Shami.') }}"
                           placeholder="Developed by Zain Shami.">
                    <p class="hint">Appears in the public footer. Keep the developer credit intact.</p>
                </div>
            </div>

            <div class="card card-pad">
                <h3 style="font-size:1.05rem">Announcement banner</h3>
                <div class="form-group mt-3">
                    <label class="checkbox">
                        <input type="hidden" name="banner_enabled" value="0">
                        <input type="checkbox" name="banner_enabled" value="1" @checked(old('banner_enabled', $settings['banner_enabled'] ?? '0') === '1')>
                        <span>Show a site-wide banner</span>
                    </label>
                </div>
                <div class="form-group" style="margin-bottom:0">
                    <label class="label" for="set-banner-text">Banner text <span class="text-muted text-xs">(max 300 chars)</span></label>
                    <input class="input" id="set-banner-text" name="banner_text" maxlength="300"
                           value="{{ old('banner_text', $settings['banner_text'] ?? '') }}" placeholder="e.g. New year certification drive — 20% off all courses.">
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-6">
            <div class="card card-pad">
                <h3 style="font-size:1.05rem">Manual bank payments</h3>
                <p class="hint">Shown on the checkout "bank transfer" screen and used for reconciliation.</p>
                <div class="form-group mt-3">
                    <label class="label" for="set-bank-name">Bank name</label>
                    <input class="input" id="set-bank-name" name="bank_name" maxlength="160"
                           value="{{ old('bank_name', $settings['bank_name'] ?? '') }}" placeholder="e.g. National Bank of Saudi Arabia">
                </div>
                <div class="form-group">
                    <label class="label" for="set-bank-account">Account / IBAN</label>
                    <input class="input mono" id="set-bank-account" name="bank_account" maxlength="160"
                           value="{{ old('bank_account', $settings['bank_account'] ?? '') }}" placeholder="SA00 0000 0000 0000 0000 0000">
                </div>
                <div class="form-group" style="margin-bottom:0">
                    <label class="label" for="set-pay-instr">Payment instructions <span class="text-muted text-xs">(max 4000 chars)</span></label>
                    <textarea class="textarea" id="set-pay-instr" name="payment_instructions" rows="4" maxlength="4000"
                              placeholder="e.g. Use your invoice number as the transfer reference. Access is granted after reconciliation (usually within 1 business day).">{{ old('payment_instructions', $settings['payment_instructions'] ?? '') }}</textarea>
                </div>
            </div>

            <div class="card card-pad">
                <h3 style="font-size:1.05rem">About page mission statement</h3>
                <div class="form-group mt-3" style="margin-bottom:0">
                    <label class="label" for="set-mission">Mission <span class="text-muted text-xs">(max 2000 chars)</span></label>
                    <textarea class="textarea" id="set-mission" name="about_mission" rows="6" maxlength="2000"
                              placeholder="What the platform stands for…">{{ old('about_mission', $settings['about_mission'] ?? '') }}</textarea>
                </div>
            </div>

            <button class="btn btn-primary btn-lg btn-block" type="submit" data-confirm="Save platform settings? Changes apply immediately.">
                <svg class="icon"><use href="#i-check"/></svg> Save settings
            </button>
        </div>
    </div>
</form>
@endsection