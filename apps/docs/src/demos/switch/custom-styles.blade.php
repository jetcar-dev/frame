<x-jds::switch id="autosave" aria-describedby="autosave-description">
    <x-slot:content>
        <x-jds::switch.control style="--switch-control-bg-checked: var(--jds-success); --switch-control-bg-checked-hover: var(--jds-success);">
            <x-jds::switch.thumb />
        </x-jds::switch.control>
        <span style="display: grid; gap: .125rem;">
            <x-jds::label element-type="span">Auto-save drafts</x-jds::label>
            <x-jds::description id="autosave-description" element-type="span" aria-hidden="true">Changes are saved as you type.</x-jds::description>
        </span>
    </x-slot:content>
</x-jds::switch>
