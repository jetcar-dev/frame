@props(['type' => 'in-place', 'loop' => false, 'autoplay' => false, 'autoplayDelay' => 4000, 'showPlayback' => false, 'startIndex' => 0, 'reduceMotion' => false])

@php
    $type = in_array($type, ['in-place', 'modal', 'miniatures'], true) ? $type : 'in-place';
    $autoplay = $autoplay === '' || filter_var($autoplay, FILTER_VALIDATE_BOOLEAN);
    $showPlayback = $showPlayback === '' || filter_var($showPlayback, FILTER_VALIDATE_BOOLEAN);
    $loop = $loop === '' || filter_var($loop, FILTER_VALIDATE_BOOLEAN);
    $reduceMotion = $reduceMotion === '' || filter_var($reduceMotion, FILTER_VALIDATE_BOOLEAN);
@endphp

<div {{ $attributes->class(['jds-carousel', 'jds-carousel--'.$type])->merge([
    'role' => 'region',
    'aria-roledescription' => '캐러셀',
    'aria-label' => $attributes->has('aria-labelledby') ? null : '콘텐츠 모음',
    'data-slot' => 'carousel',
    'data-type' => $type,
    'data-loop' => $loop ? 'true' : null,
    'data-autoplay' => $autoplay ? 'true' : null,
    'data-autoplay-delay' => max(1000, (int) $autoplayDelay),
    'data-selected-index' => max(0, (int) $startIndex),
    'data-reduce-motion' => $reduceMotion ? 'true' : null,
]) }}>
    @if ($autoplay)
        <button data-slot="carousel-playback" @class(['jds-carousel__playback', 'jds-carousel__playback--on-focus' => !$showPlayback]) type="button" hidden>자동 재생 일시 정지</button>
    @endif
    {{ $slot }}
    <span data-slot="carousel-status" class="jds-carousel__status" aria-live="polite" aria-atomic="true"></span>
</div>
