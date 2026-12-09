<form id="switch-preferences" style="display: grid; gap: 1rem;">
    <fieldset aria-label="Notification preferences" style="display: grid; gap: 1rem; min-width: 0; border: 0; margin: 0; padding: 0;">
        <x-jds::switch name="notifications" value="on">Enable notifications</x-jds::switch>
        <x-jds::switch name="newsletter" value="on" checked>Subscribe to newsletter</x-jds::switch>
        <x-jds::switch name="marketing" value="on">Receive marketing updates</x-jds::switch>
    </fieldset>
    <x-jds::button size="sm" type="submit" style="margin-top: 1rem;">Submit</x-jds::button>
    <output hidden aria-live="polite" style="color: var(--jds-muted); font-size: .875rem; line-height: 1.25rem;"></output>
</form>

<script>
    const form = document.getElementById('switch-preferences');
    const result = form.querySelector('output');

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        const values = [...new FormData(form)].map(([name, value]) => `${name}: ${value}`);
        result.hidden = false;
        result.textContent = values.join(', ') || 'No preferences selected';
    });
</script>
