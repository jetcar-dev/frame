<x-jds::card style="inline-size:min(100%, 280px); border-radius:calc(var(--jds-radius) * 2)">
    <x-jds::card.header>
        <x-jds::card.title style="font-size:1rem">Activity</x-jds::card.title>
    </x-jds::card.header>
    <x-jds::card.content>
        <x-jds::radial-chart
            :data="[['name' => 'Active Users', 'value' => 1358, 'color' => 'var(--jds-chart-3)']]"
            :max="2000"
            :width="200"
            :height="200"
            :inner-radius="70.5"
            :outer-radius="80.5"
            :start-angle="225"
            :end-angle="-45"
            rounded
            aria-label="활성 사용자"
        >
            <x-slot:center>
                <span style="color:var(--jds-muted);font-size:.75rem">Active Users</span>
                <x-jds::number-value :value="1358" style="font-size:1.5rem; font-weight:700" />
            </x-slot:center>
        </x-jds::radial-chart>
    </x-jds::card.content>
</x-jds::card>
