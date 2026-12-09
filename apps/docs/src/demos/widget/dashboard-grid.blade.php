@php
    $totals = [['Revenue', '$228K', '12.5%'], ['Orders', '1,234', '8.2%'], ['Customers', '8,921', '3.1%'], ['Conversion', '3.2%', '0.4%']];
    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    $sales = [23, 33, 28, 41, 37, 44, 39, 51, 42, 48, 53, 58];
@endphp
<style>
    .widget-dashboard { display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;width:min(100%,960px); }
    .widget-dashboard__wide { grid-column:1 / -1; }
    .widget-dashboard__totals { display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px; }
    .widget-dashboard__chart { display:block;width:100%;height:180px; }
    @media (max-width:39.99rem) {
        .widget-dashboard { grid-template-columns:minmax(0,1fr); }
        .widget-dashboard__totals { grid-template-columns:repeat(2,minmax(0,1fr)); }
    }
</style>
<div class="widget-dashboard">
    <x-jds::widget class="widget-dashboard__wide">
        <x-jds::widget.header><x-jds::widget.title>Overview</x-jds::widget.title></x-jds::widget.header>
        <x-jds::widget.content class="widget-dashboard__totals">
            @foreach ($totals as [$label, $value, $delta])
                <div style="display:grid;gap:.25rem;min-width:0">
                    <span style="font-size:12px;color:var(--jds-muted)">{{ $label }}</span>
                    <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center"><strong style="font-size:20px">{{ $value }}</strong><x-jds::chip size="sm" variant="soft" color="success">↑ {{ $delta }}</x-jds::chip></div>
                </div>
            @endforeach
        </x-jds::widget.content>
    </x-jds::widget>
    <x-jds::widget>
        <x-jds::widget.header><x-jds::widget.title>Revenue</x-jds::widget.title><x-jds::chip size="sm" variant="soft" color="success">↑ 12.5%</x-jds::chip></x-jds::widget.header>
        <x-jds::widget.content>
            <svg class="widget-dashboard__chart" viewBox="0 0 430 180" preserveAspectRatio="none" role="img" aria-label="Monthly revenue increases through December">
                @foreach (['$12k','$9k','$6k','$3k','$0k'] as $tick)
                    <line x1="39" x2="422" y1="{{ 9 + 38 * $loop->index }}" y2="{{ 9 + 38 * $loop->index }}" stroke="var(--jds-separator)" stroke-dasharray="3 3"/>
                    <text x="33" y="{{ 13 + 38 * $loop->index }}" text-anchor="end" fill="var(--jds-muted)" font-size="10">{{ $tick }}</text>
                @endforeach
                <path d="M42 111C65 108 68 81 90 93S111 115 140 88S165 60 190 68S211 88 237 58S263 38 285 47S315 47 331 36S361 53 378 30S400 29 421 13L421 161H42Z" fill="var(--jds-accent)" opacity=".13"/>
                <path d="M42 111C65 108 68 81 90 93S111 115 140 88S165 60 190 68S211 88 237 58S263 38 285 47S315 47 331 36S361 53 378 30S400 29 421 13" fill="none" stroke="var(--jds-accent)" stroke-width="2" vector-effect="non-scaling-stroke"/>
                @foreach ($months as $month)<text x="{{ 45 + 33.3 * $loop->index }}" y="177" text-anchor="middle" fill="var(--jds-muted)" font-size="10">{{ $month }}</text>@endforeach
            </svg>
        </x-jds::widget.content>
    </x-jds::widget>
    <x-jds::widget>
        <x-jds::widget.header><x-jds::widget.title>Traffic</x-jds::widget.title>
            <x-jds::widget.legend><x-jds::widget.legend-item color="var(--jds-accent)">Organic</x-jds::widget.legend-item><x-jds::widget.legend-item color="oklch(0.38039 0.194983 253.825)">Paid</x-jds::widget.legend-item></x-jds::widget.legend>
        </x-jds::widget.header>
        <x-jds::widget.content>
            <svg class="widget-dashboard__chart" viewBox="0 0 430 180" preserveAspectRatio="none" role="img" aria-label="Organic and paid traffic comparison">
                @foreach (['10k','8k','5k','3k','0'] as $tick)
                    <line x1="39" x2="422" y1="{{ 9 + 38 * $loop->index }}" y2="{{ 9 + 38 * $loop->index }}" stroke="var(--jds-separator)" stroke-dasharray="3 3"/>
                    <text x="32" y="{{ 13 + 38 * $loop->index }}" text-anchor="end" fill="var(--jds-muted)" font-size="10">{{ $tick }}</text>
                @endforeach
                <path d="M45 118C77 108 90 96 119 99S164 103 194 77S238 78 270 59S315 68 344 42S393 35 420 18" fill="none" stroke="var(--jds-accent)" stroke-width="2" vector-effect="non-scaling-stroke"/>
                <path d="M45 146C73 137 91 124 119 128S166 133 194 113S236 111 270 103S316 107 344 96S390 95 420 79" fill="none" stroke="oklch(0.38039 0.194983 253.825)" stroke-width="2" vector-effect="non-scaling-stroke"/>
                @foreach (array_slice($months,0,6) as $month)<text x="{{ 45 + 73.5 * $loop->index }}" y="177" text-anchor="middle" fill="var(--jds-muted)" font-size="10">{{ $month }}</text>@endforeach
            </svg>
        </x-jds::widget.content>
    </x-jds::widget>
    <x-jds::widget class="widget-dashboard__wide">
        <x-jds::widget.header><x-jds::widget.title>Monthly Sales</x-jds::widget.title><x-jds::widget.description>Units sold — Jan to Dec 2025</x-jds::widget.description></x-jds::widget.header>
        <x-jds::widget.content>
            <svg class="widget-dashboard__chart" viewBox="0 0 600 180" preserveAspectRatio="none" role="img" aria-label="Units sold by month in 2025">
                @foreach ([60,45,30,15,0] as $tick)
                    <line x1="35" x2="595" y1="{{ 9 + 38 * $loop->index }}" y2="{{ 9 + 38 * $loop->index }}" stroke="var(--jds-separator)" stroke-dasharray="3 3"/>
                    <text x="28" y="{{ 13 + 38 * $loop->index }}" text-anchor="end" fill="var(--jds-muted)" font-size="10">{{ $tick }}</text>
                @endforeach
                @foreach ($sales as $value)
                    @php
                        $x = 45 + 46 * $loop->index;
                    @endphp
                    <rect x="{{ $x }}" y="{{ 161 - $value * 152 / 60 }}" width="29" height="{{ $value * 152 / 60 }}" rx="3" fill="var(--jds-accent)"><title>{{ $months[$loop->index] }}: {{ $value }} units</title></rect>
                    <text x="{{ $x + 14 }}" y="177" text-anchor="middle" fill="var(--jds-muted)" font-size="10">{{ $months[$loop->index] }}</text>
                @endforeach
            </svg>
        </x-jds::widget.content>
    </x-jds::widget>
</div>
