<div {{ $attributes->merge([
    'data-slot' => in_array($overlayKind, ['alert-dialog', 'sheet'], true) ? "{$overlayKind}-root" : null,
    'data-jds-overlay' => $overlayKind,
    'data-overlay-open' => ($isOpen ?? $defaultOpen) ? 'true' : null,
    'data-overlay-controlled' => $isOpen !== null ? 'true' : null,
    'data-reduce-motion' => $reduceMotion ? 'true' : null,
]) }}>{{ $renderParts($slot) }}</div>
