<span {{ $attributes->class('jds-hover-card__arrow')->merge(['data-slot' => 'hover-card-arrow', 'aria-hidden' => 'true']) }}>
    @if ($slot->isEmpty())
        <svg width="12" height="12" viewBox="0 0 12 12"><path d="M0 0C5.5 8 6.5 8 12 0Z" /></svg>
    @else
        {{ $slot }}
    @endif
</span>
