@php
    $pagination = $jdsPagination?->__invoke();
    $managed = $pagination?->totalPages !== null && $href === null;
    $nav = $part !== 'link';
    $active = ! $nav && ($isActive ?? ($managed && $page !== null && $pagination->page === (int) $page));
    $locked = $isDisabled || ($attributes->get('disabled') ?? false) || $attributes->get('aria-disabled') === 'true';
    $atBoundary = $managed && match ($part) {
        'previous' => $pagination->page <= 1,
        'next' => $pagination->page >= $pagination->totalPages,
        default => false,
    };
    $disabled = $locked || $atBoundary;
    $element = $href !== null ? 'a' : 'button';
    $bag = $attributes->except(['disabled', 'aria-disabled', 'href'])->class([
        'jds-pagination__link',
        'jds-pagination__link--nav' => $nav,
    ])->merge([
        'data-slot' => 'pagination-'.$part,
        'data-active' => $active ? 'true' : null,
        'aria-current' => $active ? 'page' : null,
        'data-disabled' => $disabled ? 'true' : null,
        'data-pagination-locked' => $managed && $nav && $locked ? 'true' : null,
        'data-pagination-action' => $managed ? ($nav ? $part : $page) : null,
        'href' => $disabled ? null : $href,
        'role' => $element === 'a' && $disabled ? 'link' : null,
        'aria-disabled' => $element === 'a' && $disabled ? 'true' : null,
        'disabled' => $element === 'button' && $disabled,
        'type' => $element === 'button' ? 'button' : null,
    ]);
@endphp
<{{ $element }} {{ $bag }}>{{ $slot }}</{{ $element }}>
