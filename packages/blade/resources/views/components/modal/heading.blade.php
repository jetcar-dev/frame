@aware(['jdsOverlay' => null])
<h2 {{ $attributes->class('jds-modal__heading')->merge([
    'data-slot' => 'modal-heading', 'id' => $jdsOverlay()->headingId($attributes),
]) }}>{{ $slot }}</h2>
