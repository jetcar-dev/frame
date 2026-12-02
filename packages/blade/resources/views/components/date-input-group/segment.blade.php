@aware(['jdsSegmentedField' => null])
@props(['boundary' => null])
@foreach ($jdsSegmentedField()->inputSegments($dateBoundary ?? $boundary) as $segment)
<span {{ $jdsSegmentedField()->segmentAttributes($segment, $attributes) }}>{{ $segment['text'] }}</span>
@endforeach
<template data-jds-date-input-segment><span {{ $attributes->class('jds-date-input-group__segment')->merge(['data-slot' => 'date-input-group-segment']) }}></span></template>
