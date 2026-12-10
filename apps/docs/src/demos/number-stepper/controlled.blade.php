<div style="display:grid;justify-items:center;gap:1rem;">
    <x-jds::number-stepper data-quantity-stepper aria-label="Quantity" :value="5" />
    <span style="font-size:.875rem;line-height:1.25rem;color:var(--jds-muted);">Value: <span id="stepper-controlled-value">5</span></span>
    <script>
        {
            const stepper = document.querySelector('[data-quantity-stepper]');
            const output = document.getElementById('stepper-controlled-value');
            stepper.addEventListener('jds:number-stepper-change', ({detail: {value}}) => {
                stepper.dispatchEvent(new CustomEvent('jds:number-stepper-set-value', {detail: {value}}));
                output.textContent = value;
            });
        }
    </script>
</div>
