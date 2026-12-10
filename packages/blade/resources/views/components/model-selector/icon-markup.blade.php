@if ($icon instanceof \Illuminate\Contracts\Support\Htmlable)
    {{ $icon }}
@elseif (is_string($icon) && $icon !== '')
    <img src="{{ $icon }}" alt="" width="16" height="16">
@endif
