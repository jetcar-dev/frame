<style>
    .custom-disclosure {
        --demo-neutral-50: oklch(0.985 0 0);
        --demo-neutral-900: oklch(0.205 0 0);
        --demo-border: color-mix(in oklab, var(--jds-border) 70%, transparent);
        width: 100%;
        max-width: 24rem;
    }
    .custom-disclosure .custom-trigger {
        width: 100%;
        justify-content: space-between;
        border: 1px solid var(--demo-border);
        border-radius: calc(var(--jds-radius) * 1.5);
        background-image: linear-gradient(to bottom, color-mix(in oklab, var(--demo-neutral-50) 90%, transparent), white);
        color: var(--jds-foreground);
        box-shadow: 0 1px 2px rgb(0 0 0 / .05), 0 0 0 1px rgb(0 0 0 / .05);
        --jds-button-bg-hover: color-mix(in oklab, var(--jds-muted) 30%, transparent);
    }
    .custom-disclosure .custom-trigger:is(:focus-visible:not([data-focused]), [data-focus-visible="true"]) {
        box-shadow: 0 0 0 var(--jds-ring-offset-width) var(--jds-background),
            0 0 0 calc(var(--jds-ring-offset-width) + 2px) var(--jds-focus);
    }
    .custom-disclosure .custom-trigger-label { display: inline-flex; align-items: center; gap: .5rem; }
    .custom-disclosure .custom-trigger svg { width: 1rem; height: 1rem; color: var(--jds-muted); }
    .custom-disclosure .custom-body {
        margin-top: .5rem;
        padding: 1rem;
        border: 1px solid var(--demo-border);
        border-radius: calc(var(--jds-radius) * 1.5);
        background: color-mix(in oklab, var(--jds-surface) 50%, transparent);
        color: var(--jds-muted);
        font-size: .875rem;
        line-height: 1.625;
    }
    :is([data-jds-theme="dark"], .dark) .custom-disclosure .custom-trigger {
        background-image: linear-gradient(to bottom, color-mix(in oklab, var(--demo-neutral-900) 80%, transparent), var(--demo-neutral-900));
    }
    :is([data-jds-theme="dark"], .dark) .custom-disclosure .custom-trigger:not(:focus-visible, [data-focus-visible="true"]) {
        box-shadow: 0 1px 2px rgb(0 0 0 / .05), 0 0 0 1px rgb(255 255 255 / .10);
    }
    :is([data-jds-theme="dark"], .dark) .custom-disclosure .custom-body { background: color-mix(in oklab, var(--demo-neutral-900) 50%, transparent); }
</style>

<x-jds::disclosure class="custom-disclosure">
    <x-jds::disclosure.heading>
        <x-jds::button slot="trigger" variant="ghost" full-width class="custom-trigger">
            <span class="custom-trigger-label">
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 5h10l1 9H2l1-9Zm3 0V4a2 2 0 0 1 4 0v1" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/></svg>
                배송 안내
            </span>
            <x-jds::disclosure.indicator />
        </x-jds::button>
    </x-jds::disclosure.heading>
    <x-jds::disclosure.content>
        <x-jds::disclosure.body class="custom-body">주문은 영업일 기준 2일 이내에 출고됩니다. 일반 배송은 3~5일이 걸리며, 결제 화면에서 빠른 배송을 선택할 수 있습니다.</x-jds::disclosure.body>
    </x-jds::disclosure.content>
</x-jds::disclosure>
