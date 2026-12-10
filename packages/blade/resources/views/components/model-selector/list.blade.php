@aware(['jdsModelSelector' => null])
@props(['title' => true])
@php
    $selector = $jdsModelSelector();
    $title = $title === true ? $selector->copy['title'] : $title;
    $listId = $selector->reference.'-list';
@endphp

@if (filled($title))
    <div class="jds-model-selector__title" id="{{ $listId }}-title">{{ $title }}</div>
@endif
<div {{ $attributes->class('jds-model-selector__list')->merge([
    'data-slot' => 'model-selector-list',
    'id' => $listId,
    'role' => 'listbox',
    'aria-labelledby' => filled($title) ? $listId.'-title' : null,
    'aria-label' => filled($title) ? null : $selector->copy['title'],
]) }}>
    @if ($slot->hasActualContent())
        {{ $slot }}
    @else
        @foreach ($selector->groups() as $provider => $entries)
            <x-jds::model-selector.group :title="$provider">
                @foreach ($entries as $model)
                    <x-jds::model-selector.item :model="$model" />
                @endforeach
            </x-jds::model-selector.group>
        @endforeach
    @endif
    <div class="jds-model-selector__empty" data-slot="model-selector-empty" hidden aria-hidden="true">
        <span class="jds-model-selector__empty-title">{{ $selector->copy['emptyTitle'] }}</span>
        <span class="jds-model-selector__empty-hint">{{ $selector->copy['emptyHint'] }}</span>
    </div>
</div>
<span class="jds-model-selector__sr-only" data-model-search-status role="status"></span>
