<span {{ $attributes->class('jds-tooltip__arrow')->merge(['data-slot' => 'tooltip-arrow', 'aria-hidden' => 'true']) }}>
    @if ($slot->isEmpty())
        {{-- Adapted from HeroUI v3.2.8. Copyright 2025 NextUI Inc. Apache-2.0. --}}
        <svg data-slot="overlay-arrow" width="12" height="12" viewBox="0 0 12 12" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 0C5.48483 8 6.5 8 12 0Z" />
        </svg>
    @else
        {{ $slot }}
    @endif
</span>
