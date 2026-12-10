@props(['status' => null])

<span {{ $attributes->class('jds-kpi__icon')->merge(['data-slot' => 'kpi-icon', 'data-status' => in_array($status, ['success', 'warning', 'danger'], true) ? $status : null, 'aria-hidden' => 'true']) }}>
    {{ $slot }}
</span>
