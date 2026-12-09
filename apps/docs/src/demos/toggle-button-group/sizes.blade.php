{{-- Icons from @gravity-ui/icons (MIT). See ../button-group/LICENSE. --}}
<div style="display: grid; justify-items: start; gap: 1.5rem;">
    <div style="display: grid; justify-items: start; gap: .5rem;">
        <span style="color: var(--jds-muted); font-size: .875rem; line-height: 1.25rem;">Small</span>
        <x-jds::toggle-button-group aria-label="Small" selection-mode="multiple" size="sm">
            <x-jds::toggle-button id="sm-bold" is-icon-only aria-label="Bold">
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M4.25 2.25A.75.75 0 0 0 3.5 3v10c0 .414.336.75.75.75H9.5a3.25 3.25 0 0 0 1.477-6.146A3.25 3.25 0 0 0 8.5 2.25zm3.5 5a1.75 1.75 0 1 0 0-3.5h-2v3.5zm-2 1.5v3.5h3a1.75 1.75 0 1 0 0-3.5z" /></svg>
            </x-jds::toggle-button>
            <x-jds::toggle-button id="sm-italic" is-icon-only aria-label="Italic">
                <x-jds::toggle-button-group.separator />
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M7.25 2a.75.75 0 0 0 0 1.5h1.317l-2.7 9H4.25a.75.75 0 1 0 0 1.5h4.5a.75.75 0 0 0 0-1.5H7.433l2.7-9h1.617a.75.75 0 0 0 0-1.5z" /></svg>
            </x-jds::toggle-button>
            <x-jds::toggle-button id="sm-underline" is-icon-only aria-label="Underline">
                <x-jds::toggle-button-group.separator />
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M5 2.75a.75.75 0 0 0-1.5 0V7a4.5 4.5 0 0 0 9 0V2.75a.75.75 0 0 0-1.5 0V7a3 3 0 0 1-6 0zm-.75 9.75a.75.75 0 0 0 0 1.5h7.5a.75.75 0 0 0 0-1.5z" /></svg>
            </x-jds::toggle-button>
            <x-jds::toggle-button id="sm-strikethrough" is-icon-only aria-label="Strikethrough">
                <x-jds::toggle-button-group.separator />
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M5.502 2.757C6.214 2.236 7.122 2 7.984 2c1.685 0 3.015.572 3.687 1.915a.75.75 0 1 1-1.342.67C10.001 3.93 9.331 3.5 7.984 3.5c-.611 0-1.19.17-1.597.468-.384.28-.627.678-.627 1.242 0 .403.165.758.463 1.04H4.447a2.9 2.9 0 0 1-.187-1.04c0-1.084.507-1.916 1.242-2.453m6.047 5.993h1.201a.75.75 0 0 0 0-1.5h-9.5a.75.75 0 0 0 0 1.5h5.475l.043.012h.002c1.196.323 1.98 1.005 1.98 1.988 0 .669-.289 1.063-.742 1.33-.5.296-1.222.437-2 .437-1.398 0-2.453-.472-2.796-1.504a.75.75 0 1 0-1.424.474c.657 1.969 2.602 2.53 4.22 2.53.915 0 1.94-.16 2.762-.644.869-.512 1.48-1.376 1.48-2.623 0-.822-.276-1.481-.7-2" /></svg>
            </x-jds::toggle-button>
        </x-jds::toggle-button-group>
    </div>

    <div style="display: grid; justify-items: start; gap: .5rem;">
        <span style="color: var(--jds-muted); font-size: .875rem; line-height: 1.25rem;">Medium (default)</span>
        <x-jds::toggle-button-group aria-label="Medium (default)" selection-mode="multiple" size="md">
            <x-jds::toggle-button id="md-bold" is-icon-only aria-label="Bold">
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M4.25 2.25A.75.75 0 0 0 3.5 3v10c0 .414.336.75.75.75H9.5a3.25 3.25 0 0 0 1.477-6.146A3.25 3.25 0 0 0 8.5 2.25zm3.5 5a1.75 1.75 0 1 0 0-3.5h-2v3.5zm-2 1.5v3.5h3a1.75 1.75 0 1 0 0-3.5z" /></svg>
            </x-jds::toggle-button>
            <x-jds::toggle-button id="md-italic" is-icon-only aria-label="Italic">
                <x-jds::toggle-button-group.separator />
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M7.25 2a.75.75 0 0 0 0 1.5h1.317l-2.7 9H4.25a.75.75 0 1 0 0 1.5h4.5a.75.75 0 0 0 0-1.5H7.433l2.7-9h1.617a.75.75 0 0 0 0-1.5z" /></svg>
            </x-jds::toggle-button>
            <x-jds::toggle-button id="md-underline" is-icon-only aria-label="Underline">
                <x-jds::toggle-button-group.separator />
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M5 2.75a.75.75 0 0 0-1.5 0V7a4.5 4.5 0 0 0 9 0V2.75a.75.75 0 0 0-1.5 0V7a3 3 0 0 1-6 0zm-.75 9.75a.75.75 0 0 0 0 1.5h7.5a.75.75 0 0 0 0-1.5z" /></svg>
            </x-jds::toggle-button>
            <x-jds::toggle-button id="md-strikethrough" is-icon-only aria-label="Strikethrough">
                <x-jds::toggle-button-group.separator />
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M5.502 2.757C6.214 2.236 7.122 2 7.984 2c1.685 0 3.015.572 3.687 1.915a.75.75 0 1 1-1.342.67C10.001 3.93 9.331 3.5 7.984 3.5c-.611 0-1.19.17-1.597.468-.384.28-.627.678-.627 1.242 0 .403.165.758.463 1.04H4.447a2.9 2.9 0 0 1-.187-1.04c0-1.084.507-1.916 1.242-2.453m6.047 5.993h1.201a.75.75 0 0 0 0-1.5h-9.5a.75.75 0 0 0 0 1.5h5.475l.043.012h.002c1.196.323 1.98 1.005 1.98 1.988 0 .669-.289 1.063-.742 1.33-.5.296-1.222.437-2 .437-1.398 0-2.453-.472-2.796-1.504a.75.75 0 1 0-1.424.474c.657 1.969 2.602 2.53 4.22 2.53.915 0 1.94-.16 2.762-.644.869-.512 1.48-1.376 1.48-2.623 0-.822-.276-1.481-.7-2" /></svg>
            </x-jds::toggle-button>
        </x-jds::toggle-button-group>
    </div>

    <div style="display: grid; justify-items: start; gap: .5rem;">
        <span style="color: var(--jds-muted); font-size: .875rem; line-height: 1.25rem;">Large</span>
        <x-jds::toggle-button-group aria-label="Large" selection-mode="multiple" size="lg">
            <x-jds::toggle-button id="lg-bold" is-icon-only aria-label="Bold">
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M4.25 2.25A.75.75 0 0 0 3.5 3v10c0 .414.336.75.75.75H9.5a3.25 3.25 0 0 0 1.477-6.146A3.25 3.25 0 0 0 8.5 2.25zm3.5 5a1.75 1.75 0 1 0 0-3.5h-2v3.5zm-2 1.5v3.5h3a1.75 1.75 0 1 0 0-3.5z" /></svg>
            </x-jds::toggle-button>
            <x-jds::toggle-button id="lg-italic" is-icon-only aria-label="Italic">
                <x-jds::toggle-button-group.separator />
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M7.25 2a.75.75 0 0 0 0 1.5h1.317l-2.7 9H4.25a.75.75 0 1 0 0 1.5h4.5a.75.75 0 0 0 0-1.5H7.433l2.7-9h1.617a.75.75 0 0 0 0-1.5z" /></svg>
            </x-jds::toggle-button>
            <x-jds::toggle-button id="lg-underline" is-icon-only aria-label="Underline">
                <x-jds::toggle-button-group.separator />
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M5 2.75a.75.75 0 0 0-1.5 0V7a4.5 4.5 0 0 0 9 0V2.75a.75.75 0 0 0-1.5 0V7a3 3 0 0 1-6 0zm-.75 9.75a.75.75 0 0 0 0 1.5h7.5a.75.75 0 0 0 0-1.5z" /></svg>
            </x-jds::toggle-button>
            <x-jds::toggle-button id="lg-strikethrough" is-icon-only aria-label="Strikethrough">
                <x-jds::toggle-button-group.separator />
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M5.502 2.757C6.214 2.236 7.122 2 7.984 2c1.685 0 3.015.572 3.687 1.915a.75.75 0 1 1-1.342.67C10.001 3.93 9.331 3.5 7.984 3.5c-.611 0-1.19.17-1.597.468-.384.28-.627.678-.627 1.242 0 .403.165.758.463 1.04H4.447a2.9 2.9 0 0 1-.187-1.04c0-1.084.507-1.916 1.242-2.453m6.047 5.993h1.201a.75.75 0 0 0 0-1.5h-9.5a.75.75 0 0 0 0 1.5h5.475l.043.012h.002c1.196.323 1.98 1.005 1.98 1.988 0 .669-.289 1.063-.742 1.33-.5.296-1.222.437-2 .437-1.398 0-2.453-.472-2.796-1.504a.75.75 0 1 0-1.424.474c.657 1.969 2.602 2.53 4.22 2.53.915 0 1.94-.16 2.762-.644.869-.512 1.48-1.376 1.48-2.623 0-.822-.276-1.481-.7-2" /></svg>
            </x-jds::toggle-button>
        </x-jds::toggle-button-group>
    </div>
</div>
