<div style="display: flex; flex-direction: column; gap: 1rem;">
    @foreach (['Arrow Keys' => ['up', 'down', 'left', 'right'], 'Page Navigation' => ['pageup', 'pagedown', 'home', 'end']] as $label => $keys)
        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: .5rem;">
            <span style="color: var(--jds-muted); font-size: .875rem; line-height: 1.25rem;">{{ $label }}:</span>
            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: .5rem;">
                @foreach ($keys as $key)
                    <x-jds::kbd>
                        <x-jds::kbd.abbr :key-value="$key" />
                    </x-jds::kbd>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
