<x-jds::text-field name="email" style="width: min(100%, 17.5rem);" type="email">
    <x-jds::label>Email</x-jds::label>
    <x-jds::input-group>
        <x-jds::input-group.prefix><svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="1.75" y="3.25" width="12.5" height="9.5" rx="1.5"/><path d="m2 4.5 5 4a1.6 1.6 0 0 0 2 0l5-4"/></svg></x-jds::input-group.prefix>
        <x-jds::input-group.input placeholder="name@email.com" />
        <x-jds::input-group.suffix style="padding-inline-end: 0;"><x-jds::button size="sm" is-icon-only aria-label="Confirm" variant="ghost"><svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m3.25 8.25 3.25 3.25 6.25-6.25"/></svg></x-jds::button></x-jds::input-group.suffix>
    </x-jds::input-group>
</x-jds::text-field>
