<div {{ $attributes->class('jds-carousel__thumbnails jds-scroll-shadow jds-scroll-shadow--horizontal jds-scroll-shadow--fade jds-scroll-shadow--hide-scrollbar')->merge([
    'data-slot' => 'carousel-thumbnails', 'role' => 'tablist',
    'data-scroll-shadow-mode' => 'auto',
    'aria-label' => $attributes->has('aria-labelledby') ? null : '슬라이드 미리보기',
]) }}>{{ $slot }}</div>
