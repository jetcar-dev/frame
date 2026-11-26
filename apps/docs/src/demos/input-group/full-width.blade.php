<div style="display: grid; grid-template-columns: minmax(0, 1fr); gap: 1rem; width: min(100%, 25rem);">
    <x-jds::text-field name="email" full-width>
        <x-jds::label>Email address</x-jds::label>
        <x-jds::input-group full-width>
            <x-jds::input-group.prefix><svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="1.75" y="3.25" width="12.5" height="9.5" rx="1.5"/><path d="m2 4.5 5 4a1.6 1.6 0 0 0 2 0l5-4"/></svg></x-jds::input-group.prefix>
            <x-jds::input-group.input placeholder="name@email.com" />
        </x-jds::input-group>
    </x-jds::text-field>

    <x-jds::text-field name="password" full-width>
        <x-jds::label>Password</x-jds::label>
        <x-jds::input-group full-width>
            <x-jds::input-group.input type="password" placeholder="Enter password" />
            <x-jds::input-group.suffix><svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M1.4 8S4 3.75 8 3.75 14.6 8 14.6 8 12 12.25 8 12.25 1.4 8 1.4 8Z"/><circle cx="8" cy="8" r="1.75"/></svg></x-jds::input-group.suffix>
        </x-jds::input-group>
    </x-jds::text-field>
</div>
