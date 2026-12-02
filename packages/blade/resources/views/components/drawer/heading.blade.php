@aware(['jdsOverlay' => null])
<h2 {{ $attributes->class('jds-drawer__heading')->merge([
    'data-slot' => 'drawer-heading', 'id' => $jdsOverlay()->headingId($attributes),
]) }}>{{ $slot }}</h2>
