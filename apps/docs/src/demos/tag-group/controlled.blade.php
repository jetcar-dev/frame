<x-jds::tag-group id="controlled-tags" selection-mode="multiple" :selected-keys="['news', 'travel']">
    <x-jds::label>Categories (controlled)</x-jds::label>
    <x-jds::tag-group.list>
        <x-jds::tag id="news">News</x-jds::tag>
        <x-jds::tag id="travel">Travel</x-jds::tag>
        <x-jds::tag id="gaming">Gaming</x-jds::tag>
        <x-jds::tag id="shopping">Shopping</x-jds::tag>
    </x-jds::tag-group.list>
    <x-jds::description id="selected-categories">Selected: news, travel</x-jds::description>
</x-jds::tag-group>

<script>
    const group = document.getElementById('controlled-tags');
    const summary = document.getElementById('selected-categories');

    group.addEventListener('selectionchange', (event) => {
        group.selectedKeys = event.detail.selectedKeys;
        summary.textContent = 'Selected: ' + (group.selectedKeys.join(', ') || 'None');
    });
</script>
