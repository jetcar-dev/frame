@aware(['jdsTabs' => null])
@props(['tabKey', 'isDisabled' => false])
{{ $jdsTabs()->part('tab', $tabKey, $attributes, $slot, $isDisabled) }}
