<div style="display: flex; flex-direction: column; gap: 1rem; line-height: 1.75;">
    @foreach (['Copy' => 'C', 'Paste' => 'V', 'Cut' => 'X', 'Undo' => 'Z', 'Redo' => 'Z'] as $label => $key)
        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: .5rem;">
            <span>{{ $label }}:</span>
            @foreach (['default', 'light'] as $variant)
                <x-jds::kbd :variant="$variant">
                    <x-jds::kbd.abbr key-value="command" />
                    @if ($label === 'Redo')
                        <x-jds::kbd.abbr key-value="shift" />
                    @endif
                    <x-jds::kbd.content>{{ $key }}</x-jds::kbd.content>
                </x-jds::kbd>
            @endforeach
        </div>
    @endforeach
</div>
