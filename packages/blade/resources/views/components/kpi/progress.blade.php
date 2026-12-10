@props(['value' => 0, 'status' => 'success'])

@php
    $progress = is_numeric($value) && is_finite((float) $value) ? max(0, min(100, (float) $value)) : 0;
    $status = in_array($status, ['success', 'warning', 'danger'], true) ? $status : 'success';
@endphp

<x-jds::progress-bar size="sm" :value="$progress" :color="$status"
    :attributes="$attributes->class('jds-kpi__progress')->merge(['data-slot' => 'kpi-progress', 'data-status' => $status, 'aria-label' => $attributes->has('aria-labelledby') ? null : '진행률'])">
    <x-jds::progress-bar.track><x-jds::progress-bar.fill /></x-jds::progress-bar.track>
</x-jds::progress-bar>
