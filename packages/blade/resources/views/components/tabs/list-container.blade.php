@aware(['jdsTabs' => null])
@php($vertical = $jdsTabs()->orientation === 'vertical')
<div {{ $attributes->class('jds-tabs__list-container')->merge(['data-slot' => 'tabs-list-container']) }}>
    <div class="jds-tabs__list-container__scroller" data-slot="tabs-scroller" data-orientation="{{ $vertical ? 'vertical' : 'horizontal' }}">{{ $slot }}</div>
    @foreach (['prev' => ($vertical ? '위로 스크롤' : '이전 탭으로 스크롤'), 'next' => ($vertical ? '아래로 스크롤' : '다음 탭으로 스크롤')] as $direction => $label)
        <button type="button" tabindex="-1" aria-label="{{ $label }}" data-tabs-scroll="{{ $direction }}" class="jds-tabs__list-container__scroll-{{ $direction }}">
            <svg aria-hidden="true" viewBox="0 0 16 16" width="16" height="16" fill="none"><path d="{{ $direction === 'prev' ? 'm10 4-4 4 4 4' : 'm6 4 4 4-4 4' }}" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
    @endforeach
</div>
