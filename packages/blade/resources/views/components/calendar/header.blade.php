@aware(['jdsCalendar' => null])
@php($block = $jdsCalendar ? $jdsCalendar()->block() : 'calendar')
<div {{ $attributes->class('jds-'.$block.'__header')->merge(['data-slot' => $block.'-header']) }}>{{ $slot }}</div>
