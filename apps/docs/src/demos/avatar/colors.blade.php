<div style="display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 1rem;">
    @foreach (['default' => 'DF', 'accent' => 'AC', 'success' => 'SC', 'warning' => 'WR', 'danger' => 'DG'] as $color => $initials)
        <x-jds::avatar :color="$color">
            <x-jds::avatar.fallback>{{ $initials }}</x-jds::avatar.fallback>
        </x-jds::avatar>
    @endforeach
</div>
