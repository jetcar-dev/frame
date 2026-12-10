<div style="display:grid;gap:.5rem;width:min(100%,252px);">
    <x-jds::cell-slider data-spacing-slider label="Spacing" :max-value="1" :step=".01" :value=".5"
        :format-options="['minimumFractionDigits' => 2, 'maximumFractionDigits' => 2]" />
    <p style="margin:0;padding-inline:.25rem;color:var(--jds-muted);font-size:.875rem;line-height:1.25rem;">Value: <span id="spacing-value">0.50</span></p>
    <script>
        {
            const slider = document.querySelector('[data-spacing-slider]');
            const display = document.getElementById('spacing-value');
            slider.addEventListener('jds:slider-change', ({detail: {value}}) => {
                slider.dispatchEvent(new CustomEvent('jds:slider-set-value', {detail: {value}}));
                display.textContent = value.toFixed(2);
            });
        }
    </script>
</div>
