<div style="display:grid;justify-items:center;gap:1.5rem;">
    <div style="display:grid;justify-items:center;gap:.5rem;">
        <span style="font-size:.75rem;line-height:1rem;color:var(--jds-muted);">Currency (USD)</span>
        <x-jds::number-stepper aria-label="Currency" locale="en-US" :default-value="10" :format-options="['style' => 'currency', 'currency' => 'USD']" />
    </div>
    <div style="display:grid;justify-items:center;gap:.5rem;">
        <span style="font-size:.75rem;line-height:1rem;color:var(--jds-muted);">Percentage</span>
        <x-jds::number-stepper aria-label="Percentage" locale="en-US" :default-value=".5" :step=".01" :min-value="0" :max-value="1" :format-options="['style' => 'percent']" />
    </div>
</div>
