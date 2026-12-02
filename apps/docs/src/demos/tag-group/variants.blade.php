<div style="display:flex; flex-direction:column; gap:32px">
    <x-jds::tag-group selection-mode="single" variant="default">
        <x-jds::label>Default</x-jds::label>
        <x-jds::tag-group.list>
            <x-jds::tag id="default-news">News</x-jds::tag>
            <x-jds::tag id="default-travel">Travel</x-jds::tag>
            <x-jds::tag id="default-gaming">Gaming</x-jds::tag>
        </x-jds::tag-group.list>
    </x-jds::tag-group>

    <x-jds::tag-group selection-mode="single" variant="surface">
        <x-jds::label>Surface</x-jds::label>
        <x-jds::tag-group.list>
            <x-jds::tag id="surface-news">News</x-jds::tag>
            <x-jds::tag id="surface-travel">Travel</x-jds::tag>
            <x-jds::tag id="surface-gaming">Gaming</x-jds::tag>
        </x-jds::tag-group.list>
    </x-jds::tag-group>
</div>
