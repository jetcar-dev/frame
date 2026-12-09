{{-- Icons from Gravity UI Icons. Copyright (c) 2022 YANDEX LLC. MIT, see ../button-group/LICENSE. --}}
<x-jds::toolbar aria-label="Formatting toolbar" class="formatting-toolbar">
    <x-jds::toggle-button-group aria-label="Text style" selection-mode="multiple">
        <x-jds::toggle-button id="bold" is-icon-only aria-label="Bold">
            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M4.25 2.25A.75.75 0 0 0 3.5 3v10c0 .414.336.75.75.75H9.5a3.25 3.25 0 0 0 1.477-6.146A3.25 3.25 0 0 0 8.5 2.25zm3.5 5a1.75 1.75 0 1 0 0-3.5h-2v3.5zm-2 1.5v3.5h3a1.75 1.75 0 1 0 0-3.5z" clip-rule="evenodd" /></svg>
        </x-jds::toggle-button>
        <x-jds::toggle-button id="italic" is-icon-only aria-label="Italic">
            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M7.25 2a.75.75 0 0 0 0 1.5h1.317l-2.7 9H4.25a.75.75 0 1 0 0 1.5h4.5a.75.75 0 0 0 0-1.5H7.433l2.7-9h1.617a.75.75 0 0 0 0-1.5z" clip-rule="evenodd" /></svg>
        </x-jds::toggle-button>
        <x-jds::toggle-button id="underline" is-icon-only aria-label="Underline">
            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16"><path fill="currentColor" fill-rule="evenodd" d="M5 2.75a.75.75 0 0 0-1.5 0V7a4.5 4.5 0 0 0 9 0V2.75a.75.75 0 0 0-1.5 0V7a3 3 0 0 1-6 0zm-.75 9.75a.75.75 0 0 0 0 1.5h7.5a.75.75 0 0 0 0-1.5z" clip-rule="evenodd" /></svg>
        </x-jds::toggle-button>
    </x-jds::toggle-button-group>
</x-jds::toolbar>

<style>
    .formatting-toolbar {
        gap: .25rem;
        padding: .375rem;
        border: 1px solid color-mix(in oklab, var(--jds-border) 80%, transparent);
        border-radius: calc(var(--jds-radius) * 1.5);
        background-color: var(--jds-surface-secondary);
    }
    .formatting-toolbar .jds-toggle-button-group {
        gap: .125rem;
    }
    .formatting-toolbar .jds-toggle-button {
        border-radius: var(--jds-radius);
    }
    .formatting-toolbar .jds-toggle-button[data-selected="true"] {
        background-color: var(--jds-accent);
        color: var(--jds-accent-foreground);
    }
</style>
