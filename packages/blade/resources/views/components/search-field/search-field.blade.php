@props(['variant' => 'primary'])
<div {{ $attributes->class(['jds-search-field', 'jds-search-field--'.$variant])->merge(['data-slot' => 'search-field']) }}>{{ $slot }}</div>
