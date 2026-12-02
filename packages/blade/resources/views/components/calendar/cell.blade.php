@aware(['jdsCalendar' => null])
@php($block = $jdsCalendar ? $jdsCalendar()->block() : 'calendar')
<button {{ $attributes->class('jds-'.$block.'__cell')->merge(['type' => 'button', 'data-slot' => $block.'-cell', 'tabindex' => '-1']) }}>
    <span {{ new \Illuminate\View\ComponentAttributeBag([
        'data-jds-calendar-text' => true,
        'class' => $block === 'range-calendar' ? 'jds-range-calendar__cell-button' : null,
        'data-slot' => $block === 'range-calendar' ? 'range-calendar-cell-button' : null,
    ]) }}></span>{{ $slot }}
</button>
