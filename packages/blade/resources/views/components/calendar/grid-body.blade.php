@aware(['jdsCalendar' => null, 'offset' => 0])
@php($block = $jdsCalendar()->block())
<tbody {{ $attributes->class('jds-'.$block.'__grid-body')->merge(['data-slot' => $block.'-grid-body']) }}>
    @foreach ($jdsCalendar()->rows((int) $offset) as $row)
        <tr class="jds-{{ $block }}__grid-row">
            @foreach ($row as $cell)
                <td role="gridcell" {{ new \Illuminate\View\ComponentAttributeBag($cell['cellAttributes']) }}>
                    <button type="button" class="jds-{{ $block }}__cell" data-slot="{{ $block }}-cell" {{ new \Illuminate\View\ComponentAttributeBag($cell['attributes']) }}>
                        <span data-jds-calendar-text @if ($block === 'range-calendar') class="jds-range-calendar__cell-button" data-slot="range-calendar-cell-button" @endif>{{ $cell['text'] }}</span>
                        @if ($cell['indicator'] !== null)
                            <x-jds::calendar.cell-indicator />
                        @endif
                    </button>
                </td>
            @endforeach
        </tr>
    @endforeach
    <template data-jds-calendar-cell-template>
        @if ($slot->isEmpty())
            <x-jds::calendar.cell />
        @else
            {{ $slot }}
        @endif
    </template>
</tbody>
