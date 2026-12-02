@aware(['jdsCalendar' => null])
@props(['offset' => 0, 'format' => null])
@php($block = $jdsCalendar()->block())
<h2 {{ $attributes->class('jds-'.$block.'__heading')->merge(['data-slot' => $block.'-heading', 'aria-hidden' => 'true', 'data-offset' => $offset, 'data-format' => $format === null ? null : json_encode($format), 'data-jds-custom-heading' => $slot->isNotEmpty()]) }}>{{ $slot->isEmpty() ? $jdsCalendar()->heading((int) $offset, $format) : $slot }}</h2>
