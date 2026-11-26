@aware(['avatarColor' => 'default'])

@php
    $fallbackColor = $color ?? $avatarColor;
    if ($delayMs !== null) {
        $attributes = $attributes->style("--avatar-fallback-delay: {$delayMs}ms");
    }
@endphp

<span {{ $attributes->class(['jds-avatar__fallback', "jds-avatar__fallback--{$fallbackColor}"])
    ->merge(['data-slot' => 'avatar-fallback']) }}>{{ $slot }}</span>
