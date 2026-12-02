@aware(['jdsSelect' => null])
@php($componentName = $jdsSelect ? $jdsSelect()::COMPONENT : 'select')
@props(['placement' => 'bottom', 'offset' => null])
<div {{ $attributes->class('jds-'.$componentName.'__popover')->merge([
    'data-slot' => $componentName.'-popover', 'data-placement' => $placement, 'data-preferred-placement' => $placement,
    'data-offset' => $offset ?? ($componentName === 'combo-box' ? 4 : 8),
    'popover' => 'manual', 'hidden' => true, 'role' => $componentName === 'combo-box' ? null : 'dialog', 'tabindex' => '-1',
]) }}>{{ $slot }}</div>
