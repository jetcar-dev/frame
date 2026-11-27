<svg {{ $attributes->class('jds-progress-circle__track')->merge([
    'data-slot' => 'progress-circle-track',
    'aria-hidden' => 'true',
    'fill' => 'none',
    'viewBox' => '0 0 36 36',
]) }}>{{ $slot }}</svg>
