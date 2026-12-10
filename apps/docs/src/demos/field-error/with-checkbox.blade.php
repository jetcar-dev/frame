<x-jds::checkbox id="field-error-agreement" name="agreement" required is-invalid>
    I agree to the terms
    <x-slot:error>You must accept the terms to continue</x-slot:error>
</x-jds::checkbox>

<script>
    const agreement = document.getElementById('field-error-agreement');

    agreement.addEventListener('change', () => {
        agreement.setAttribute('aria-invalid', String(!agreement.checked));
    });
</script>
