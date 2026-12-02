@aware(['jdsPagination' => null])
@props(['page' => null, 'ellipsis' => null])
<li {{ $attributes->class('jds-pagination__item')->merge([
    'data-slot' => 'pagination-item',
    'data-pagination-number' => $page,
    'data-pagination-ellipsis' => $ellipsis,
    'hidden' => ! ($jdsPagination?->__invoke()->showsItem($page, $ellipsis) ?? true),
]) }}>{{ $slot }}</li>
