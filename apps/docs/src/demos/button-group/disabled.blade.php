<div class="disabled-group-examples" style="display: flex; flex-direction: column; align-items: flex-start; gap: 1.5rem;">
    <div style="display: grid; justify-items: start; gap: .5rem;">
        <span style="color: var(--jds-muted); font-size: .875rem; line-height: 1.25rem;">All buttons disabled</span>
        <x-jds::button-group is-disabled aria-label="All buttons disabled">
            <x-jds::button>First</x-jds::button>
            <x-jds::button><x-jds::button-group.separator />Second</x-jds::button>
            <x-jds::button><x-jds::button-group.separator />Third</x-jds::button>
        </x-jds::button-group>
    </div>

    <div style="display: grid; justify-items: start; gap: .5rem;">
        <span style="color: var(--jds-muted); font-size: .875rem; line-height: 1.25rem;">Group disabled, one button enabled</span>
        <x-jds::button-group is-disabled aria-label="One button enabled">
            <x-jds::button>First</x-jds::button>
            <x-jds::button><x-jds::button-group.separator />Second</x-jds::button>
            <x-jds::button :is-disabled="false"><x-jds::button-group.separator />Third (enabled)</x-jds::button>
        </x-jds::button-group>
    </div>
</div>

<style>
    @media (width < 21rem) {
        .disabled-group-examples .jds-button { padding-inline: .5rem; }
    }
</style>
