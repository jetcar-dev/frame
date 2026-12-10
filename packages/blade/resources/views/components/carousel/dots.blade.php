<div {{ $attributes->class('jds-carousel__dots')->merge([
    'data-slot' => 'carousel-dots', 'role' => 'group',
    'aria-label' => $attributes->has('aria-labelledby') ? null : '슬라이드 페이지',
    'hidden' => true,
]) }}>
    @if ($slot->hasActualContent())
        <template data-slot="carousel-dot-content">{{ $slot }}</template>
    @endif
</div>
