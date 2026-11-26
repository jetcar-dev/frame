<div style="display: grid; gap: 1rem; width: min(100%, 16rem);">
    <x-jds::text-field name="name">
        <x-jds::label>Display name</x-jds::label>
        <x-jds::input placeholder="Jane" oninput="document.getElementById('name-count').textContent = this.value.length" />
        <x-jds::description>Characters: <span id="name-count">0</span></x-jds::description>
    </x-jds::text-field>

    <x-jds::text-field name="bio">
        <x-jds::label>Bio</x-jds::label>
        <x-jds::textarea placeholder="Tell us about yourself..." oninput="document.getElementById('bio-count').textContent = this.value.length" />
        <x-jds::description>Characters: <span id="bio-count">0</span> / 200</x-jds::description>
    </x-jds::text-field>
</div>
