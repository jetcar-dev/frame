<div style="display: grid; gap: 1rem; width: min(100%, 25rem);">
    <x-jds::text-field name="name" full-width>
        <x-jds::label>Your name</x-jds::label>
        <x-jds::input placeholder="John" />
    </x-jds::text-field>

    <x-jds::text-field name="password" type="password" full-width is-invalid is-required>
        <x-jds::label>Password</x-jds::label>
        <x-jds::input />
        <x-jds::field-error>Password must be longer than 8 characters</x-jds::field-error>
    </x-jds::text-field>
</div>
