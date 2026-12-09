<x-jds::popover>
    <x-jds::button variant="secondary">Details</x-jds::button>
    <x-jds::popover.content class="demo-popover-shortcuts">
        <x-jds::popover.dialog>
            <div class="demo-popover-shortcuts__wash" aria-hidden="true"></div>
            <x-jds::popover.heading>Keyboard shortcuts</x-jds::popover.heading>
            <dl>
                <div><dt>Save</dt><dd>⌘ S</dd></div>
                <div><dt>Search</dt><dd>⌘ K</dd></div>
            </dl>
        </x-jds::popover.dialog>
    </x-jds::popover.content>
</x-jds::popover>

<style>
    .demo-popover-shortcuts {
        --demo-popover-ring: rgb(0 0 0 / 5%);
        --demo-popover-shade: rgb(115 115 115 / 6%);
        --demo-popover-heading: #262626;
        --demo-popover-key: #404040;
        max-width: 224px;
        overflow: hidden;
        padding: 0;
        border: 1px solid color-mix(in srgb, var(--jds-border) 80%, transparent);
        border-radius: 12px;
        background: color-mix(in srgb, var(--jds-surface) 90%, transparent);
        box-shadow: 0 0 0 1px var(--demo-popover-ring), 0 20px 25px -5px rgb(0 0 0 / 10%),
            0 8px 10px -6px rgb(0 0 0 / 10%);
        backdrop-filter: blur(24px);
    }
    [data-jds-theme="dark"] .demo-popover-shortcuts {
        --demo-popover-ring: rgb(255 255 255 / 10%);
        --demo-popover-shade: rgb(163 163 163 / 8%);
        --demo-popover-heading: #f5f5f5;
        --demo-popover-key: #d4d4d4;
        border-color: color-mix(in srgb, var(--jds-border) 90%, transparent);
        background: color-mix(in srgb, var(--jds-surface) 85%, transparent);
    }
    .demo-popover-shortcuts .jds-popover__dialog { position: relative; padding: 16px; }
    .demo-popover-shortcuts__wash {
        position: absolute;
        inset: 0 0 auto;
        height: 48px;
        pointer-events: none;
        background: linear-gradient(to bottom, var(--demo-popover-shade), transparent);
    }
    .demo-popover-shortcuts .jds-popover__heading {
        position: relative;
        color: var(--demo-popover-heading);
        font-weight: 500;
    }
    .demo-popover-shortcuts dl {
        position: relative;
        display: grid;
        gap: 8px;
        margin: 12px 0 0;
        font-size: 14px;
        line-height: 20px;
    }
    .demo-popover-shortcuts dl div { display: flex; justify-content: space-between; gap: 16px; }
    .demo-popover-shortcuts dt { color: var(--jds-muted); }
    .demo-popover-shortcuts dd {
        margin: 0;
        color: var(--demo-popover-key);
        font-family: var(--jds-font-mono, "JetBrains Mono", ui-monospace, monospace);
    }
</style>
