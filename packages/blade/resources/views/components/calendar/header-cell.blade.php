@aware(['jdsCalendar' => null])
@php($block = $jdsCalendar ? $jdsCalendar()->block() : 'calendar')
<th {{ $attributes->class('jds-'.$block.'__header-cell')->merge(['data-slot' => $block.'-header-cell']) }}>
    @if ($slot->isEmpty()) <span data-jds-calendar-text></span> @else {{ $slot }} @endif
</th>
