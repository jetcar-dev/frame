@php($with_icons_options = [
    ['content', '콘텐츠 관리', '콘텐츠 생성, 편집과 삭제', '', 'text', ''],
    ['users', '사용자 관리', '구성원과 역할 관리', '', 'users', ''],
    ['analytics', '분석 액세스', '보고서 조회와 내보내기', '', 'chart', ''],
    ['settings', '설정', '시스템 환경설정 관리', '', 'gear', ''],
])
@php($with_icons_icons = [
    'text' => 'M5 3h11l3 3v15H5zM8 10h8m-8 4h8m-8 4h5',
    'users' => 'M4 20v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2m2-6c2 0 3 2 3 4v2M13 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3-3a3 3 0 0 1 0 6',
    'chart' => 'M4 4v16h16M8 16v-4m4 4V9m4 7V6',
    'gear' => 'M6 6l4-2 1 2h2l1-2 4 2-1 2 1 2 2 1v4l-2 1-1 2 1 2-4 2-1-2h-2l-1 2-4-2 1-2-1-2-2-1v-4l2-1 1-2zM10 13a2 2 0 1 1 4 0 2 2 0 0 1-4 0',
])

<style>
    .checkbox-cards-with-icons { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .checkbox-cards-with-icons .checkbox-cards-with-icons-content { flex-direction: row; align-items: center; gap: 1rem; }
    .checkbox-cards-with-icons-content .jds-checkbox-button-group__item-icon { display: flex; }
    .checkbox-cards-with-icons-text { display: flex; flex-direction: column; gap: .125rem; min-width: 0; }
    @media (max-width: 280px) { .checkbox-cards-with-icons { grid-template-columns: 1fr; } }
</style>

<x-jds::checkbox-button-group name="checkbox-cards-with-icons[]" :default-value="['content', 'analytics']" layout="grid" class="checkbox-cards-with-icons" variant="secondary" style="width: 100%; max-width: 34rem;">
    <x-jds::label>팀 권한</x-jds::label>
    @foreach($with_icons_options as [$option, $title, $description, $price, $icon, $badge])
        <x-jds::checkbox-button-group.item :value="$option" aria-labelledby="checkbox-cards-with-icons-{{ $option }}-title" aria-describedby="checkbox-cards-with-icons-{{ $option }}-description">
            <x-jds::checkbox-button-group.item-content class="checkbox-cards-with-icons-content">
                @if($icon !== '')
                    <x-jds::checkbox-button-group.item-icon><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $with_icons_icons[$icon] }}" /></svg></x-jds::checkbox-button-group.item-icon>
                @endif
                <span class="checkbox-cards-with-icons-text">
                    <span id="checkbox-cards-with-icons-{{ $option }}-title">{{ $title }}</span>
                    <span id="checkbox-cards-with-icons-{{ $option }}-description" class="choice-demo-description" style="color: var(--jds-muted); font-size: .75rem; line-height: 1rem;">{{ $description }}</span>
                </span>
            </x-jds::checkbox-button-group.item-content>
        </x-jds::checkbox-button-group.item>
    @endforeach
</x-jds::checkbox-button-group>
