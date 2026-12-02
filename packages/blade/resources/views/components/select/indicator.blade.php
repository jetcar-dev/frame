@aware(['jdsSelect' => null])
@php($componentName = $jdsSelect ? $jdsSelect()::COMPONENT : 'select')
@if ($slot->isEmpty())
    <svg {{ $attributes->class('jds-'.$componentName.'__indicator')->merge(['data-slot' => $componentName.'-default-indicator', 'aria-hidden' => 'true', 'viewBox' => '0 0 16 16', 'fill' => 'none']) }}><path d="m4 6 4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
@else
    <span {{ $attributes->class('jds-'.$componentName.'__indicator')->merge(['data-slot' => $componentName.'-indicator', 'aria-hidden' => 'true']) }}>{{ $slot }}</span>
@endif
