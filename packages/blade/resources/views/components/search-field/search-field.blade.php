@aware(['jdsSelect' => null])
@props(['variant' => 'primary', 'fullWidth' => false])
@if (isset($searchFieldAttributes))
    <div {{ $searchFieldAttributes($jdsSelect !== null) }}>{{ $jdsSelect ? $slot : $fieldContent($slot) }}</div>
@else
    {{-- Previously compiled templates can still resolve the original anonymous component. --}}
    <div {{ $attributes->class([
        'jds-search-field', "jds-search-field--{$variant}", 'jds-search-field--full-width' => $fullWidth,
    ])->merge(['data-slot' => 'search-field']) }}>{{ $slot }}</div>
@endif
