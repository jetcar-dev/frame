@props(['size' => 'sm', 'variant' => 'ghost'])

<x-jds::button :size="$size" :variant="$variant" is-icon-only {{ $attributes->merge(['data-action-bar-close' => '', 'data-slot' => 'close-button', 'aria-label' => '작업 모음 닫기']) }}>
    @if ($slot->isEmpty())
        <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
                <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M14.5 9.50002L12 12M12 12L9.5 14.5M12 12L9.49998 9.5M12 12L14.5 14.5"/></g>
            </svg>
    @else
        {{ $slot }}
    @endif
</x-jds::button>
