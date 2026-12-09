<x-jds::empty-state style="width:min(100%, 420px);background:var(--jds-surface-secondary);border-radius:calc(var(--jds-radius) * 2)">
    <x-jds::empty-state.header>
        <x-jds::empty-state.media variant="icon" style="background:var(--jds-surface-tertiary);border:1px solid var(--jds-border)" aria-hidden="true">
            {{-- bell: Gravity UI Icons 2.23.1 (MIT), see NOTICE. --}}
            <svg width="20" height="20" viewBox="0 0 16 16" fill="none"><path fill="currentColor" fill-rule="evenodd" d="m4.665 7.822.62-3.096a2.77 2.77 0 0 1 5.43 0l.62 3.096a4.8 4.8 0 0 0 1.305 2.44l.194.193a.567.567 0 0 1-.273.953l-.821.19a16.6 16.6 0 0 1-7.48 0l-.82-.19a.567.567 0 0 1-.274-.953l.194-.193a4.77 4.77 0 0 0 1.305-2.44m-1.47-.294.619-3.096a4.27 4.27 0 0 1 8.372 0l.62 3.096c.126.634.438 1.216.895 1.673l.194.194a2.066 2.066 0 0 1-.997 3.475l-.821.19q-1.053.24-2.12.358a2 2 0 0 1-3.913 0 18 18 0 0 1-2.12-.359l-.822-.19a2.067 2.067 0 0 1-.997-3.474L2.3 9.2c.457-.457.769-1.04.895-1.673" clip-rule="evenodd"></path></svg>
        </x-jds::empty-state.media>
        <x-jds::empty-state.title>No Notifications</x-jds::empty-state.title>
        <x-jds::empty-state.description style="max-width:20rem;text-wrap:pretty">There are no updates right now. Check here for new notifications.</x-jds::empty-state.description>
    </x-jds::empty-state.header>
    <x-jds::empty-state.content>
        <x-jds::button variant="outline">Refresh</x-jds::button>
    </x-jds::empty-state.content>
</x-jds::empty-state>
