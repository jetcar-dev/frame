@props(['status' => null])
@php
    if ($status !== null && ! in_array($status, ['uploading', 'complete', 'failed'], true)) {
        throw new InvalidArgumentException('Invalid Frame Drop Zone file status.');
    }
@endphp
<div {{ $attributes->class('jds-drop-zone__file-item')->merge(['data-slot' => 'drop-zone-file-item', 'data-status' => $status]) }}>{{ $slot }}</div>
