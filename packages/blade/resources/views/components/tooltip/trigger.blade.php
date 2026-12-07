@props(['as' => 'span'])
@php($tag = in_array($as, ['span', 'div', 'button', 'a'], true) ? $as : 'span')
<{{ $tag }} {{ $attributes->class('jds-tooltip__trigger')->merge([
    'data-slot' => 'tooltip-trigger',
    'type' => $tag === 'button' ? 'button' : null,
    'tabindex' => in_array($tag, ['span', 'div'], true) ? '0' : null,
    'role' => in_array($tag, ['span', 'div'], true) ? 'button' : null,
]) }}>{{ $slot }}</{{ $tag }}>
