<div {{ $attributes->class([
    'jds-tabs',
    'jds-tabs--secondary' => $variant === 'secondary',
    'jds-tabs--align-'.$align => $align !== 'center',
])->merge([
    'data-slot' => 'tabs',
    'data-orientation' => $orientation,
    'data-keyboard-activation' => $keyboardActivation,
    'data-controlled' => $selectedKey !== null ? 'true' : null,
    'data-disabled' => $isDisabled ? 'true' : null,
]) }}>{{ $renderParts($slot) }}</div>
