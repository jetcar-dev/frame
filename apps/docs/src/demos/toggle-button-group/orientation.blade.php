{{-- Icons from @gravity-ui/icons (MIT). See ../button-group/LICENSE. --}}
<div style="display: flex; align-items: flex-start; gap: 2rem;">
    <div style="display: grid; justify-items: start; gap: .5rem;">
        <span style="color: var(--jds-muted); font-size: .875rem; line-height: 1.25rem;">Horizontal</span>
        <x-jds::toggle-button-group aria-label="Horizontal" selection-mode="multiple">
            <x-jds::toggle-button id="horizontal-bold" is-icon-only aria-label="Bold">
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M4.25 2.25A.75.75 0 0 0 3.5 3v10c0 .414.336.75.75.75H9.5a3.25 3.25 0 0 0 1.477-6.146A3.25 3.25 0 0 0 8.5 2.25zm3.5 5a1.75 1.75 0 1 0 0-3.5h-2v3.5zm-2 1.5v3.5h3a1.75 1.75 0 1 0 0-3.5z" /></svg>
            </x-jds::toggle-button>
            <x-jds::toggle-button id="horizontal-italic" is-icon-only aria-label="Italic">
                <x-jds::toggle-button-group.separator />
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M7.25 2a.75.75 0 0 0 0 1.5h1.317l-2.7 9H4.25a.75.75 0 1 0 0 1.5h4.5a.75.75 0 0 0 0-1.5H7.433l2.7-9h1.617a.75.75 0 0 0 0-1.5z" /></svg>
            </x-jds::toggle-button>
            <x-jds::toggle-button id="horizontal-underline" is-icon-only aria-label="Underline">
                <x-jds::toggle-button-group.separator />
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M5 2.75a.75.75 0 0 0-1.5 0V7a4.5 4.5 0 0 0 9 0V2.75a.75.75 0 0 0-1.5 0V7a3 3 0 0 1-6 0zm-.75 9.75a.75.75 0 0 0 0 1.5h7.5a.75.75 0 0 0 0-1.5z" /></svg>
            </x-jds::toggle-button>
        </x-jds::toggle-button-group>
    </div>

    <div style="display: grid; justify-items: start; gap: .5rem;">
        <span style="color: var(--jds-muted); font-size: .875rem; line-height: 1.25rem;">Vertical</span>
        <x-jds::toggle-button-group aria-label="Vertical" selection-mode="multiple" orientation="vertical">
            <x-jds::toggle-button id="vertical-bold" is-icon-only aria-label="Bold">
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M4.25 2.25A.75.75 0 0 0 3.5 3v10c0 .414.336.75.75.75H9.5a3.25 3.25 0 0 0 1.477-6.146A3.25 3.25 0 0 0 8.5 2.25zm3.5 5a1.75 1.75 0 1 0 0-3.5h-2v3.5zm-2 1.5v3.5h3a1.75 1.75 0 1 0 0-3.5z" /></svg>
            </x-jds::toggle-button>
            <x-jds::toggle-button id="vertical-italic" is-icon-only aria-label="Italic">
                <x-jds::toggle-button-group.separator />
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M7.25 2a.75.75 0 0 0 0 1.5h1.317l-2.7 9H4.25a.75.75 0 1 0 0 1.5h4.5a.75.75 0 0 0 0-1.5H7.433l2.7-9h1.617a.75.75 0 0 0 0-1.5z" /></svg>
            </x-jds::toggle-button>
            <x-jds::toggle-button id="vertical-underline" is-icon-only aria-label="Underline">
                <x-jds::toggle-button-group.separator />
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M5 2.75a.75.75 0 0 0-1.5 0V7a4.5 4.5 0 0 0 9 0V2.75a.75.75 0 0 0-1.5 0V7a3 3 0 0 1-6 0zm-.75 9.75a.75.75 0 0 0 0 1.5h7.5a.75.75 0 0 0 0-1.5z" /></svg>
            </x-jds::toggle-button>
        </x-jds::toggle-button-group>
    </div>
</div>
