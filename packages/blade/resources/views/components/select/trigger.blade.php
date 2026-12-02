@aware(['jdsSelect' => null])
@props(['fullWidth' => false])
<button {{ $jdsSelect()->triggerAttributes($attributes, $fullWidth) }}>{{ $slot }}</button>
