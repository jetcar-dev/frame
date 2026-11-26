<div style="display: grid; grid-template-columns: minmax(0, 1fr); gap: 1rem; width: min(100%, 17.5rem);">
    <x-jds::text-field name="primary">
        <x-jds::label>Primary variant</x-jds::label>
        <x-jds::input-group variant="primary">
            <x-jds::input-group.prefix><svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="1.75" y="3.25" width="12.5" height="9.5" rx="1.5"/><path d="m2 4.5 5 4a1.6 1.6 0 0 0 2 0l5-4"/></svg></x-jds::input-group.prefix>
            <x-jds::input-group.input placeholder="name@email.com" />
        </x-jds::input-group>
    </x-jds::text-field>

    <x-jds::text-field name="secondary">
        <x-jds::label>Secondary variant</x-jds::label>
        <x-jds::input-group variant="secondary">
            <x-jds::input-group.prefix><svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="1.75" y="3.25" width="12.5" height="9.5" rx="1.5"/><path d="m2 4.5 5 4a1.6 1.6 0 0 0 2 0l5-4"/></svg></x-jds::input-group.prefix>
            <x-jds::input-group.input placeholder="name@email.com" />
        </x-jds::input-group>
    </x-jds::text-field>
</div>
