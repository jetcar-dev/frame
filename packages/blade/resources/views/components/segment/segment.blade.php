<div {{ $attributes->class(['jds-segment', 'jds-segment--'.$size, 'jds-segment--ghost' => $variant === 'ghost'])->merge([
    'data-slot' => 'segment',
    'role' => 'radiogroup',
    'data-selected-key' => $initialKey(),
    'data-controlled' => $isControlled() ? 'true' : null,
    'data-disabled' => $isDisabled ? 'true' : null,
    'aria-disabled' => $isDisabled ? 'true' : null,
]) }}>
    <span class="jds-segment__indicator" data-slot="segment-indicator" aria-hidden="true" hidden></span>
    {{ $slot }}
</div>
