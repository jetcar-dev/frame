<div {{ $attributes->class('jds-model-selector__detail')->merge([
    'data-slot' => 'model-selector-detail', 'aria-hidden' => 'true', 'data-side' => 'none',
]) }}>
    <div class="jds-model-selector__detail-body" data-model-detail-body></div>
    @if ($slot->hasActualContent())
        {{ $slot }}
    @endif
</div>
