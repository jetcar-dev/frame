<div style="display: grid; gap: 1rem; width: min(100%, 16rem);">
    <x-jds::text-field name="password" type="password">
        <x-jds::label>Password</x-jds::label>
        <x-jds::input placeholder="••••••••" />
    </x-jds::text-field>
    <x-jds::text-field name="age" type="number">
        <x-jds::label>Age</x-jds::label>
        <x-jds::input min="0" max="150" placeholder="21" />
    </x-jds::text-field>
    <x-jds::text-field name="email" type="email">
        <x-jds::label>Email</x-jds::label>
        <x-jds::input placeholder="user@example.com" />
    </x-jds::text-field>
    <x-jds::text-field name="website" type="url">
        <x-jds::label>Website</x-jds::label>
        <x-jds::input placeholder="https://example.com" />
    </x-jds::text-field>
    <x-jds::text-field name="phone" type="tel">
        <x-jds::label>Phone</x-jds::label>
        <x-jds::input placeholder="+1 (555) 000-0000" />
    </x-jds::text-field>
</div>
