{{-- Demo images: HeroUI Assets CDN. Icons: Gravity UI Icons (MIT), https://github.com/gravity-ui/icons. See ../button-group/LICENSE. --}}
@php
    $columns = [
        ['open', 'Open', 'success', [
            ['Develop API for User Profiles', 'Integrate Third-Party API Services', ['Low Priority' => 'success', 'In Progress' => 'warning'], 0, 'cherries.jpeg', ['Anna', 'Mike'], 8, 3],
            ['Login Page Redesign', 'Redesign the login flow for better conversion', ['High Priority' => 'danger'], null, null, ['Lena'], 3, 0],
            ['Feature: Dark Mode', 'Implement dark mode with system preference detection', ['Feature' => 'accent'], 20, null, ['Omar'], 5, 0],
            ['Broken Link on Homepage', 'Broken homepage link returns 404 for new visitors', ['Bug' => 'danger'], null, null, ['Dave'], 0, 0],
        ]],
        ['progress', 'In Progress', 'warning', [
            ['Component Library Setup', 'Create reusable component library for the design system', ['Design' => 'accent', 'In Progress' => 'warning'], 45, 'oranges.jpeg', ['Dave', 'Nina'], 12, 2],
            ['Database Connection Error', 'Fix intermittent connection errors on the staging database', ['Bug' => 'danger', 'High Priority' => 'danger'], 70, null, ['Mike', 'Anna', 'Lena'], 15, 4],
        ]],
        ['done', 'Closed', 'danger', [
            ['Performance Optimization', 'Optimize lazy loading and reduce initial bundle size', ['Done' => 'success'], 100, 'robot1.jpeg', ['Nina'], 2, 0],
            ['Feature: Export to PDF', 'Allow users to export reports and data as PDF files', ['Feature' => 'accent', 'Done' => 'success'], 100, null, ['Omar', 'Anna'], 7, 1],
        ]],
    ];
    $sizes = ['md'];
    $avatarColors = ['Anna' => 'red', 'Mike' => 'white', 'Lena' => 'green', 'Omar' => 'red', 'Dave' => 'orange', 'Nina' => 'black'];
    $icons = [
        'plus' => '<path fill="currentColor" fill-rule="evenodd" d="M8 1.75a.75.75 0 0 1 .75.75v4.75h4.75a.75.75 0 0 1 0 1.5H8.75v4.75a.75.75 0 0 1-1.5 0V8.75H2.5a.75.75 0 0 1 0-1.5h4.75V2.5A.75.75 0 0 1 8 1.75" clip-rule="evenodd" />',
        'more' => '<path fill="currentColor" fill-rule="evenodd" d="M3 9.5a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3M9.5 8a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0m5 0a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0" clip-rule="evenodd" />',
        'comment' => '<path fill="currentColor" fill-rule="evenodd" d="m4.843 10.944-.194 2.335a.204.204 0 0 0 .339.17l2.21-1.964.589.013L8 11.5c1.695 0 3.087-.44 4.02-1.177.89-.702 1.48-1.76 1.48-3.323s-.59-2.62-1.48-3.323C11.087 2.94 9.695 2.5 8 2.5s-3.087.44-4.02 1.177C3.09 4.38 2.5 5.437 2.5 7c0 1.648.656 2.742 1.648 3.448zm1.141 3.625 1.77-1.572Q7.875 13 8 13c3.866 0 7-2 7-6s-3.134-6-7-6-7 2-7 6c0 2.117.878 3.674 2.277 4.67l-.123 1.484a1.704 1.704 0 0 0 2.83 1.415" clip-rule="evenodd" />',
        'attachment' => '<path fill="currentColor" fill-rule="evenodd" d="m9.77 10.73.01-.01 3.08-3.08a3.889 3.889 0 1 0-5.5-5.5L4.73 4.77l-.01.01-1.667 1.666a5.303 5.303 0 0 0 7.5 7.5l3.167-3.166a.75.75 0 1 0-1.061-1.06l-3.166 3.166a3.803 3.803 0 1 1-5.379-5.379L5.33 6.291l.011-.01L8.421 3.2a2.39 2.39 0 0 1 3.38 3.378l-1.13 1.13-.012.012-2.995 2.994a.975.975 0 1 1-1.378-1.378L9.28 6.34a.75.75 0 0 0-1.06-1.06L5.225 8.274a2.475 2.475 0 0 0 3.5 3.5z" clip-rule="evenodd" />',
        'open' => '<path fill="currentColor" fill-rule="evenodd" d="M6.906 1.085a7 7 0 0 1 2.188 0 .75.75 0 0 1-.232 1.482 5.6 5.6 0 0 0-1.724 0 .75.75 0 0 1-.232-1.482M4.933 2.502a.75.75 0 0 1-.166 1.048c-.466.34-.878.75-1.217 1.217a.75.75 0 0 1-1.213-.882 7 7 0 0 1 1.548-1.548.75.75 0 0 1 1.048.165m6.135 0a.75.75 0 0 1 1.047-.165 7 7 0 0 1 1.548 1.548.75.75 0 0 1-1.213.882 5.5 5.5 0 0 0-1.217-1.217.75.75 0 0 1-.165-1.048M1.943 6.28a.75.75 0 0 1 .624.857 5.6 5.6 0 0 0 0 1.724.75.75 0 0 1-1.482.232 7 7 0 0 1 0-2.188.75.75 0 0 1 .858-.625m12.115 0a.75.75 0 0 1 .857.625 7 7 0 0 1 0 2.188.75.75 0 1 1-1.482-.232 5.5 5.5 0 0 0 0-1.724.75.75 0 0 1 .624-.857M2.502 11.068a.75.75 0 0 1 1.048.165c.34.466.75.878 1.217 1.217a.75.75 0 0 1-.882 1.213 7 7 0 0 1-1.548-1.548.75.75 0 0 1 .165-1.047m10.996 0a.75.75 0 0 1 .165 1.047 7 7 0 0 1-1.548 1.548.75.75 0 0 1-.883-1.213 5.5 5.5 0 0 0 1.218-1.217.75.75 0 0 1 1.048-.165m-7.217 2.99a.75.75 0 0 1 .857-.625 5.5 5.5 0 0 0 1.724 0 .75.75 0 0 1 .232 1.482 7 7 0 0 1-2.188 0 .75.75 0 0 1-.625-.857" clip-rule="evenodd" />',
        'progress' => '<path fill="currentColor" fill-rule="evenodd" d="M13.5 8a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0M15 8A7 7 0 1 1 1 8a7 7 0 0 1 14 0m-7.75 3.031L11 8.866a1 1 0 0 0 0-1.732L7.25 4.969a1 1 0 0 0-1.5.866v4.33a1 1 0 0 0 1.5.866" clip-rule="evenodd" />',
        'done' => '<path fill="currentColor" fill-rule="evenodd" d="M13.5 8a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0M15 8A7 7 0 1 1 1 8a7 7 0 0 1 14 0m-3.9-1.55a.75.75 0 1 0-1.2-.9L7.419 8.858 6.03 7.47a.75.75 0 0 0-1.06 1.06l2 2a.75.75 0 0 0 1.13-.08z" clip-rule="evenodd" />',
    ];
@endphp

<style>
    .demo-release-board { --jds-kanban-list-max-height: 37.5rem; }
    .demo-release-board [data-slot="kanban-column-header"] { min-height: 44px; }
    .demo-release-cover { display:block; width:100%; height:8rem; border-radius:.5rem; object-fit:cover; }
    .demo-release-title { font-weight:600; line-height:1.375; }
    .demo-release-summary { display:-webkit-box; -webkit-box-orient:vertical; -webkit-line-clamp:2; overflow:hidden; color:var(--jds-muted); font-size:.875rem; line-height:1.25rem; }
    .demo-release-tags,.demo-release-progress,.demo-release-meta,.demo-release-stats,.demo-release-stat { display:flex; align-items:center; }
    .demo-release-tags { flex-wrap:wrap; gap:.375rem; }
    .demo-release-progress { gap:.5rem; }
    .demo-release-progress [data-slot="progress-bar"] { flex:1; }
    .demo-release-meta { justify-content:space-between; margin-block-start:2px; }
    .demo-release-progress > span,.demo-release-stats { color:var(--jds-muted); font-size:.75rem; line-height:1rem; font-variant-numeric:tabular-nums; }
    .demo-release-stats { gap:.625rem; }
    .demo-release-stat { gap:.25rem; }
    .demo-release-avatars { display:flex; align-items:center; }
    .demo-release-avatars [data-slot="avatar"] { --avatar-size:1.25rem; }
    .demo-release-footer { padding:.5rem; }
    .demo-release-stack { display:grid; gap:2.5rem; min-width:0; width:100%; }
    .demo-release-stack > section { display:grid; gap:.5rem; min-width:0; }
    .demo-release-stack > section > h3 { margin:0; color:var(--jds-muted); font-size:.75rem; font-weight:500; }
</style>

<div @if (count($sizes) > 1) class="demo-release-stack" @else style="min-width:0;width:100%;max-width:64rem" @endif>
    @foreach ($sizes as $size)
        <section style="min-width:0">
            @if (count($sizes) > 1)<h3>{{ $size }}</h3>@endif
            <x-jds::kanban :size="$size" class="demo-release-board" :aria-label="'제품 작업 보드 '.$size">
                @foreach ($columns as [$key, $label, $color, $cards])
                    <x-jds::kanban.column :column-key="$key" :aria-label="$label">
                        <x-jds::kanban.column-header>
                            <x-jds::kanban.column-indicator :style="'--jds-kanban-indicator:var(--jds-'.$color.')'">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">{!! $icons[$key] !!}</svg>
                            </x-jds::kanban.column-indicator>
                            <x-jds::kanban.column-title>{{ $label }}</x-jds::kanban.column-title>
                            <x-jds::kanban.column-count>{{ count($cards) }}</x-jds::kanban.column-count>
                            <x-jds::kanban.column-actions>
                                <x-jds::button variant="ghost" size="sm" is-icon-only :aria-label="$label.' 열에 작업 추가'" data-demo-add-task>
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">{!! $icons['plus'] !!}</svg>
                                </x-jds::button>
                                <x-jds::dropdown>
                                    <x-jds::button variant="ghost" size="sm" is-icon-only :aria-label="$label.' 열 메뉴'">
                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">{!! $icons['more'] !!}</svg>
                                    </x-jds::button>
                                    <x-jds::dropdown.popover>
                                        <x-jds::dropdown.menu aria-label="열 작업"><x-jds::dropdown.item :id="$size.'-'.$key.'-add'">Add task</x-jds::dropdown.item></x-jds::dropdown.menu>
                                    </x-jds::dropdown.popover>
                                </x-jds::dropdown>
                            </x-jds::kanban.column-actions>
                        </x-jds::kanban.column-header>

                        <x-jds::kanban.column-body>
                            <x-jds::scroll-shadow class="jds-kanban__scroll-shadow">
                                <x-jds::kanban.card-list :aria-label="$label.' 작업'">
                                    @foreach ($cards as [$title, $summary, $tags, $progress, $cover, $assignees, $comments, $attachments])
                                        <x-jds::kanban.card :card-key="$key.'-'.$loop->index">
                                            @if ($cover)<img class="demo-release-cover" src="https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/docs/{{ $cover }}" alt="">@endif
                                            <strong class="demo-release-title">{{ $title }}</strong>
                                            <span class="demo-release-summary">{{ $summary }}</span>
                                            <div class="demo-release-tags">
                                                @foreach ($tags as $tag => $tagColor)
                                                    <x-jds::chip :color="$tagColor" variant="soft" size="sm">{{ $tag }}</x-jds::chip>
                                                @endforeach
                                            </div>
                                            @if ($progress !== null)
                                                <div class="demo-release-progress">
                                                    <x-jds::progress-bar :value="$progress" size="sm" aria-label="진행률">
                                                        <x-jds::progress-bar.track><x-jds::progress-bar.fill /></x-jds::progress-bar.track>
                                                    </x-jds::progress-bar>
                                                    <span aria-hidden="true">{{ $progress }}%</span>
                                                </div>
                                            @endif
                                            <div class="demo-release-meta">
                                                <x-jds::avatar-group size="sm" overlap="ring" class="demo-release-avatars" role="group" aria-label="담당자">
                                                    @foreach ($assignees as $assignee)
                                                        <x-jds::avatar>
                                                            <x-jds::avatar.image :src="'https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/avatars/'.$avatarColors[$assignee].'.jpg'" :alt="$assignee" />
                                                            <x-jds::avatar.fallback>{{ substr($assignee, 0, 1) }}</x-jds::avatar.fallback>
                                                        </x-jds::avatar>
                                                    @endforeach
                                                </x-jds::avatar-group>
                                                <span class="demo-release-stats">
                                                    @foreach (['comment' => [$comments, '댓글'], 'attachment' => [$attachments, '첨부']] as $icon => [$count, $stat])
                                                        @if ($count)
                                                            <span class="demo-release-stat" aria-label="{{ $stat }} {{ $count }}">
                                                                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">{!! $icons[$icon] !!}</svg>
                                                                <span>{{ $count }}</span>
                                                            </span>
                                                        @endif
                                                    @endforeach
                                                </span>
                                            </div>
                                            <x-jds::kanban.drag-handle :aria-label="$title.' 이동'" />
                                        </x-jds::kanban.card>
                                    @endforeach
                                </x-jds::kanban.card-list>
                            </x-jds::scroll-shadow>
                            <div class="demo-release-footer">
                                <x-jds::button variant="outline" full-width data-demo-add-task>
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">{!! $icons['plus'] !!}</svg>
                                    Add a task
                                </x-jds::button>
                            </div>
                        </x-jds::kanban.column-body>
                    </x-jds::kanban.column>
                @endforeach
                <template data-demo-card>
                    <x-jds::kanban.card card-key="new">
                        <strong class="demo-release-title">New task</strong>
                        <x-jds::kanban.drag-handle aria-label="New task 이동" />
                    </x-jds::kanban.card>
                </template>
            </x-jds::kanban>
        </section>
    @endforeach
</div>

<script>
    (() => {
        const wrapper = document.currentScript.previousElementSibling;
        let nextKey = 0;
        function addCard(column) {
            const board = column.closest('[data-slot="kanban"]');
            const card = board.querySelector('[data-demo-card]').content.firstElementChild.cloneNode(true);
            card.dataset.cardKey = 'new-' + (++nextKey);

            if (!board.addCard(column.dataset.columnKey, card)) return;
            card.querySelector('button').focus({preventScroll: true});
            card.scrollIntoView({block: 'nearest', inline: 'nearest'});
        }
        wrapper.addEventListener('click', event => {
            const button = event.target.closest('[data-demo-add-task]');
            if (button) addCard(button.closest('[data-slot="kanban-column"]'));
        });
        wrapper.querySelectorAll('[data-slot="dropdown-menu"]').forEach(menu => {
            const column = menu.closest('[data-slot="kanban-column"]');
            menu.addEventListener('action', () => addCard(column));
        });
    })();
</script>

