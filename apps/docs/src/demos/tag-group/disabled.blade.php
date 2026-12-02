<div style="display:flex; flex-direction:column; gap:16px">
    <x-jds::tag-group selection-mode="single">
        <x-jds::label>Disabled Tags</x-jds::label>
        <x-jds::tag-group.list>
            <x-jds::tag id="disabled-news" is-disabled>News</x-jds::tag>
            <x-jds::tag id="disabled-travel">Travel</x-jds::tag>
            <x-jds::tag id="disabled-gaming" is-disabled>Gaming</x-jds::tag>
        </x-jds::tag-group.list>
        <x-jds::description>Some tags are disabled</x-jds::description>
    </x-jds::tag-group>

    <x-jds::tag-group selection-mode="single" :disabled-keys="['mixed-travel']">
        <x-jds::label>Disabled Keys</x-jds::label>
        <x-jds::tag-group.list>
            <x-jds::tag id="mixed-news">News</x-jds::tag>
            <x-jds::tag id="mixed-travel">Travel</x-jds::tag>
            <x-jds::tag id="mixed-gaming">Gaming</x-jds::tag>
        </x-jds::tag-group.list>
        <x-jds::description>Tags disabled via disabledKeys prop</x-jds::description>
    </x-jds::tag-group>
</div>
