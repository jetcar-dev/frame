<div style="display: grid; gap: .5rem; width: min(100%, 24rem);">
    <x-jds::textarea
        id="announcement"
        aria-label="공지사항"
        aria-describedby="announcement-description"
        placeholder="Compose an announcement..."
    />
    <x-jds::description id="announcement-description">
        글자 수 <span id="announcement-count">0</span> / 280
    </x-jds::description>
</div>

<script>
    const announcement = document.getElementById('announcement');
    const count = document.getElementById('announcement-count');

    announcement.addEventListener('input', () => {
        count.textContent = announcement.value.length;
    });
</script>
