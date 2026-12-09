<x-jds::table style="width: 100%; min-height: 200px;">
    <x-jds::table.scroll-container>
        <x-jds::table.content aria-label="Empty table" style="height: 100%; min-width: 600px;">
            <x-jds::table.header>
                <x-jds::table.column is-row-header>Name</x-jds::table.column>
                <x-jds::table.column>Role</x-jds::table.column>
                <x-jds::table.column>Status</x-jds::table.column>
                <x-jds::table.column>Email</x-jds::table.column>
            </x-jds::table.header>
            <x-jds::table.body :columns="4">
                <x-slot:empty>
                    <div style="display: grid; justify-items: center; align-content: center; gap: 1rem; min-height: 9rem; color: var(--jds-muted);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 12l2.4-6.2A1.25 1.25 0 0 1 7.6 5h8.8a1.25 1.25 0 0 1 1.2.8L20 12v5a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-5Z"/>
                            <path d="M4 12h4l1.5 2h5l1.5-2h4"/>
                        </svg>
                        <span>No results found</span>
                    </div>
                </x-slot:empty>
            </x-jds::table.body>
        </x-jds::table.content>
    </x-jds::table.scroll-container>
</x-jds::table>
