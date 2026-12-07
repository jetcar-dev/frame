<x-jds::tag-group id="topics" selection-mode="multiple" is-invalid class="topics">
    <x-jds::label>Topics</x-jds::label>
    <x-jds::tag-group.list id="topics-list">
        <x-jds::tag id="topics-api">API</x-jds::tag>
        <x-jds::tag id="topics-design">Design</x-jds::tag>
        <x-jds::tag id="topics-docs">Docs</x-jds::tag>
    </x-jds::tag-group.list>
    <x-jds::description>Pick at least one topic</x-jds::description>
    <x-jds::error-message id="topics-error" class="topics-error">Choose at least one topic</x-jds::error-message>
</x-jds::tag-group>

<script>
    const group = document.getElementById('topics');
    const list = document.getElementById('topics-list');
    const error = document.getElementById('topics-error');

    group.addEventListener('selectionchange', (event) => {
        const invalid = event.detail.selectedKeys.length === 0;
        error.hidden = !invalid;
        list.setAttribute('aria-invalid', String(invalid));
    });
</script>

<style>
    .topics { width: 100%; max-width: 20rem; gap: 0.375rem; }
    .topics-error { font-weight: 500; }
</style>
