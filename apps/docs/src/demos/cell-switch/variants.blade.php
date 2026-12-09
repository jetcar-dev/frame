<div style="display: grid; gap: .75rem; width: min(100%, 15.75rem);">
    <div style="display: grid; gap: .25rem;">
        <span style="color: var(--jds-muted); font-size: .75rem; line-height: 1rem;">default</span>
        <x-jds::cell-switch id="default-animations" name="default-animations" value="1" label="Animations" checked />
    </div>
    <div style="display: grid; gap: .25rem;">
        <span style="color: var(--jds-muted); font-size: .75rem; line-height: 1rem;">secondary</span>
        <x-jds::cell-switch id="secondary-animations" name="secondary-animations" value="1" label="Animations" variant="secondary" checked />
    </div>
</div>
