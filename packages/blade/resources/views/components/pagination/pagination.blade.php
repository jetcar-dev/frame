<nav {{ $attributes->class(['jds-pagination', 'jds-pagination--'.$size])->merge([
    'aria-label' => '페이지 이동',
    'role' => 'navigation',
    'data-slot' => 'pagination',
    'data-page' => $totalPages !== null ? $page : null,
    'data-total-pages' => $totalPages,
    'data-windowed' => ($windowed && $totalPages !== null) ? 'true' : null,
    'data-controlled' => ($controlled && $totalPages !== null) ? 'true' : null,
]) }}>{{ $slot }}</nav>
