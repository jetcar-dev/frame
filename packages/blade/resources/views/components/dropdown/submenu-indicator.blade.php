<span {{ $attributes->class('jds-menu-item__indicator jds-menu-item__indicator--submenu')->merge(['data-slot' => 'submenu-indicator', 'aria-hidden' => 'true']) }}>
    @if ($slot->isEmpty())
        <svg viewBox="0 0 16 16" fill="none"><path d="m6 4 4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
    @else
        {{ $slot }}
    @endif
</span>
