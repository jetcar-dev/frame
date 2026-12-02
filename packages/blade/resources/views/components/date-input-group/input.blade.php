@aware(['jdsSegmentedField' => null])
<div {{ $jdsSegmentedField()->inputAttributes($attributes) }}>
    @if ($slot->isEmpty())
        @include('jds::components.date-input-group.segment', [
            'attributes' => new \Illuminate\View\ComponentAttributeBag,
            'dateBoundary' => $attributes->get('slot'),
        ])
    @else
        {{ $slot }}
    @endif
</div>
