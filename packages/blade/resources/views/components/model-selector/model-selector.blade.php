<div {{ $attributes->except('aria-label')->class('jds-model-selector')->merge([
    'id' => $reference,
    'data-slot' => 'model-selector',
    'data-models' => json_encode($metadata(), JSON_INVALID_UTF8_SUBSTITUTE),
    'data-value' => $current['id'] ?? '',
    'data-effort' => $level['id'] ?? '',
    'data-disabled' => $isUnavailable() ? 'true' : null,
]) }}>
    <input type="hidden" data-model-field @if($name !== null) name="{{ $name }}" @endif @if($form !== null) form="{{ $form }}" @endif value="{{ $current['id'] ?? '' }}" @disabled($isUnavailable())>
    <input type="hidden" data-effort-field @if($effortName !== null) name="{{ $effortName }}" @endif @if($form !== null) form="{{ $form }}" @endif value="{{ $level['id'] ?? '' }}" @disabled($isUnavailable() || $level === null)>
    <x-jds::popover class="jds-model-selector__overlay">
        @if ($slot->hasActualContent())
            {{ $slot }}
        @else
            <x-jds::model-selector.trigger />
            <x-jds::model-selector.popover />
        @endif
    </x-jds::popover>
    @foreach ($items as $model)
        @if ($model['icon'])
            <template data-model-icon="{{ $model['id'] }}">
                @include('jds::components.model-selector.icon-markup', ['icon' => $model['icon']])
            </template>
        @endif
    @endforeach
</div>
