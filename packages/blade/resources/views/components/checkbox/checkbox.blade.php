@aware(['jdsCheckboxGroup' => null])
@php
    $group = $jdsCheckboxGroup?->__invoke();
    $messageBaseId = isset($description) || isset($error)
        ? ($attributes->get('id') ?: 'jds-checkbox-'.\Illuminate\Support\Str::uuid())
        : null;
    $descriptionId = isset($description) ? $description->attributes->get('id', $messageBaseId.'-description') : null;
    $errorId = isset($error) ? $error->attributes->get('id', $messageBaseId.'-error') : null;
    $input = $inputAttributes($attributes, $descriptionId, $errorId, $group);
    $state = $stateAttributes($input);
    $contentAttributes = $content->attributes ?? new \Illuminate\View\ComponentAttributeBag;
@endphp

<div {{ $fieldAttributes($attributes, $group)->merge($state) }}>
    <label {{ $contentAttributes->class('jds-checkbox__content')->merge(['data-slot' => 'checkbox-content', ...$state]) }}>
        <input {{ $input }}>
        @isset($content)
            {{ $content }}
        @else
            <x-jds::checkbox.control>
                <x-jds::checkbox.indicator />
            </x-jds::checkbox.control>
            {{ $slot }}
        @endisset
    </label>
    @isset($description)
        <x-jds::description element-type="div" :attributes="$description->attributes->merge(['id' => $descriptionId])">
            {{ $description }}
        </x-jds::description>
    @endisset
    @isset($error)
        <x-jds::field-error element-type="div" :attributes="$error->attributes->merge(['id' => $errorId])">
            {{ $error }}
        </x-jds::field-error>
    @endisset
</div>
