@aware(['jdsTabs' => null])
@php($orientation = $jdsTabs()->orientation)
<div {{ $attributes->class('jds-tabs__list')->merge(['data-slot' => 'tabs-list', 'role' => 'tablist', 'aria-orientation' => $orientation, 'data-orientation' => $orientation]) }}>{{ $slot }}</div>
