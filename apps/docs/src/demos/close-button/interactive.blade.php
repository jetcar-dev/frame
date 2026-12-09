<div style="display: grid; justify-items: center; gap: 1rem;">
    <x-jds::close-button id="close-counter" aria-label="Close (clicked 0 times)" />
    <output id="close-count" style="font-size: .875rem; color: var(--jds-muted);">Clicked: 0 times</output>
</div>

<script>
    const closeButton = document.getElementById('close-counter');
    const closeCount = document.getElementById('close-count');
    let clicks = 0;

    closeButton.addEventListener('click', () => {
        clicks += 1;
        closeCount.textContent = `Clicked: ${clicks} times`;
        closeButton.setAttribute('aria-label', `Close (clicked ${clicks} times)`);
    });
</script>
