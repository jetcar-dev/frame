@aware(['jdsCalendar' => null])
@php($block = $jdsCalendar ? $jdsCalendar()->block() : 'calendar')
<span {{ $attributes->class('jds-'.$block.'__cell-indicator')->merge(['data-slot' => $block.'-cell-indicator', 'aria-hidden' => 'true']) }}>{{ $slot }}</span>
