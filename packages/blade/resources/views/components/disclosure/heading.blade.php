@props(['level' => 3])
@php($tag = 'h'.max(1, min(6, (int) $level)))
<{{ $tag }} {{ $attributes->class('jds-disclosure__heading')->merge(['data-slot' => 'disclosure-heading']) }}>{{ $slot }}</{{ $tag }}>
