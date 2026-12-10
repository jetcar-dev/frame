<div style="display:grid; gap:.75rem">
    @foreach (['Ripple', 'Highlight', 'Hold Confirm', 'Progress Feedback'] as $effect)
        <x-jds::pressable-feedback is-disabled class="jds-button jds-button--outline jds-button--md" style="border-radius:calc(var(--jds-radius) + 4px)">
            {{ $effect }}
            @switch($effect)
                @case('Ripple') <x-jds::pressable-feedback.ripple /> @break
                @case('Highlight') <x-jds::pressable-feedback.highlight /> @break
                @case('Hold Confirm') <x-jds::pressable-feedback.hold-confirm>{{ $effect }}</x-jds::pressable-feedback.hold-confirm> @break
                @case('Progress Feedback') <x-jds::pressable-feedback.progress-feedback>{{ $effect }}</x-jds::pressable-feedback.progress-feedback> @break
            @endswitch
        </x-jds::pressable-feedback>
    @endforeach
</div>
