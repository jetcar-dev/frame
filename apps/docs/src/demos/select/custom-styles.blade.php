<style>
    .plan-label {
        color: var(--jds-foreground);
        font-weight: 500;
    }
    .plan-trigger {
        border-radius: calc(var(--jds-radius) * 1.5);
        background: var(--jds-default);
    }
    .plan-popover {
        padding: .25rem;
        border: 1px solid var(--jds-border);
        border-radius: var(--jds-field-radius);
        background: var(--jds-surface);
        box-shadow: 0 10px 15px -3px rgb(0 0 0 / 10%), 0 4px 6px -4px rgb(0 0 0 / 10%);
    }
    .plan-popover .jds-list-box-item {
        border-radius: var(--jds-radius);
    }
    .plan-popover .jds-list-box-item[data-focused="true"] {
        background: color-mix(in oklab, var(--jds-accent) 10%, transparent);
    }
    .plan-popover .jds-list-box-item[data-selected="true"] {
        color: var(--jds-foreground);
    }
</style>

<x-jds::select variant="secondary" placeholder="Pick a plan" style="width: min(100%, 14rem);">
    <x-jds::label class="plan-label">Plan</x-jds::label>
    <x-jds::select.trigger class="plan-trigger">
        <x-jds::select.value />
        <x-jds::select.indicator />
    </x-jds::select.trigger>
    <x-jds::select.popover class="plan-popover">
        <x-jds::list-box>
            <x-jds::list-box.item value="free" text-value="Free">
                Free
                <x-jds::list-box.item-indicator />
            </x-jds::list-box.item>
            <x-jds::list-box.item value="pro" text-value="Pro">
                Pro
                <x-jds::list-box.item-indicator />
            </x-jds::list-box.item>
        </x-jds::list-box>
    </x-jds::select.popover>
</x-jds::select>
