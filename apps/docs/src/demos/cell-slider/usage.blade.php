<div style="display:grid;gap:1rem;width:min(100%,252px);">
    <div role="group" aria-labelledby="density-heading" style="display:grid;gap:.5rem;">
        <span id="density-heading" style="color:var(--jds-muted);font-size:.875rem;line-height:1.25rem;">Density</span>
        <x-jds::cell-slider label="Spacing" :max-value="1" :step=".01" :default-value=".5"
            :format-options="['minimumFractionDigits' => 2, 'maximumFractionDigits' => 2]" />
        <x-jds::cell-slider label="Font Size" :max-value="1" :step=".01" :default-value=".3"
            :format-options="['minimumFractionDigits' => 2, 'maximumFractionDigits' => 2]" />
    </div>
    <div role="group" aria-labelledby="corners-heading" style="display:grid;gap:.5rem;">
        <span id="corners-heading" style="color:var(--jds-muted);font-size:.875rem;line-height:1.25rem;">Corners</span>
        <x-jds::cell-slider label="General Radius" :max-value="1" :step=".01" :default-value=".5"
            :format-options="['minimumFractionDigits' => 2, 'maximumFractionDigits' => 2]" />
        <x-jds::cell-slider label="Forms Radius" :max-value="1" :step=".01" :default-value=".3"
            :format-options="['minimumFractionDigits' => 2, 'maximumFractionDigits' => 2]" />
    </div>
</div>
