<x-jds::card style="inline-size:min(100%, 28rem)">
    <x-jds::card.header>
        <x-jds::card.title>월간 매출</x-jds::card.title>
    </x-jds::card.header>
    <x-jds::card.content>
        <x-jds::line-chart id="revenue-chart" aria-label="월간 매출" :height="200"
            :data="[
                ['label' => '1월', 'value' => 12400],
                ['label' => '2월', 'value' => 16100],
                ['label' => '3월', 'value' => 14800],
            ]"
        />
    </x-jds::card.content>
    <x-jds::card.footer style="flex-wrap:wrap; gap:.5rem">
        <x-jds::button id="show-january" size="sm" variant="secondary">1월 보기</x-jds::button>
        <x-jds::button id="clear-month" size="sm" variant="ghost">닫기</x-jds::button>
    </x-jds::card.footer>
</x-jds::card>

<script type="module">
    const chart = document.getElementById('revenue-chart');
    document.getElementById('show-january').addEventListener('click', () => chart.select(0));
    document.getElementById('clear-month').addEventListener('click', () => chart.clear());
</script>
