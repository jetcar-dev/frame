<div style="display: grid; gap: .5rem; width: min(100%, 15.75rem);">
    <x-jds::cell-select id="settings-theme" name="settings-theme" label="Theme" value="default"
    :options="['default' => 'Default', 'dark' => 'Dark', 'system' => 'System']" />

    <x-jds::cell-select id="settings-language" name="settings-language" label="Language" value="english"
    :options="['english' => 'English', 'spanish' => 'Spanish', 'french' => 'French']" />

    <x-jds::cell-select id="settings-font-size" name="settings-font-size" label="Font size" value="medium"
    :options="['small' => 'Small', 'medium' => 'Medium', 'large' => 'Large']" />

</div>
