@aware(['jdsCellSlider' => null])
<span id="{{ $jdsCellSlider()->labelId }}" {{ $attributes->except('id')->class('jds-cell-slider__label')->merge(['data-slot' => 'cell-slider-label']) }}>{{ $slot }}</span>
