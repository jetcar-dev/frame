@aware(['jdsOverlay' => null])
<h2 {{ $attributes->class('jds-sheet__heading')->merge(['data-slot' => 'sheet-heading', 'id' => $jdsOverlay()->headingId($attributes)]) }}>{{ $slot }}</h2>
