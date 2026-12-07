<x-jds::tag-group id="required-categories" selection-mode="multiple" is-invalid>
    <x-jds::label>Required Categories</x-jds::label>
    <x-jds::tag-group.list id="required-categories-list">
        <x-jds::tag id="required-categories-news">News</x-jds::tag>
        <x-jds::tag id="required-categories-travel">Travel</x-jds::tag>
        <x-jds::tag id="required-categories-gaming">Gaming</x-jds::tag>
        <x-jds::tag id="required-categories-shopping">Shopping</x-jds::tag>
    </x-jds::tag-group.list>
    <x-jds::description>Select at least one category</x-jds::description>
    <x-jds::error-message id="required-categories-error">Please select at least one category</x-jds::error-message>
</x-jds::tag-group>

<script>
    const group = document.getElementById('required-categories');
    const list = document.getElementById('required-categories-list');
    const error = document.getElementById('required-categories-error');

    group.addEventListener('selectionchange', (event) => {
        const invalid = event.detail.selectedKeys.length === 0;
        error.hidden = !invalid;
        list.setAttribute('aria-invalid', String(invalid));
    });
</script>
