<div style="display:grid;gap:.5rem;width:min(100%,252px);">
    <x-jds::cell-slider label="Spacing" :max-value="1" :step=".01" :default-value=".5"
        :format-options="['minimumFractionDigits' => 2, 'maximumFractionDigits' => 2]" variant="secondary" />
    <x-jds::cell-slider label="Font Size" :max-value="1" :step=".01" :default-value=".3"
        :format-options="['minimumFractionDigits' => 2, 'maximumFractionDigits' => 2]" variant="secondary" />
</div>
