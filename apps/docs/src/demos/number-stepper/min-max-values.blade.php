<div style="display:grid;justify-items:center;gap:1rem;">
    <div style="display:grid;justify-items:center;gap:.5rem;">
        <span style="font-size:.75rem;line-height:1rem;color:var(--jds-muted);">Min: 0, Max: 5</span>
        <x-jds::number-stepper aria-label="Range 0 to 5" :min-value="0" :max-value="5" :default-value="3" />
    </div>
    <div style="display:grid;justify-items:center;gap:.5rem;">
        <span style="font-size:.75rem;line-height:1rem;color:var(--jds-muted);">Min: -10, Max: 10</span>
        <x-jds::number-stepper aria-label="Range -10 to 10" :min-value="-10" :max-value="10" :default-value="0" />
    </div>
</div>
