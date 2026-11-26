<div class="jds-textfield" style="width: min(100%, 16rem);">
    <x-jds::label for="details">Details</x-jds::label>
    <x-jds::textarea id="details" rows="3" required minlength="8" full-width />
    <x-jds::field-error id="details-error" />
</div>

<script>
    const details = document.getElementById('details');
    const error = document.getElementById('details-error');

    details.addEventListener('input', () => {
        const message = details.validationMessage;

        error.textContent = message;
        details.setAttribute('aria-invalid', String(Boolean(message)));
        if (message) details.setAttribute('aria-describedby', error.id);
        else details.removeAttribute('aria-describedby');
    });
</script>
