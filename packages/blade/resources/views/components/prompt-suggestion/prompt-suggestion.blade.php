@props(['variant' => 'pill'])
@php($variant = in_array($variant, ['pill', 'card'], true) ? $variant : 'pill')
<div {{ $attributes->class(['jds-prompt-suggestion', 'jds-prompt-suggestion--'.$variant])->merge(['data-slot' => 'prompt-suggestion', 'data-variant' => $variant]) }}>{{ $slot }}</div>
