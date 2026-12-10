@php
    $teams = [
        'northwind' => ['Northwind Labs', '#5c19f5'],
        'acme' => ['Acme Corp', '#2563eb'],
        'maple' => ['Maple Studio', '#d97706'],
    ];
@endphp

<style>
    .team-switcher-example { display: flex; align-items: center; gap: .5rem; }
    .team-switcher-example__mark {
        display: grid; flex: none; place-items: center; inline-size: 1.25rem; block-size: 1.25rem;
        border-radius: .25rem; background: var(--team-color); color: white;
        font-size: .625rem; font-weight: 600; line-height: 1;
    }
</style>

<div class="team-switcher-example">
    <span aria-hidden="true" style="color:var(--jds-muted);">/</span>
    <x-jds::inline-select id="inline-team-switcher" aria-label="Team" default-value="northwind">
        <x-jds::inline-select.trigger>
            <span data-team-icon class="team-switcher-example__mark" aria-hidden="true" style="--team-color:{{ $teams['northwind'][1] }};">N</span>
            <x-jds::inline-select.value style="font-weight:500;" />
            <x-jds::inline-select.indicator />
        </x-jds::inline-select.trigger>
        <x-jds::inline-select.popover style="width:200px;">
            <x-jds::list-box>
                @foreach ($teams as $key => [$team, $color])
                    <x-jds::list-box.item :value="$key" :text-value="$team">
                        <span class="team-switcher-example__mark" data-team-color="{{ $color }}" aria-hidden="true" style="--team-color:{{ $color }};">{{ $team[0] }}</span>
                        <span>{{ $team }}</span>
                        <x-jds::list-box.item-indicator />
                    </x-jds::list-box.item>
                @endforeach
            </x-jds::list-box>
        </x-jds::inline-select.popover>
    </x-jds::inline-select>
</div>

<script>
    const teamPicker = document.getElementById('inline-team-switcher');
    teamPicker.addEventListener('change', () => {
        const option = teamPicker.querySelector('[aria-selected="true"] [data-team-color]');
        if (!option) return;
        const icon = teamPicker.querySelector('[data-team-icon]');
        icon.textContent = option.textContent;
        icon.style.setProperty('--team-color', option.dataset.teamColor);
    });
</script>
