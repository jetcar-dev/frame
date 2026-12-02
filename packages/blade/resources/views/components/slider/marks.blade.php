@aware(['jdsSlider' => null])
<div {{ $jdsSlider()->part($attributes, 'marks', ['data-orientation' => $jdsSlider()->orientation]) }}>{{ $slot }}</div>
