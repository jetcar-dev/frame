@aware(['jdsTabs' => null])
@props(['tabKey'])
{{ $jdsTabs()->part('panel', $tabKey, $attributes, $slot) }}
