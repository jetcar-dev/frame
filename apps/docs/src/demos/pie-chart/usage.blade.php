@php
    $browsers = [
        ['name' => 'Chrome', 'value' => 62, 'color' => 'var(--demo-pie-light)'],
        ['name' => 'Safari', 'value' => 19, 'color' => 'var(--jds-accent)'],
        ['name' => 'Firefox', 'value' => 10, 'color' => 'var(--demo-pie-deep)'],
        ['name' => 'Edge', 'value' => 9, 'color' => 'var(--demo-pie-dark)'],
    ];
@endphp

<x-jds::card style="inline-size:min(100%, 360px); border-radius:calc(var(--jds-radius) * 2);
    --demo-pie-light:oklch(from var(--jds-accent) calc(l + .12) c h);
    --demo-pie-deep:oklch(from var(--jds-accent) calc(l - .12) c h);
    --demo-pie-dark:oklch(from var(--jds-accent) calc(l - .24) c h)">
    <x-jds::card.header>
        <x-jds::card.title style="font-size:1rem">Browser Usage</x-jds::card.title>
    </x-jds::card.header>
    <x-jds::card.content style="gap:calc(var(--jds-spacing) * 4)">
        <x-jds::pie-chart :data="$browsers" :height="220" :width="328" :outer-radius="90" aria-label="브라우저 사용 비율" />
        <x-jds::widget.legend role="group" aria-label="Browsers" style="justify-content:center; gap:6px 16px">
            @foreach ($browsers as $browser)
                <x-jds::widget.legend-item :color="$browser['color']">{{ $browser['name'] }}</x-jds::widget.legend-item>
            @endforeach
        </x-jds::widget.legend>
    </x-jds::card.content>
</x-jds::card>
