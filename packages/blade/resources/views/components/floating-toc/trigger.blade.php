<button {{ $attributes->class('jds-floating-toc__trigger')->merge([
    'data-slot' => 'floating-toc-trigger', 'aria-label' => '목차', 'aria-expanded' => 'false', 'type' => 'button',
]) }}>{{ $slot }}</button>
