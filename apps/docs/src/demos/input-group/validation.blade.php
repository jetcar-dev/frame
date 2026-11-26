<div style="display: grid; grid-template-columns: minmax(0, 1fr); gap: 1rem; width: min(100%, 17.5rem);">
    <x-jds::text-field name="email" is-required is-invalid>
        <x-jds::label>Email address</x-jds::label>
        <x-jds::input-group>
            <x-jds::input-group.prefix><svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="1.75" y="3.25" width="12.5" height="9.5" rx="1.5"/><path d="m2 4.5 5 4a1.6 1.6 0 0 0 2 0l5-4"/></svg></x-jds::input-group.prefix>
            <x-jds::input-group.input placeholder="name@email.com" />
        </x-jds::input-group>
        <x-jds::field-error>Please enter a valid email address</x-jds::field-error>
    </x-jds::text-field>

    <x-jds::text-field name="price" is-required is-invalid>
        <x-jds::label>Set a price</x-jds::label>
        <x-jds::input-group>
            <x-jds::input-group.prefix>$</x-jds::input-group.prefix>
            <x-jds::input-group.input type="number" placeholder="0" />
            <x-jds::input-group.suffix>USD</x-jds::input-group.suffix>
        </x-jds::input-group>
        <x-jds::field-error>Price must be greater than 0</x-jds::field-error>
    </x-jds::text-field>
</div>
