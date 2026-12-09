<div style="display: grid; gap: 1rem;">
    <x-jds::switch id="notifications">Enable notifications</x-jds::switch>
    <output for="notifications" id="notification-status" style="color: var(--jds-muted); font-size: .875rem; line-height: 1.25rem;">Switch is off</output>
</div>

<script>
    const notifications = document.getElementById('notifications');
    const status = document.getElementById('notification-status');

    notifications.addEventListener('change', () => {
        status.textContent = notifications.checked ? 'Switch is on' : 'Switch is off';
    });
</script>
