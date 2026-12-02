@aware(['jdsToggleButtonGroup' => null])

<button {{ $buttonAttributes($attributes, $jdsToggleButtonGroup?->__invoke()) }}>{{ $slot }}</button>
