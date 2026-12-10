<div style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px;">
    <x-jds::trend-chip trend="up">
        <x-slot:indicator>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 20V4m-5 5 5-5 5 5" />
            </svg>
        </x-slot:indicator>
        +3.3%
    </x-jds::trend-chip>
    <x-jds::trend-chip trend="down">
        <x-slot:indicator>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 4v16m5-5-5 5-5-5" />
            </svg>
        </x-slot:indicator>
        -2.1%
    </x-jds::trend-chip>
    <x-jds::trend-chip trend="up">
        <x-slot:indicator>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22a7 7 0 0 0 7-7c0-4-4-8-5-11-1 3-2 5-4 6-1-2-2-2-3-3l-2 6a7 7 0 0 0 7 9Z" />
            </svg>
        </x-slot:indicator>
        +12.5%
    </x-jds::trend-chip>
    <x-jds::trend-chip trend="neutral">
        <x-slot:indicator>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m13 2-9 12h7l-1 8 10-12h-7l1-8Z" />
            </svg>
        </x-slot:indicator>
        0.0%
    </x-jds::trend-chip>
</div>
