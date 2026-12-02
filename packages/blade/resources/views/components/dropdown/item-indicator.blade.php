@props(['type' => 'checkmark'])
<span {{ $attributes->class('jds-menu-item__indicator')->merge(['data-slot' => 'menu-item-indicator', 'data-type' => $type, 'aria-hidden' => 'true']) }}>
    @if ($slot->isNotEmpty())
        {{ $slot }}
    @elseif ($type === 'dot')
        <svg viewBox="0 0 16 16" fill="currentColor" data-slot="menu-item-indicator--dot"><circle cx="8" cy="8" r="7" /></svg>
    @else
        <svg viewBox="0 0 17 18" fill="none" data-slot="menu-item-indicator--checkmark" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="1 9 7 14 15 4" />
        </svg>
    @endif
</span>
