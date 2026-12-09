<div style="display: grid; gap: .75rem; width: min(100%, 15.75rem);">
    <x-jds::cell-switch id="controlled-animations" name="animations" value="1" label="Animations" checked
        onchange="document.getElementById('animation-status').value = 'Animations: ' + (this.checked ? 'On' : 'Off')" />
    <output id="animation-status" style="color: var(--jds-muted); font-size: .875rem;">Animations: On</output>
</div>
