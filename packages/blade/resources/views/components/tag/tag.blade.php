@aware(['jdsTagGroup' => null])
@props(['isDisabled' => false, 'textValue' => null])
@php
    $group = $jdsTagGroup();
    $key = $attributes->get('id') ?? 'jds-tag-'.\Illuminate\Support\Str::uuid();
    $disabled = $isDisabled || $group->disables((string) $key);
    $mode = $group->selectionMode;
    $selected = in_array((string) $key, $group->initialKeys(), true);
    $hasRemoveButton = str_contains($slot->toHtml(), 'data-slot="tag-remove-button"');
@endphp
<div {{ $attributes->class(['jds-tag', "jds-tag--{$group->size}", "jds-tag--{$group->variant}"])->merge([
    'id' => $key,
    'role' => 'row',
    'tabindex' => -1,
    'aria-label' => $textValue,
    'aria-disabled' => $disabled ? 'true' : null,
    'aria-selected' => $mode === 'none' ? null : ($selected ? 'true' : 'false'),
    'data-slot' => 'tag',
    'data-key' => $key,
    'data-text-value' => $textValue,
    'data-disabled' => $disabled ? 'true' : null,
    'data-selected' => $selected ? 'true' : null,
    'data-selection-mode' => $mode,
]) }}>
    <div role="gridcell" aria-colindex="1" class="jds-tag__cell">{{ $slot }}@if ($group->allowsRemoving && ! $hasRemoveButton)
        <x-jds::tag.remove-button :is-disabled="$disabled" />
    @endif</div>
</div>
