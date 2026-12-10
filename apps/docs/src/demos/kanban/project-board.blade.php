{{-- Demo images: HeroUI Assets CDN. Icons: Gravity UI Icons (MIT), https://github.com/gravity-ui/icons. See ../button-group/LICENSE. --}}
@php
    $avatarColors = ['Sam' => 'red', 'Alex' => 'orange', 'Emily' => 'white', 'Maria' => 'green', 'Jake' => 'black', 'Sarah' => 'orange'];
    $columns = [
        ['backlog', 'Backlog', 'default', [
            ['FR-241', 'Research competitor onboarding patterns', 'Research', ['Sam']],
            ['FR-242', 'Audit analytics event naming', 'Engineering', ['Alex']],
        ]],
        ['todo', 'To Do', 'accent', [
            ['FR-243', 'Design empty states for dashboard widgets', 'UX', ['Emily', 'Maria'], 'Jun 18'],
            ['FR-244', 'Set up CI/CD for staging environment', 'Engineering', ['Jake', 'Sarah'], 'Jun 20'],
        ]],
        ['active', 'In Progress', 'warning', [
            ['FR-238', 'Redesign onboarding flow', 'UX', ['Maria'], 'Jun 15', 3, 7],
            ['FR-239', 'API rate limiting implementation', 'Engineering', ['Jake'], null, 3, 5],
            ['FR-240', 'Create user interview script for v2.5', 'Research', ['Sam']],
        ]],
        ['review', 'In Review', 'accent', [
            ['FR-231', 'Push notification permission flow', 'UX', ['Sarah', 'Emily']],
            ['FR-235', 'Database migration script for v2.4', 'Engineering', ['Jake', 'Alex', 'Maria']],
            ['FR-236', 'Write release notes for v2.4', 'Docs', ['Sam']],
        ]],
        ['done', 'Done', 'success', [
            ['FR-225', 'Implement dark mode toggle', 'Engineering', ['Maria']],
            ['FR-226', 'Fix pagination bug on search results', 'Engineering', ['Emily', 'Sarah']],
            ['FR-229', 'Add skeleton loaders to dashboard', 'UX', ['Alex']],
        ]],
    ];
    $categoryColors = ['Research' => 'warning', 'Engineering' => 'accent', 'UX' => 'danger', 'Docs' => 'success'];
@endphp

<style>
    .demo-sprint { --jds-kanban-list-max-height: 30rem; max-width:64rem; }
    .demo-sprint-title { font-weight:600; line-height:1.375; }
    .demo-sprint-category,.demo-sprint-date,.demo-sprint-meta,.demo-sprint-avatars,.demo-sprint-progress { display:flex; align-items:center; }
    .demo-sprint-category,.demo-sprint-date { color:var(--jds-muted); gap:.375rem; font-size:.75rem; line-height:1rem; }
    .demo-sprint-category > i { width:.375rem; height:.375rem; border-radius:50%; background:var(--category-color); }
    .demo-sprint-meta { justify-content:space-between; margin-block-start:2px; }
    .demo-sprint-avatars [data-slot="avatar"] { --avatar-size:1.25rem; }
    .demo-sprint-progress { gap:.5rem; color:var(--jds-muted); font-size:.75rem; line-height:1rem; font-variant-numeric:tabular-nums; }
    .demo-sprint-progress [data-slot="progress-bar"] { flex:1; }
    .demo-sprint [data-slot="kanban-card-content"] { min-height:5.875rem; }
</style>

<x-jds::kanban class="demo-sprint" aria-label="프로젝트 보드">
    @foreach ($columns as [$key, $title, $color, $cards])
        <x-jds::kanban.column :column-key="$key" :aria-label="$title">
            <x-jds::kanban.column-header>
                <x-jds::kanban.column-indicator :style="'--jds-kanban-indicator:var(--jds-'.$color.')'" />
                <x-jds::kanban.column-title>{{ $title }}</x-jds::kanban.column-title>
                <x-jds::kanban.column-count>{{ count($cards) }}</x-jds::kanban.column-count>
                <x-jds::kanban.column-actions>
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
            <x-jds::kanban.column-body>
                <x-jds::scroll-shadow class="jds-kanban__scroll-shadow">
                    <x-jds::kanban.card-list :aria-label="$title.' 작업'">
                        @foreach ($cards as $task)
                            @php([$id, $summary, $category, $assignees, $date, $finished, $total] = array_pad($task, 7, null))
                            <x-jds::kanban.card :card-key="$id">
                                <strong class="demo-sprint-title">{{ $summary }}</strong>
                                <span class="demo-sprint-category" style="--category-color:var(--jds-{{ $categoryColors[$category] }})"><i aria-hidden="true"></i>{{ $category }}</span>
                                @if ($total)
                                    <div class="demo-sprint-progress">
                                        <x-jds::progress-bar :value="$finished" :max-value="$total" size="sm" aria-label="Completed subtasks">
                                            <x-jds::progress-bar.track><x-jds::progress-bar.fill /></x-jds::progress-bar.track>
                                        </x-jds::progress-bar>
                                        <span aria-hidden="true">{{ $finished }}/{{ $total }}</span>
                                    </div>
                                @endif
                                <div class="demo-sprint-meta">
                                    <x-jds::avatar-group size="sm" overlap="ring" class="demo-sprint-avatars" role="group" aria-label="담당자">
                                        @foreach ($assignees as $assignee)
                                            <x-jds::avatar>
                                                <x-jds::avatar.image :src="'https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/avatars/'.$avatarColors[$assignee].'.jpg'" :alt="$assignee" />
                                                <x-jds::avatar.fallback>{{ substr($assignee, 0, 1) }}</x-jds::avatar.fallback>
                                            </x-jds::avatar>
                                        @endforeach
                                    </x-jds::avatar-group>
                                    @if ($date)
                                        <span class="demo-sprint-date">{{ $date }}</span>
                                    @endif
                                </div>
                                <x-jds::kanban.drag-handle :aria-label="$summary.' 이동'" />
                            </x-jds::kanban.card>
                        @endforeach
                    </x-jds::kanban.card-list>
                </x-jds::scroll-shadow>
            </x-jds::kanban.column-body>
        </x-jds::kanban.column>
    @endforeach
    <template data-demo-card>
        <x-jds::kanban.card card-key="new"><strong class="demo-sprint-title">New task</strong><x-jds::kanban.drag-handle aria-label="New task 이동" /></x-jds::kanban.card>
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
