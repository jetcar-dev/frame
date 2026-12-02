@aware(['jdsSelect' => null])
<span {{ $attributes->class('jds-list-box-item__indicator')->merge(['data-slot' => 'list-box-item-indicator', 'aria-hidden' => 'true']) }}>
    @if ($slot->isEmpty() && ! $jdsSelect)
        <svg viewBox="0 0 17 18" fill="none" data-slot="list-box-item-indicator--checkmark" role="presentation" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="1 9 7 14 15 4" />
        </svg>
    @elseif ($slot->isEmpty())
        <svg viewBox="0 0 16 16" fill="none" data-slot="list-box-item-indicator--checkmark"><path d="m2.4 8 3.7 3.8 7.5-7.6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" pathLength="1" /></svg>
    @else
        {{ $slot }}
    @endif
</span>
