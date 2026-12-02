@aware(['jdsSelect' => null])
@php($listAttributes = $listBoxAttributes(! $jdsSelect))
<div {{ $jdsSelect ? $jdsSelect()->listAttributes($listAttributes) : $listAttributes }}>{{ $slot }}</div>
