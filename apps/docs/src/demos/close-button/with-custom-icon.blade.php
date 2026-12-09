<div style="display: flex; align-items: center; gap: 1rem; color: var(--jds-muted); font-size: .75rem;">
    <div style="display: grid; justify-items: center; gap: .5rem;">
        <x-jds::close-button aria-label="Close (circle icon)">
            <svg aria-hidden="true" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                <circle cx="8" cy="8" r="6.25" />
                <path d="m6 6 4 4m0-4-4 4" />
            </svg>
        </x-jds::close-button>
        <span>Custom Icon</span>
    </div>
    <div style="display: grid; justify-items: center; gap: .5rem;">
        <x-jds::close-button aria-label="Close (alternative icon)">
            <svg aria-hidden="true" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                <path d="m4 4 8 8m0-8-8 8" />
            </svg>
        </x-jds::close-button>
        <span>Alternative Icon</span>
    </div>
</div>
