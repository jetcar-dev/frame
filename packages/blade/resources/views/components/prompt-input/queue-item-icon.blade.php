<span {{ $attributes->class('jds-prompt-input__queue-item-icon')->merge(['data-slot' => 'prompt-input-queue-item-icon']) }}>
    @if ($slot->hasActualContent())
        {{ $slot }}
    @else
        @include('jds::components.prompt-input.icon', ['icon' => 'queue', 'iconClass' => 'jds-prompt-input__queue-icon'])
    @endif
</span>
