@props(['index', 'src' => null, 'alt' => ''])

@php($index = max(0, (int) $index))

<button {{ $attributes->class('jds-carousel__thumbnail')->merge([
    'type' => 'button', 'role' => 'tab', 'data-slot' => 'carousel-thumbnail', 'data-index' => $index,
    'aria-label' => $attributes->has('aria-labelledby') ? null : ($alt !== '' ? $alt : ($index + 1).'번 슬라이드'),
    'aria-selected' => 'false', 'tabindex' => '-1',
]) }}>
    @if ($slot->hasActualContent())
        {{ $slot }}
    @elseif ($src !== null)
        <img src="{{ $src }}" alt="{{ $alt }}" draggable="false">
    @endif
</button>
