@aware(['jdsCalendar' => null])
@php($direction = $attributes->get('slot', 'next'))
@php($block = $jdsCalendar()->block())
<button {{ $attributes->class('jds-'.$block.'__nav-button')->merge(['type' => 'button', 'slot' => $direction, 'data-slot' => $block.'-nav-button', 'aria-label' => $jdsCalendar()->directionLabel($direction), 'disabled' => $jdsCalendar()->isDisabled]) }}>
    @if ($slot->isNotEmpty())
        {{ $slot }}
    @elseif ($direction === 'previous')
        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" class="jds-{{ $block }}__nav-button-icon" data-slot="{{ $block }}-nav-button-icon" fill="none"><path d="m10 3.5-4.5 4.5 4.5 4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
    @else
        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" class="jds-{{ $block }}__nav-button-icon" data-slot="{{ $block }}-nav-button-icon" fill="none"><path d="m6 3.5 4.5 4.5L6 12.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
    @endif
</button>
