<x-jds::card style="inline-size:min(100%, 280px); border-radius:calc(var(--jds-radius) * 2)">
    <x-jds::card.header>
        <x-jds::card.title style="font-size:1rem">Daily Steps</x-jds::card.title>
    </x-jds::card.header>
    <x-jds::card.content>
        <x-jds::radial-chart
            :data="[['name' => 'Steps', 'value' => 7452, 'color' => 'var(--jds-chart-3)']]"
            :max="10000"
            :width="200"
            :height="200"
            :inner-radius="81.7"
            :outer-radius="93.7"
            :bar-size="12"
            rounded
            center-value="75%"
            center-label="7,452 / 10,000"
            aria-label="하루 걸음 수"
        />
    </x-jds::card.content>
</x-jds::card>
