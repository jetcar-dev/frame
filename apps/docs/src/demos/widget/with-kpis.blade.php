@php
    $metrics = [
        ['Total Revenue', '$228,451', '3.3%', 'last 30d', 'accent', '0,39 9,36 18,40 27,31 36,33 45,29 54,25 63,26 72,22 81,18 90,19 100,15'],
        ['Bounce Rate', '42.3%', '5.9%', 'vs last 7d', 'danger', '0,15 9,18 18,17 27,22 36,19 45,24 54,25 63,26 72,29 81,31 90,29 100,32'],
        ['Active Users', '98K', '10.9%', 'this month', 'success', '0,39 9,36 18,40 27,31 36,33 45,29 54,25 63,26 72,22 81,18 90,19 100,15'],
    ];
@endphp
<style>
    .widget-kpi-demo { container-type:inline-size; }
    .widget-kpi-demo__grid { display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px; }
    .widget-kpi-demo__metric { box-sizing:border-box;display:flex;flex-direction:column;justify-content:space-between;gap:12px;padding:16px;min-width:0;min-height:148px; }
    .widget-kpi-demo__data { display:grid;grid-template-columns:auto minmax(0,1fr);gap:8px;align-items:end; }
    .widget-kpi-demo__number { font-size:1.875rem;line-height:2.25rem;font-weight:600;font-variant-numeric:tabular-nums; }
    .widget-kpi-demo__metric + .widget-kpi-demo__metric { border-inline-start:1px solid var(--jds-separator); }
    @container (max-width:44rem) {
        .widget-kpi-demo__grid { grid-template-columns:minmax(0,1fr);gap:0; }
        .widget-kpi-demo__metric { min-height:100px;padding:12px 4px; }
        .widget-kpi-demo__metric + .widget-kpi-demo__metric { border-inline-start:0;border-block-start:1px solid var(--jds-separator); }
    }
</style>
<x-jds::widget as="section" aria-label="Key metrics" class="widget-kpi-demo" style="width:min(100%,900px)">
    <x-jds::widget.header><x-jds::widget.title>Key Metrics</x-jds::widget.title><x-jds::widget.description>Last 30 days</x-jds::widget.description></x-jds::widget.header>
    <x-jds::widget.content class="widget-kpi-demo__grid">
        @foreach ($metrics as [$label, $value, $delta, $period, $tone, $points])
            <div class="widget-kpi-demo__metric">
                <span style="font-size:14px;line-height:20px;font-weight:500">{{ $label }}</span>
                <div class="widget-kpi-demo__data">
                    <div style="display:grid;gap:4px;min-width:0">
                        <strong class="widget-kpi-demo__number">{{ $value }}</strong>
                        <div style="display:flex;align-items:center;flex-wrap:wrap;gap:6px;font-size:12px;color:var(--jds-muted)">
                            <x-jds::chip size="sm" variant="soft" :color="$tone === 'danger' ? 'danger' : 'success'"><span aria-hidden="true">{{ $tone === 'danger' ? '↓' : '↑' }}</span> {{ $delta }}</x-jds::chip>{{ $period }}
                        </div>
                    </div>
                    <svg viewBox="0 0 100 64" width="100" height="60" preserveAspectRatio="none" aria-hidden="true" style="width:100%;min-width:0;color:var(--{{ $tone }})">
                        <polygon points="0,64 {{ $points }} 100,64" fill="currentColor" opacity=".12"/>
                        <polyline points="{{ $points }}" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                    </svg>
                </div>
            </div>
        @endforeach
    </x-jds::widget.content>
</x-jds::widget>
