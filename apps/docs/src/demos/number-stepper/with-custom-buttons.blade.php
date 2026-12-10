<style>
    .stepper-custom .stepper-primary { background: var(--jds-accent); color: var(--jds-accent-foreground); }
    .stepper-custom .stepper-secondary { background: var(--jds-accent-soft); color: var(--jds-accent-soft-foreground); }
    .stepper-custom .stepper-tertiary { background: var(--jds-default-hover); color: var(--jds-default-foreground); }
    .stepper-custom .stepper-outline { background: transparent; border: 1px solid var(--jds-border); }
    .stepper-custom .stepper-bare { background: transparent; }
    .stepper-custom .jds-number-stepper__group { gap: .75rem; }
    .stepper-custom .stepper-column { display: grid; justify-items: center; gap: 1.25rem; }
    .stepper-custom .stepper-custom-button {
        --jds-number-stepper-icon-color: currentColor;
        --jds-number-stepper-icon-hover-color: currentColor;
    }
    .stepper-custom-button:not(:disabled):hover { filter: brightness(.9); }
</style>
<div class="stepper-custom" style="display:flex;justify-content:center;flex-wrap:wrap;gap:2.5rem;">
    @foreach ([false, true] as $bare)
        <div class="stepper-column">
            @foreach (['primary', 'secondary', 'tertiary', 'outline'] as $variant)
                <div style="display:grid;justify-items:center;gap:.5rem;">
                    <span style="font-size:.75rem;line-height:1rem;color:var(--jds-muted);">{{ $variant }}</span>
                    <x-jds::number-stepper aria-label="Quantity ({{ $variant }})" :default-value="1">
                        <x-jds::number-stepper.group :class="$bare ? 'stepper-bare' : ''">
                            <x-jds::number-stepper.decrement-button class="stepper-custom-button stepper-{{ $variant }}" />
                            <x-jds::number-stepper.value />
                            <x-jds::number-stepper.increment-button class="stepper-custom-button stepper-{{ $variant }}" />
                        </x-jds::number-stepper.group>
                    </x-jds::number-stepper>
                </div>
            @endforeach
        </div>
    @endforeach
</div>
