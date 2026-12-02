@aware(['jdsCalendar' => null, 'offset' => 0])
@props(['weekdayStyle' => 'short'])
@php($block = $jdsCalendar()->block())
<thead {{ $attributes->class('jds-'.$block.'__grid-header')->merge(['data-slot' => $block.'-grid-header', 'data-weekday-style' => $weekdayStyle, 'aria-hidden' => 'true']) }}>
    <tr>
        @foreach ($jdsCalendar()->weekdays((int) $offset, $weekdayStyle) as $weekday)
            <th class="jds-{{ $block }}__header-cell" data-slot="{{ $block }}-header-cell">{{ $weekday }}</th>
        @endforeach
    </tr>
    <template data-jds-calendar-header-template>
        @if ($slot->isEmpty())
            <x-jds::calendar.header-cell />
        @else
            {{ $slot }}
        @endif
    </template>
</thead>
