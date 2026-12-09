<style>
    .billing-tabs > .jds-tabs__list-container { border-radius: 0; background: transparent; }
    .billing-tabs .jds-tabs__list {
        border: 1px solid color-mix(in oklab, var(--jds-accent) 10%, transparent);
        border-radius: calc(var(--jds-radius) * 1.5);
        background: color-mix(in oklab, var(--jds-accent-soft) 30%, transparent);
    }
    .billing-tabs .jds-tabs__tab { border-radius: var(--jds-radius); opacity: 1; }
    .billing-tabs .jds-tabs__tab:is(:hover, [data-hovered="true"]):not([data-selected="true"]) { background: var(--jds-accent-soft); color: var(--jds-accent-soft-foreground); }
    .billing-tabs .jds-tabs__tab:is(:active, [data-pressed="true"]):not([data-selected="true"]) { background: var(--jds-accent-soft-hover); }
    .billing-tabs .jds-tabs__tab[data-selected="true"] { color: var(--jds-accent-foreground); }
    .billing-tabs .jds-tabs__indicator { border-radius: var(--jds-radius); background: var(--jds-accent); box-shadow: none; }
</style>

@php
    $items = [
        ['monthly', '월간', '매월 결제되며 언제든 취소할 수 있습니다.'],
        ['yearly', '연간', '연간 결제로 20% 절약하세요.'],
    ];
@endphp

<x-jds::tabs style="width: 100%; max-width: 24rem;" class="billing-tabs">
    <x-jds::tabs.list-container>
        <x-jds::tabs.list aria-label="결제 주기">
            @foreach ($items as [$key, $label])
                <x-jds::tabs.tab :tab-key="$key">
                    {{ $label }}
                    <x-jds::tabs.indicator />
                </x-jds::tabs.tab>
            @endforeach
        </x-jds::tabs.list>
    </x-jds::tabs.list-container>

    @foreach ($items as [$key, $label, $body])
        <x-jds::tabs.panel :tab-key="$key" style="padding-top: .75rem; font-size: .875rem; color: var(--jds-muted);">{{ $body }}</x-jds::tabs.panel>
    @endforeach
</x-jds::tabs>
