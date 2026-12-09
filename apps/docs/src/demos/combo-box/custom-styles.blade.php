<x-jds::combo-box class="framework-picker">
    <x-jds::label class="framework-picker-label">Framework</x-jds::label>
    <x-jds::combo-box.input-group class="framework-picker-input">
        <x-jds::input placeholder="Search..." />
        <x-jds::combo-box.trigger class="framework-picker-trigger" />
    </x-jds::combo-box.input-group>
    <x-jds::combo-box.popover class="framework-picker-popover">
        <x-jds::list-box>
            @foreach (['react' => 'React', 'vue' => 'Vue', 'svelte' => 'Svelte'] as $key => $name)
                <x-jds::list-box.item :value="$key" :text-value="$name">
                    {{ $name }}
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
            @endforeach
        </x-jds::list-box>
    </x-jds::combo-box.popover>
</x-jds::combo-box>

<style>
    .framework-picker {
        width: min(100%, 16rem);
        gap: .375rem;
    }
    .framework-picker-label {
        color: oklch(26.9% 0 0);
        font-weight: 500;
    }
    .framework-picker-input,
    .framework-picker-popover {
        --framework-ring: rgb(0 0 0 / 5%);
        border: 1px solid color-mix(in oklab, var(--jds-border) 80%, transparent);
        border-radius: calc(var(--jds-radius) * 1.5);
        background: var(--jds-surface);
    }
    .framework-picker-input {
        --framework-focus: oklch(70.8% 0 0 / 25%);
        box-shadow: 0 0 0 1px var(--framework-ring), 0 1px 3px rgb(0 0 0 / 10%), 0 1px 2px -1px rgb(0 0 0 / 10%);
        transition-property: box-shadow, border-color;
    }
    .framework-picker-input:focus-within {
        box-shadow: 0 0 0 2px var(--framework-focus), 0 1px 3px rgb(0 0 0 / 10%), 0 1px 2px -1px rgb(0 0 0 / 10%);
    }
    .framework-picker-trigger { color: var(--jds-muted); }
    .framework-picker-popover {
        padding: .25rem;
        box-shadow: 0 0 0 1px var(--framework-ring), 0 10px 15px -3px rgb(0 0 0 / 10%), 0 4px 6px -4px rgb(0 0 0 / 10%);
    }
    .framework-picker-popover .jds-list-box-item {
        border-radius: var(--jds-radius);
    }
    .framework-picker-popover .jds-list-box-item[data-focused="true"] {
        background: color-mix(in oklab, var(--jds-muted) 70%, transparent);
    }
    .framework-picker-popover .jds-list-box-item[data-selected="true"] {
        color: var(--jds-foreground);
        font-weight: 500;
    }
    [data-jds-theme="dark"] .framework-picker-label { color: oklch(97% 0 0); }
    [data-jds-theme="dark"] :is(.framework-picker-input, .framework-picker-popover) {
        --framework-ring: rgb(255 255 255 / 10%);
        --framework-focus: oklch(55.6% 0 0 / 30%);
    }
</style>
