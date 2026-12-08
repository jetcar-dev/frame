<div style="display: grid; gap: 1rem; width: min(100%, 15.75rem);">
    <span>default</span>
    <x-jds::cell-select id="default-theme" name="default-theme" label="Theme" value="default"
    :options="['default' => 'Default', 'dark' => 'Dark', 'system' => 'System']" />

    <span>secondary</span>
    <x-jds::cell-select id="secondary-theme" name="secondary-theme" label="Theme" value="default"
    :options="['default' => 'Default', 'dark' => 'Dark', 'system' => 'System']" variant="secondary"/>

</div>
