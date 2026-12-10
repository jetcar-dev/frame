@php
    $balance = 24801.32;
    $initialPeriod = '1M';
    $periods = [
        '1H' => ['change' => 42.77, 'percent' => 0.0017, 'history' => [0, -.08, .11, .07, .22, .15, .33, .29, .49, .42, .62, .57, .79, .74, 1]],
        '1D' => ['change' => 312.55, 'percent' => 0.0128, 'history' => [0, -.07, .04, .09, .23, .12, .29, .40, .36, .49, .51, .64, .60, .77, 1]],
        '1W' => ['change' => 842.18, 'percent' => 0.0351, 'history' => [0, -.09, .07, .13, .27, .19, .31, .45, .37, .53, .57, .67, .64, .78, 1]],
        '1M' => ['change' => 1242.77, 'percent' => 0.0532, 'history' => [0, -.08, .02, .07, .12, .26, .18, .30, .41, .36, .55, .51, .68, .61, 1]],
        '1Y' => ['change' => 8401.32, 'percent' => 0.512, 'history' => [0, -.06, .08, .06, .24, .18, .35, .48, .39, .56, .59, .69, .70, .85, 1]],
        'ALL' => ['change' => 19801.32, 'percent' => 3.96, 'history' => [0, -.03, .05, .09, .22, .20, .34, .46, .50, .49, .60, .73, .72, .86, 1]],
    ];
@endphp

<x-jds::card id="portfolio-demo" style="inline-size:min(100%, 520px); border-radius:calc(var(--jds-radius) * 2)">
    <x-jds::card.header style="gap:.5rem">
        <x-jds::card.title style="font-size:1rem">Portfolio</x-jds::card.title>
        <div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:flex-end; gap:.5rem 1rem">
            <div>
                <x-jds::card.description style="font-size:.75rem">Total balance</x-jds::card.description>
                <x-jds::number-value :value="$balance" format="currency" currency="USD" style="font-size:1.5rem; font-weight:600; line-height:2rem" />
                <div aria-live="polite" style="color:var(--jds-success-soft-foreground); font-size:.75rem; line-height:1rem">
                    <x-jds::number-value id="portfolio-change" :value="$periods[$initialPeriod]['change']" format="currency" currency="USD" />
                    (<x-jds::number-value id="portfolio-percent" :value="$periods[$initialPeriod]['percent']" format="percent" :maximum-fraction-digits="2" />)
                </div>
            </div>
            <x-jds::segment id="portfolio-period" aria-label="기간" size="sm" :default-selected-key="$initialPeriod">
                @foreach (array_keys($periods) as $key)
                    <x-jds::segment.item :item-key="$key">{{ $key }}</x-jds::segment.item>
                @endforeach
            </x-jds::segment>
        </div>
    </x-jds::card.header>
    <x-jds::card.content>
        @foreach ($periods as $key => $period)
            @php
                $data = array_map(
                    fn ($step, $progress) => ['label' => $key.' · '.($step + 1), 'value' => round($balance - $period['change'] * (1 - $progress), 2)],
                    array_keys($period['history']),
                    $period['history'],
                );
            @endphp
            <div data-period="{{ $key }}" data-change="{{ $period['change'] }}" data-percent="{{ $period['percent'] }}" @if ($key !== $initialPeriod) hidden @endif>
                <x-jds::line-chart :data="$data" :height="182" sparkline
                    :series="[['dataKey' => 'value', 'label' => 'Balance', 'color' => 'var(--jds-accent)', 'valuePrefix' => '$']]"
                    :aria-label="'포트폴리오 잔액: '.$key"
                />
            </div>
        @endforeach
    </x-jds::card.content>
</x-jds::card>

<script type="module">
    const card = document.getElementById('portfolio-demo');
    const change = document.getElementById('portfolio-change');
    const percent = document.getElementById('portfolio-percent');
    document.getElementById('portfolio-period').addEventListener('selectionchange', ({ detail }) => {
        for (const panel of card.querySelectorAll('[data-period]')) {
            panel.hidden = panel.dataset.period !== detail.selectedKey;
            if (!panel.hidden) {
                change.value = Number(panel.dataset.change);
                percent.value = Number(panel.dataset.percent);
            }
        }
    });
</script>
