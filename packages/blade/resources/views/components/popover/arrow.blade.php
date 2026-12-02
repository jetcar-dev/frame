<div {{ $attributes->merge(['data-slot' => 'popover-overlay-arrow-group', 'aria-hidden' => 'true']) }}>
    @if ($slot->isEmpty())
        {{-- Default arrow from HeroUI v3. Apache-2.0. --}}
        <svg data-slot="popover-overlay-arrow" viewBox="0 0 12 12" width="12" height="12">
            <path d="M0 0C5.48483 8 6.5 8 12 0Z" />
        </svg>
    @else
        {{ $slot }}
    @endif
</div>
