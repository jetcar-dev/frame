@props(['title' => null])
@php($labelId = 'jds-model-group-'.\Illuminate\Support\Str::uuid())

<div {{ $attributes->class('jds-model-selector__group')->merge([
    'role' => 'group',
    'data-slot' => 'model-selector-group',
    'aria-labelledby' => filled($title) ? $labelId : null,
]) }}>
    @if (filled($title))
        <div id="{{ $labelId }}" class="jds-model-selector__group-title">{{ $title }}</div>
    @endif
    {{ $slot }}
</div>
