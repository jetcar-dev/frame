<div {{ $attributes->class('jds-carousel__item')->merge([
    'data-slot' => 'carousel-item', 'role' => 'group', 'aria-roledescription' => '슬라이드',
]) }}>{{ $slot }}</div>
