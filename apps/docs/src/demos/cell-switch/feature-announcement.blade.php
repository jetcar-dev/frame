<div style="width: min(100%, 20rem);">
    <x-jds::cell-switch id="new-sidebar" name="new-sidebar" value="1"
        aria-label="Try the new sidebar" aria-describedby="sidebar-description"
        style="box-sizing: border-box; border: 1px solid var(--jds-border); border-radius: calc(var(--jds-radius) * 1.5);">
        <x-jds::cell-switch.trigger style="--cell-switch-bg: transparent; --cell-switch-shadow: 0 0 0 0 transparent;">
            <span class="jds-cell-switch__text" style="gap: .125rem;">
                <x-jds::cell-switch.label style="display: flex; align-items: center; gap: .25rem; font-weight: 600;">
                    Try the new sidebar
                    <x-jds::chip size="sm" color="accent" variant="soft" style="height: 1rem; padding-inline: .125rem; font-size: .625rem;">New</x-jds::chip>
                </x-jds::cell-switch.label>
                <x-jds::description element-type="span" id="sidebar-description" class="jds-cell-switch__description">
                    Keep your pages, meetings, and AI within reach.
                </x-jds::description>
            </span>
            <x-jds::cell-switch.control />
        </x-jds::cell-switch.trigger>
    </x-jds::cell-switch>
</div>
