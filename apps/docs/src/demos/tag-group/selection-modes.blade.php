<div style="display:flex; flex-direction:column; gap:32px">
    <x-jds::tag-group selection-mode="single" :default-selected-keys="['single-news']">
        <x-jds::label>Single Selection</x-jds::label>
        <x-jds::tag-group.list>
            <x-jds::tag id="single-news">News</x-jds::tag>
            <x-jds::tag id="single-travel">Travel</x-jds::tag>
            <x-jds::tag id="single-gaming">Gaming</x-jds::tag>
            <x-jds::tag id="single-shopping">Shopping</x-jds::tag>
        </x-jds::tag-group.list>
        <x-jds::description>Choose one category</x-jds::description>
    </x-jds::tag-group>

    <x-jds::tag-group selection-mode="multiple" :default-selected-keys="['multiple-news', 'multiple-travel']">
        <x-jds::label>Multiple Selection</x-jds::label>
        <x-jds::tag-group.list>
            <x-jds::tag id="multiple-news">News</x-jds::tag>
            <x-jds::tag id="multiple-travel">Travel</x-jds::tag>
            <x-jds::tag id="multiple-gaming">Gaming</x-jds::tag>
            <x-jds::tag id="multiple-shopping">Shopping</x-jds::tag>
        </x-jds::tag-group.list>
        <x-jds::description>Choose multiple categories</x-jds::description>
    </x-jds::tag-group>
</div>
