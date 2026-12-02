@php
    $members = [
        'fred' => ['Fred', 'blue'],
        'michael' => ['Michael', 'green'],
        'jane' => ['Jane', 'purple'],
        'alice' => ['Alice', 'red'],
        'bob' => ['Bob', 'orange'],
        'charlie' => ['Charlie', 'black'],
    ];
    $selected = ['fred', 'michael'];
@endphp

<style>
    .team-tags { width: min(24rem, 100%); }
    .team-tags .jds-tag-group__list:has(> [data-slot="tag"]) > .team-tags-empty { display: none; }
    .team-tags-empty { padding: 4px; }
    .team-tags-summary { margin-top: 16px; font-size: 14px; line-height: 20px; }
    .team-tags-summary > p { margin: 0 0 8px; color: var(--muted); font-weight: 500; }
    .team-tags-summary-list { display: flex; flex-wrap: wrap; gap: 8px; }
    .team-tags-member {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 4px 8px;
        border-radius: 8px;
        background: var(--surface-tertiary);
    }
    .team-tags .jds-avatar { width: 16px; height: 16px; }
    .team-tags-member[hidden] { display: none; }
</style>

<div class="team-tags">
    <x-jds::tag-group id="team-member-tags" selection-mode="multiple" allows-removing :default-selected-keys="$selected">
        <x-jds::label>Team Members</x-jds::label>
        <x-jds::tag-group.list>
            @foreach ($members as $key => [$name, $color])
                <x-jds::tag id="{{ $key }}" text-value="{{ $name }}">
                    <x-jds::avatar size="sm" aria-hidden="true">
                        <x-jds::avatar.image src="https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/avatars/{{ $color }}.jpg" alt="" />
                        <x-jds::avatar.fallback>{{ $name[0] }}</x-jds::avatar.fallback>
                    </x-jds::avatar>
                    {{ $name }}
                </x-jds::tag>
            @endforeach
            <span class="team-tags-empty" role="status">No team members</span>
        </x-jds::tag-group.list>
        <x-jds::description>Select team members for your project</x-jds::description>
    </x-jds::tag-group>

    <div class="team-tags-summary" id="team-tags-summary">
        <p>Selected:</p>
        <div class="team-tags-summary-list" id="selected-team-members">
            @foreach ($members as $key => [$name, $color])
                <span class="team-tags-member" data-member="{{ $key }}" @if (! in_array($key, $selected, true)) hidden @endif>
                    <x-jds::avatar size="sm" aria-hidden="true">
                        <x-jds::avatar.image src="https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/avatars/{{ $color }}.jpg" alt="" />
                        <x-jds::avatar.fallback>{{ $name[0] }}</x-jds::avatar.fallback>
                    </x-jds::avatar>
                    {{ $name }}
                </span>
            @endforeach
        </div>
    </div>
</div>


<script>
    const group = document.getElementById('team-member-tags');
    const summary = document.getElementById('team-tags-summary');
    const list = document.getElementById('selected-team-members');
    const members = new Map([...list.children].map(member => [member.dataset.member, member]));

    group.addEventListener('selectionchange', (event) => {
        const {selectedKeys} = event.detail;
        summary.hidden = selectedKeys.length === 0;
        for (const member of members.values()) member.hidden = true;
        for (const key of selectedKeys) {
            const member = members.get(key);
            member.hidden = false;
            list.append(member);
        }
    });
</script>
