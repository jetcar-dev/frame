{{-- Icons from @gravity-ui/icons (MIT). See ../button-group/LICENSE. --}}
<x-jds::toggle-button-group aria-label="Text formatting" selection-mode="multiple" class="formatting-toolbar">
    <x-jds::toggle-button id="bold" is-icon-only aria-label="Bold">
        <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M4.25 2.25A.75.75 0 0 0 3.5 3v10c0 .414.336.75.75.75H9.5a3.25 3.25 0 0 0 1.477-6.146A3.25 3.25 0 0 0 8.5 2.25zm3.5 5a1.75 1.75 0 1 0 0-3.5h-2v3.5zm-2 1.5v3.5h3a1.75 1.75 0 1 0 0-3.5z" /></svg>
    </x-jds::toggle-button>
    <x-jds::toggle-button id="italic" is-icon-only aria-label="Italic">
        <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M7.25 2a.75.75 0 0 0 0 1.5h1.317l-2.7 9H4.25a.75.75 0 1 0 0 1.5h4.5a.75.75 0 0 0 0-1.5H7.433l2.7-9h1.617a.75.75 0 0 0 0-1.5z" /></svg>
    </x-jds::toggle-button>
    <x-jds::toggle-button id="underline" is-icon-only aria-label="Underline">
        <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M5 2.75a.75.75 0 0 0-1.5 0V7a4.5 4.5 0 0 0 9 0V2.75a.75.75 0 0 0-1.5 0V7a3 3 0 0 1-6 0zm-.75 9.75a.75.75 0 0 0 0 1.5h7.5a.75.75 0 0 0 0-1.5z" /></svg>
    </x-jds::toggle-button>
</x-jds::toggle-button-group>

<style>
    .formatting-toolbar {
        gap: var(--jds-spacing);
        padding: var(--jds-spacing);
        border: 1px solid color-mix(in oklab, var(--jds-border) 80%, transparent);
        border-radius: calc(var(--jds-radius) * 1.5);
        background: var(--jds-surface);
        box-shadow: 0 1px 3px rgb(0 0 0 / 10%), 0 1px 2px -1px rgb(0 0 0 / 10%);
    }

    .formatting-toolbar > .jds-toggle-button {
        --toggle-button-fg: var(--jds-muted);
        --toggle-button-bg-selected-hover: var(--toggle-button-bg-selected);
        --toggle-button-bg-selected-pressed: var(--toggle-button-bg-selected);
        border-radius: var(--jds-radius);
    }
</style>
