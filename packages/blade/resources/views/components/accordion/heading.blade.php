@props(['level' => 3])
@php($tag = 'h'.max(1, min(6, (int) $level)))
<{{ $tag }} {{ $attributes->class('jds-accordion__heading')->merge(['data-slot' => 'accordion-heading']) }}>{{ $slot }}</{{ $tag }}>
