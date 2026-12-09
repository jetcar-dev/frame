<div style="display: grid; gap: .75rem; width: min(100%, 15.75rem);">
    <x-jds::cell-select id="controlled-theme" name="theme" label="Theme" value="default"
        :options="['default' => 'Default', 'dark' => 'Dark', 'system' => 'System']"
        onchange="document.getElementById('selected-theme').value = 'Selected: ' + (this.selectedOptions[0]?.text || 'None')" />
    <output id="selected-theme" style="color: var(--jds-muted); font-size: .875rem;">Selected: Default</output>
</div>
