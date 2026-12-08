@props([
    'isOpen' => false,
    'isAttached' => true,
    'orientation' => 'horizontal',
    'focusReturn' => null,
    'for' => null,
])

@php
    $toolbar = $attributes->filter(fn ($value, $name) => str_starts_with($name, 'aria-') || in_array($name, ['class', 'role'], true));
    $root = $attributes->except([...array_keys($toolbar->all()), 'inert']);
    $surface = $toolbar->class([
        'jds-action-bar__wrapper',
        'jds-action-bar__wrapper--attached' => $isAttached,
    ])->merge(['aria-label' => $toolbar->has('aria-labelledby') ? null : '작업']);
@endphp

<div {{ $root->class('jds-action-bar')->merge([
    'data-slot' => 'action-bar',
    'data-focus-return' => $focusReturn,
    'data-selection-for' => $for,
    'is-open' => $isOpen,
    'inert' => ! $isOpen,
    'aria-hidden' => $isOpen ? null : 'true',
]) }}>
    <x-jds::toolbar :orientation="$orientation" :is-attached="$isAttached" :attributes="$surface">
        {{ $slot }}
    </x-jds::toolbar>
</div>
