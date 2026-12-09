<div style="padding: 1rem; border-radius: var(--jds-radius); background: var(--jds-surface);">
    <h4 style="margin: 0 0 .5rem; font-size: .875rem; font-weight: 600; line-height: 1.25rem;">Quick Actions</h4>
    <ul style="display: grid; gap: .5rem; padding: 0; margin: 0; list-style: none; font-size: .875rem; line-height: 1.25rem;">
        @foreach (['Search files' => 'K', 'Toggle sidebar' => 'B', 'Create a file' => 'N', 'Save changes' => 'S'] as $action => $key)
            <li><span aria-hidden="true">• </span>{{ $action }}:
                <x-jds::kbd>
                    <x-jds::kbd.abbr key-value="command" />
                    <x-jds::kbd.content>{{ $key }}</x-jds::kbd.content>
                </x-jds::kbd>
            </li>
        @endforeach
    </ul>
</div>
