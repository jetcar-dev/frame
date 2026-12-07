@aware(['avatarColor' => 'default', 'jdsAvatar' => null, 'jdsAvatarGroup' => null])

@php
    $fallbackColor = $color ?? $avatarColor;
    if ($delayMs !== null) {
        $attributes = $attributes->style("--avatar-fallback-delay: {$delayMs}ms");
    }
    $avatar = $jdsAvatar?->__invoke();
    $groupColor = $jdsAvatarGroup?->__invoke()?->color;
    $fallbackAttributes = $color === null && $avatar?->inheritsColor() && $groupColor !== null
        ? $avatar->registerFallback($attributes, $groupColor)
        : $attributes->class(['jds-avatar__fallback', "jds-avatar__fallback--{$fallbackColor}"])
            ->merge(['data-slot' => 'avatar-fallback']);
@endphp

<span {{ $fallbackAttributes }}>{{ $slot }}</span>
