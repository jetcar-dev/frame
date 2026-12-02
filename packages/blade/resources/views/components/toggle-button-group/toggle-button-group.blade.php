@aware(['jdsToolbar' => null])
<div {{ $groupAttributes($attributes, $jdsToolbar?->__invoke()->orientation) }}>{{ $groupContent($slot) }}</div>
