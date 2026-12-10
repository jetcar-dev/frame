@php
    $activity = [
        ['name' => 'Exercise', 'value' => 25, 'max' => 120, 'unit' => 'min', 'displayValue' => '25 min', 'color' => 'var(--demo-activity-light)'],
        ['name' => 'Steps', 'value' => 8328, 'max' => 10000, 'unit' => 'steps', 'displayValue' => '8,328 steps', 'color' => 'var(--jds-accent)'],
        ['name' => 'Calories', 'value' => 1623, 'max' => 2000, 'unit' => 'kcal', 'displayValue' => '1,623 kcal', 'color' => 'var(--demo-activity-deep)'],
    ];
@endphp

<x-jds::card style="inline-size:min(100%, 380px); border-radius:calc(var(--jds-radius) * 2);
    --demo-activity-light:oklch(from var(--jds-accent) calc(l + .12) c h);
    --demo-activity-deep:oklch(from var(--jds-accent) calc(l - .12) c h)">
    <x-jds::card.header>
        <x-jds::card.title style="font-size:1rem">Energy Activity</x-jds::card.title>
    </x-jds::card.header>
    <x-jds::card.content style="gap:calc(var(--jds-spacing) * 4)">
        <ul style="display:grid;gap:8px;align-self:flex-start;margin:0;padding:0;list-style:none;font-size:.75rem;line-height:20px">
            @foreach (array_reverse($activity) as $item)
                <li style="display:grid">
                    <x-jds::widget.legend-item :color="$item['color']">{{ $item['name'] }}</x-jds::widget.legend-item>
                    <span style="padding-inline-start:1rem"><x-jds::number-value :value="$item['value']" /><span style="color:var(--jds-muted)">/<x-jds::number-value :value="$item['max']" /> {{ $item['unit'] }}</span></span>
                </li>
            @endforeach
        </ul>
        <x-jds::radial-chart :data="$activity" :width="200" :height="200" :inner-radius="37.5" :outer-radius="94.5" rounded aria-label="목표 대비 활동량" />
    </x-jds::card.content>
</x-jds::card>
