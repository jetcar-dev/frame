<div style="display: grid; gap: 1rem; width: min(100%, 256px);">
    <x-jds::surface style="width: min(100%, 256px); border-radius: calc(var(--jds-radius) * 3); box-shadow: var(--jds-surface-shadow);">
        <x-jds::list-box aria-label="Users" id="assigned-users" selection-mode="multiple" :default-selected-keys="['1']">
            @foreach ([['1', 'Bob', 'bob@example.com', 'portrait-1.webp'], ['2', 'Fred', 'fred@example.com', 'portrait-2.webp'], ['3', 'Martha', 'martha@example.com', 'portrait-3.webp']] as [$key, $name, $email, $image])
                <x-jds::list-box.item :value="$key" :text-value="$name">
                    <x-jds::avatar size="sm">
                        <x-jds::avatar.image :src="'/images/avatar/'.$image" :alt="$name" />
                        <x-jds::avatar.fallback>{{ $name[0] }}</x-jds::avatar.fallback>
                    </x-jds::avatar>
                    <div style="display: flex; flex-direction: column;">
                        <x-jds::label>{{ $name }}</x-jds::label>
                        <x-jds::description>{{ $email }}</x-jds::description>
                    </div>
                    <x-jds::list-box.item-indicator>
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true" style="color: var(--jds-accent-soft-foreground);">
                            <path d="m3.5 8.2 2.7 2.7 6.3-6.3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </x-jds::list-box.item-indicator>
                </x-jds::list-box.item>
            @endforeach
        </x-jds::list-box>
    </x-jds::surface>
    <output id="assigned-users-result" style="font-size:14px; line-height:20px; color:var(--jds-muted)">Selected: 1</output>
</div>

<script>
    const list = document.getElementById('assigned-users');
    const result = document.getElementById('assigned-users-result');

    list.onchange = () => { result.textContent = 'Selected: ' + (list.value.join(', ') || 'None'); };
</script>
