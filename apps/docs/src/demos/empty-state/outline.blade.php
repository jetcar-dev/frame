<x-jds::empty-state style="width:min(100%, 420px);border:1px dashed var(--jds-border);border-radius:calc(var(--jds-radius) * 2)">
    <x-jds::empty-state.header>
        <x-jds::empty-state.media variant="icon" aria-hidden="true">
            {{-- cloud: Gravity UI Icons 2.23.1 (MIT), see NOTICE. --}}
            <svg width="20" height="20" viewBox="0 0 16 16" fill="none"><path fill="currentColor" fill-rule="evenodd" d="M4.5 6.25a3.25 3.25 0 0 1 6.051-1.65 4.5 4.5 0 0 0-2.35 1.34A.75.75 0 0 0 9.3 6.96a3 3 0 0 1 2.3-.958A3 3 0 0 1 11.5 12H3.75a2.25 2.25 0 0 1-.002-4.5h.03a.75.75 0 0 0 .747-.843A3 3 0 0 1 4.5 6.25M7.75 1.5a4.75 4.75 0 0 0-4.747 4.574A3.751 3.751 0 0 0 3.75 13.5h7.75a4.5 4.5 0 0 0 .687-8.948A4.75 4.75 0 0 0 7.75 1.5" clip-rule="evenodd"></path></svg>
        </x-jds::empty-state.media>
        <x-jds::empty-state.title>Cloud Storage Empty</x-jds::empty-state.title>
        <x-jds::empty-state.description>Add files to cloud storage so you can get to them from any device.</x-jds::empty-state.description>
    </x-jds::empty-state.header>
    <x-jds::empty-state.content>
        <x-jds::button size="sm" variant="outline">Upload Files</x-jds::button>
    </x-jds::empty-state.content>
</x-jds::empty-state>
