@props(['size' => 'sm', 'variant' => 'ghost', 'isDisabled' => false, 'radius' => null])

<x-jds::button :size="$size" :variant="$variant" :is-disabled="$isDisabled" :radius="$radius" is-icon-only
    :attributes="$attributes->class('jds-kpi__actions')->merge(['data-slot' => 'kpi-actions', 'aria-label' => $attributes->has('aria-labelledby') ? null : '추가 작업'])">
    @if ($slot->hasActualContent())
        {{ $slot }}
    @else
        <svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor">
            <circle cx="5" cy="12" r="1.5" />
            <circle cx="12" cy="12" r="1.5" />
            <circle cx="19" cy="12" r="1.5" />
        </svg>
    @endif
</x-jds::button>
