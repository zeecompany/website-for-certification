@props([
    'icon' => 'layers',
    'title' => 'Nothing here yet',
    'text' => null,
    'actionUrl' => null,
    'actionLabel' => null,
])

<div class="empty-state">
    <div class="es-icon"><svg class="icon icon-lg"><use href="#i-{{ $icon }}"/></svg></div>
    <h4>{{ $title }}</h4>
    @if($text)<p>{{ $text }}</p>@endif
    @if($actionUrl && $actionLabel)
        <a href="{{ $actionUrl }}" class="btn btn-primary btn-sm">{{ $actionLabel }}</a>
    @endif
</div>