<div style="box-sizing:border-box;display:flex;align-items:center;justify-content:center;min-height:400px;width:min(100%, 500px);border:1px dashed var(--jds-border);border-radius:calc(var(--jds-radius) * 2)">
    <x-jds::empty-state>
        <x-jds::empty-state.header>
            <x-jds::empty-state.media variant="icon" aria-hidden="true">
                {{-- person: Gravity UI Icons 2.23.1 (MIT), see NOTICE. --}}
                <svg width="20" height="20" viewBox="0 0 16 16" fill="none"><path fill="currentColor" d="M8 8.5c3.85 0 7 2.5 7 4.5a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2c0-2 3.15-4.5 7-4.5M8 10c-1.61 0-3.064.526-4.092 1.234C2.798 12.001 2.5 12.733 2.5 13a.5.5 0 0 0 .5.5h10a.5.5 0 0 0 .5-.5c0-.267-.297-1-1.408-1.766C11.064 10.526 9.609 10 8 10m0-9a3.5 3.5 0 1 1 0 7 3.5 3.5 0 0 1 0-7m0 1.5a2 2 0 1 0 0 4 2 2 0 0 0 0-4"></path></svg>
            </x-jds::empty-state.media>
            <x-jds::empty-state.title>No Results Found</x-jds::empty-state.title>
            <x-jds::empty-state.description style="max-width:20rem;text-wrap:pretty">No items matched your search. Change or clear the filters and try again.</x-jds::empty-state.description>
        </x-jds::empty-state.header>
        <x-jds::empty-state.content>
            <x-jds::button size="sm" variant="outline">Clear Filters</x-jds::button>
        </x-jds::empty-state.content>
    </x-jds::empty-state>
</div>
