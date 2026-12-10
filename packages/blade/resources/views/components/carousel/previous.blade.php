<x-jds::button variant="tertiary" size="sm" is-icon-only {{ $attributes->class('jds-carousel__previous')->merge([
    'data-slot' => 'carousel-previous', 'aria-label' => $attributes->has('aria-labelledby') ? null : '이전 슬라이드',
    'aria-disabled' => 'true',
]) }}>
    @if ($slot->hasActualContent())
        {{ $slot }}
    @else
        <svg class="jds-carousel__arrow" aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
    @endif
</x-jds::button>
