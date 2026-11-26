<x-jds::surface style="display: grid; gap: 1rem; width: min(100%, 21.25rem); padding: 1.5rem; border-radius: 1.5rem;">
    <x-jds::text-field name="name" variant="secondary">
        <x-jds::label>Your name</x-jds::label>
        <x-jds::input placeholder="John" />
        <x-jds::description>We'll never share this with anyone else</x-jds::description>
    </x-jds::text-field>

    <x-jds::text-field name="email" type="email" variant="secondary">
        <x-jds::label>Email</x-jds::label>
        <x-jds::input placeholder="john@example.com" />
    </x-jds::text-field>

    <x-jds::text-field name="bio" variant="secondary">
        <x-jds::label>Bio</x-jds::label>
        <x-jds::textarea rows="4" placeholder="Tell us about yourself..." />
        <x-jds::description>Minimum 4 rows</x-jds::description>
    </x-jds::text-field>
</x-jds::surface>
