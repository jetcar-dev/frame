{{-- Demo images: HeroUI Assets CDN. Icons: Gravity UI Icons (MIT), https://github.com/gravity-ui/icons. See ../button-group/LICENSE. --}}
@php
    $avatarColors = ['Diego' => 'black', 'Maria' => 'red', 'Sam' => 'purple', 'Jake' => 'green', 'Emily' => 'white', 'Alex' => 'orange'];
    $columns = [
        ['todo', 'Todo', 'accent', [
            ['Calendar Blocks','High','M',['Diego'],null,'Mobile','Block'],
            ['Pro badge on the Expo Go app','High','M',['Diego'],'Mar 5, 2026','Launch','New Component'],
            ['FeedCarousel','Medium','M',['Diego'],null,'Mobile','New Component'],
            ['FlipCard','Medium','M',['Diego'],null,'Mobile','New Component'],
            ['NumberPad','Medium','M',['Diego'],null,'Mobile','New Component'],
            ['Phone Number Input','Medium','M',['Diego'],null,'Mobile','New Component'],
            ['Bottom Sheet Blocks','Medium','M',['Maria'],null,'Mobile','Block'],
        ]],
        ['doing', 'In Progress', 'warning', [
            ['MorphButton','High','L',['Diego'],'Mar 29, 2026','Mobile','New Component'],
            ['Create Password','Low','S',['Sam'],null,'Mobile','Block'],
            ['OTP Verification','Low','S',['Sam', 'Jake'],null,'Mobile','Block'],
            ['Login / Sign up','Low','S',['Sam'],null,'Mobile','Block'],
        ]],
        ['document', 'To Document', 'danger', [
            ['ProgressButton','High','L',['Diego'],'Apr 5, 2026','Mobile','New Component'],
            ['SlideButton','High','L',['Diego'],'Apr 5, 2026','Mobile','New Component'],
            ['NumberField','High','M',['Diego'],'Apr 5, 2026','Mobile','New Component'],
            ['RadioButtonGroup','High','L',['Diego'],'Apr 10, 2026','Mobile','New Component'],
            ['Calendar','High','XL',['Diego'],'Apr 9, 2026','Launch','New Component'],
            ['Multi Step Bottom Sheet','Medium','L',['Diego'],'Mar 29, 2026','Mobile','Block'],
            ['Stepper','Medium','M',['Diego'],null,'Mobile','New Component'],
        ]],
        ['done', 'Done', 'success', [
            ['Pre-release in-app message','High','S',['Emily', 'Alex'],'Mar 10, 2026','Mobile','Block'],
            ['OSS ↔ PRO Sync','Medium','S',['Sam', 'Diego'],null,'Mobile','Improvement'],
        ]],
    ];
    $priorityColors = ['High' => 'danger', 'Medium' => 'warning', 'Low' => 'success'];
@endphp

<style>
    .demo-notion { max-width:64rem; }
    .demo-notion .jds-kanban__board { align-items:start; }
    .demo-notion .jds-kanban__column { gap:0; }
    .demo-notion .demo-notion-heading { position:sticky; top:0; z-index:1; padding-block-start:.5rem; background:var(--jds-background); }
    .demo-notion .jds-kanban__column-header,.demo-notion .jds-kanban__column-body { background:color-mix(in oklab, var(--demo-status) 8%, transparent); }
    .demo-notion .jds-kanban__column-header { min-height:3.25rem; padding:.625rem .75rem; border-radius:1.25rem 1.25rem 0 0; }
    .demo-notion .jds-kanban__column-body { border-radius:0 0 1.25rem 1.25rem; }
    .demo-notion .jds-kanban__card-list { padding-block:0 .5rem; }
    .demo-notion .jds-kanban__column-count { color:var(--demo-status); }
    .demo-notion-title,.demo-notion-status,.demo-notion-properties,.demo-notion-project,.demo-notion-labels { display:flex; align-items:center; }
    .demo-notion-title { align-items:flex-start; gap:.5rem; font-weight:600; line-height:1.375; }
    .demo-notion-title i { flex:none; width:.625rem; height:.625rem; margin-block-start:.25rem; border-radius:.125rem; background:var(--demo-priority); }
    .demo-notion-status { gap:.5rem; padding:.25rem .75rem; border-radius:999px; background:color-mix(in oklab, var(--demo-status) 15%, transparent); }
    .demo-notion-properties { gap:.375rem; }
    .demo-notion-properties [data-slot="avatar"] { --avatar-size:1.25rem; }
    .demo-notion-project { justify-content:space-between; min-height:1rem; gap:.5rem; color:var(--jds-muted); font-size:.75rem; line-height:1rem; }
    .demo-notion-project > :is(span, time) { display:inline-flex; align-items:center; gap:.25rem; }
    .demo-notion-project > span > svg { color:var(--jds-warning); }
    .demo-notion-labels { flex-wrap:wrap; gap:.25rem; }
    .demo-notion-footer { padding:0 .5rem .5rem; }
    .demo-notion-add { color:var(--demo-status); border-color:color-mix(in oklab, var(--demo-status) 30%, transparent); }
    .demo-notion-add:hover { background:color-mix(in oklab, var(--demo-status) 10%, transparent); }
</style>

<x-jds::kanban class="demo-notion" hide-scroll-bar :is-scroll-shadow-enabled="false" aria-label="제품 개발 워크스페이스">
    @foreach ($columns as [$key, $title, $color, $cards])
        <x-jds::kanban.column :column-key="$key" :aria-label="$title" :style="'--demo-status:var(--jds-'.$color.')'">
            <div class="demo-notion-heading">
                <x-jds::kanban.column-header>
                    <span class="demo-notion-status">
                        <x-jds::kanban.column-indicator style="--jds-kanban-indicator:var(--demo-status)" />
                        <x-jds::kanban.column-title>{{ $title }}</x-jds::kanban.column-title>
                    </span>
                    <x-jds::kanban.column-count>{{ count($cards) }}</x-jds::kanban.column-count>
                    <x-jds::kanban.column-actions style="color:var(--demo-status)">
                        <x-jds::button variant="ghost" size="sm" is-icon-only :aria-label="$title.' 열에 작업 추가'" data-demo-add-task>
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" d="M8 1.75a.75.75 0 0 1 .75.75v4.75h4.75a.75.75 0 0 1 0 1.5H8.75v4.75a.75.75 0 0 1-1.5 0V8.75H2.5a.75.75 0 0 1 0-1.5h4.75V2.5A.75.75 0 0 1 8 1.75" clip-rule="evenodd" /></svg>
                        </x-jds::button>
                        <x-jds::dropdown>
                            <x-jds::button variant="ghost" size="sm" is-icon-only :aria-label="$title.' 열 메뉴'">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" d="M3 9.5a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3M9.5 8a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0m5 0a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0" clip-rule="evenodd" /></svg>
                            </x-jds::button>
                            <x-jds::dropdown.popover>
                                <x-jds::dropdown.menu aria-label="열 작업"><x-jds::dropdown.item :id="$key.'-add'">Add task</x-jds::dropdown.item></x-jds::dropdown.menu>
                            </x-jds::dropdown.popover>
                        </x-jds::dropdown>
                    </x-jds::kanban.column-actions>
                </x-jds::kanban.column-header>
            </div>
            <x-jds::kanban.column-body>
                <x-jds::kanban.card-list :aria-label="$title.' 작업'">
                    @foreach ($cards as [$name, $priority, $size, $assignees, $date, $platform, $type])
                        <x-jds::kanban.card :card-key="$key.'-'.$loop->index">
                            <strong class="demo-notion-title" style="--demo-priority:var(--jds-{{ $priorityColors[$priority] }})"><i aria-hidden="true"></i>{{ $name }}</strong>
                            <div class="demo-notion-properties">
                                <x-jds::chip :color="$priorityColors[$priority]" variant="soft" size="sm">{{ $priority }}</x-jds::chip>
                                <x-jds::chip variant="secondary" size="sm">{{ $size }}</x-jds::chip>
                                <x-jds::avatar-group size="sm" overlap="ring" role="group" aria-label="담당자">
                                    @foreach ($assignees as $assignee)
                                        <x-jds::avatar>
                                            <x-jds::avatar.image :src="'https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/avatars/'.$avatarColors[$assignee].'.jpg'" :alt="$assignee" />
                                            <x-jds::avatar.fallback>{{ substr($assignee, 0, 1) }}</x-jds::avatar.fallback>
                                        </x-jds::avatar>
                                    @endforeach
                                </x-jds::avatar-group>
                            </div>
                            <div class="demo-notion-project">
                                <span>
                                    <svg width="12" height="12" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" d="m14.61 6.914-7.632 8.08a1.614 1.614 0 0 1-2.69-1.66L5.5 10H2.677A1.677 1.677 0 0 1 1.12 7.7l2.323-5.807A2.22 2.22 0 0 1 5.5.5h4c.968 0 1.637.967 1.298 1.873L10 4.5h3.569a1.431 1.431 0 0 1 1.04 2.414" /></svg>
                                    Pro Native (Alpha)
                                </span>
                                @if ($date)<time><svg width="12" height="12" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" d="M5.25 5.497a.75.75 0 0 1-.75-.75V4A1.5 1.5 0 0 0 3 5.5v1h10v-1A1.5 1.5 0 0 0 11.5 4v.75a.75.75 0 0 1-1.5 0V4H6v.747a.75.75 0 0 1-.75.75M10 2.5H6v-.752a.75.75 0 1 0-1.5 0V2.5a3 3 0 0 0-3 3v6a3 3 0 0 0 3 3h7a3 3 0 0 0 3-3v-6a3 3 0 0 0-3-3v-.75a.75.75 0 0 0-1.5 0zM3 8v3.5A1.5 1.5 0 0 0 4.5 13h7a1.5 1.5 0 0 0 1.5-1.5V8z" clip-rule="evenodd" /></svg>{{ $date }}</time>@endif
                            </div>
                            <div class="demo-notion-labels">
                                <x-jds::chip variant="secondary" size="sm">{{ $platform }}</x-jds::chip>
                                <x-jds::chip variant="secondary" size="sm">{{ $type }}</x-jds::chip>
                            </div>
                            <x-jds::kanban.drag-handle :aria-label="$name.' 이동'" />
                        </x-jds::kanban.card>
                    @endforeach
                </x-jds::kanban.card-list>
                <div class="demo-notion-footer">
                    <x-jds::button variant="outline" full-width class="demo-notion-add" data-demo-add-task>
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" d="M8 1.75a.75.75 0 0 1 .75.75v4.75h4.75a.75.75 0 0 1 0 1.5H8.75v4.75a.75.75 0 0 1-1.5 0V8.75H2.5a.75.75 0 0 1 0-1.5h4.75V2.5A.75.75 0 0 1 8 1.75" clip-rule="evenodd" /></svg>
                        New task
                    </x-jds::button>
                </div>
            </x-jds::kanban.column-body>
        </x-jds::kanban.column>
    @endforeach
    <template data-demo-card>
        <x-jds::kanban.card card-key="new"><strong class="demo-notion-title">New task</strong><x-jds::kanban.drag-handle aria-label="New task 이동" /></x-jds::kanban.card>
    </template>
</x-jds::kanban>

<script>
    (() => {
        const board = document.currentScript.previousElementSibling;
        let nextKey = 0;
        function addCard(column) {
            const card = board.querySelector('[data-demo-card]').content.firstElementChild.cloneNode(true);
            card.dataset.cardKey = 'new-' + (++nextKey);

            if (!board.addCard(column.dataset.columnKey, card)) return;
            card.querySelector('button').focus({preventScroll: true});
            card.scrollIntoView({block: 'nearest', inline: 'nearest'});
        }
        board.addEventListener('click', event => {
            const button = event.target.closest('[data-demo-add-task]');
            if (button) addCard(button.closest('[data-slot="kanban-column"]'));
        });
        board.querySelectorAll('[data-slot="dropdown-menu"]').forEach(menu => {
            const column = menu.closest('[data-slot="kanban-column"]');
            menu.addEventListener('action', () => addCard(column));
        });
    })();
</script>

