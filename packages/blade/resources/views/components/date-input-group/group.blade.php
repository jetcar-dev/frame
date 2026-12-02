@aware(['jdsSegmentedField' => null])
@props(['variant' => 'primary', 'fullWidth' => false])
<div {{ $jdsSegmentedField()->groupAttributes($attributes, $variant, $fullWidth) }}>{{ $slot }}</div>
