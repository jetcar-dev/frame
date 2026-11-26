<x-jds::text-field name="website" style="width: min(100%, 17.5rem);" default-value="jds.example">
    <x-jds::label>Website</x-jds::label>
    <x-jds::input-group>
        <x-jds::input-group.prefix><svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="8" r="6.25"/><ellipse cx="8" cy="8" rx="2.5" ry="6.25"/><path d="M2 8h12"/></svg></x-jds::input-group.prefix>
        <x-jds::input-group.input />
        <x-jds::input-group.suffix style="padding-inline-end: 0;"><x-jds::button size="sm" is-icon-only aria-label="Copy" variant="ghost" data-copy-value><svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="8.75" height="8.75" rx="2"/><path d="M11 10.75V12a2 2 0 0 1-2 2H4.25a2 2 0 0 1-2-2V7.25a2 2 0 0 1 2-2H5"/></svg></x-jds::button></x-jds::input-group.suffix>
    </x-jds::input-group>
</x-jds::text-field>

<script>
    document.querySelector('[data-copy-value]').addEventListener('click', async (event) => {
        const button = event.currentTarget;
        const input = button.closest('[data-slot="input-group"]').querySelector('input');

        let copied = false;
        try {
            await navigator.clipboard.writeText(input.value);
            copied = true;
        } catch {
            input.select();
            copied = document.execCommand('copy');
        }
        button.setAttribute('aria-label', copied ? 'Copied' : 'Copy unavailable');
    });
</script>
