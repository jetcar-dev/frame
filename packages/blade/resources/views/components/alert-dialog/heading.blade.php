@aware(['jdsOverlay' => null])
<h2 {{ $attributes->class('jds-alert-dialog__heading')->merge([
    'data-slot' => 'alert-dialog-heading',
    'id' => $jdsOverlay()->headingId($attributes),
]) }}>{{ $slot }}</h2>
