<x-jds::switch id="status-switch" aria-label="Enable notifications">
    <span id="switch-state-label" aria-hidden="true">Disabled</span>
</x-jds::switch>

<script>
    const toggle = document.getElementById('status-switch');
    const label = document.getElementById('switch-state-label');

    toggle.addEventListener('change', () => {
        label.textContent = toggle.checked ? 'Enabled' : 'Disabled';
    });
</script>
