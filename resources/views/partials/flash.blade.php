{{-- Session flashes are converted to dismissible toasts by wazifiq.js.
     Validation errors are rendered inline by each form. --}}
@if (session('success'))
    <span class="hidden" data-flash="{{ session('success') }}" data-flash-type="success"></span>
@endif
@if (session('info'))
    <span class="hidden" data-flash="{{ session('info') }}" data-flash-type="info"></span>
@endif
@if (session('error'))
    <span class="hidden" data-flash="{{ session('error') }}" data-flash-type="error"></span>
@endif
@if (session('preview_notice'))
    <div class="alert alert-warning" style="margin:16px 0">
        <svg class="icon"><use href="#i-eye"/></svg>
        <span>{{ session('preview_notice') }}</span>
    </div>
@endif