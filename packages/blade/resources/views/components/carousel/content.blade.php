<div data-slot="carousel-viewport-wrapper" class="jds-carousel__viewport-wrapper">
    <div data-slot="carousel-viewport" class="jds-carousel__viewport" tabindex="0" role="group" aria-label="슬라이드">
        <div {{ $attributes->class('jds-carousel__content')->merge(['data-slot' => 'carousel-content']) }}>{{ $slot }}</div>
    </div>
</div>
