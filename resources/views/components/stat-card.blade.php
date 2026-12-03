@props([
    'label',
    'value',
    'icon' => 'grid',
    'hint' => null,
    'tone' => 'brand',
    'url' => null,
])

<div class="card stat-card" @if($url) onclick="window.location='{{ $url }}'" style="cursor:pointer" @endif>
    <div class="stat-icon {{ $tone }}">
        <svg class="icon icon-lg"><use href="#i-{{ $icon }}"/></svg>
    </div>
    <div class="flex-1">
        <div class="stat-label">{{ $label }}</div>
        <div class="stat-value">{{ $value }}</div>
        @if($hint)<div class="stat-hint">{{ $hint }}</div>@endif
    </div>
</div>