<li {{ $attributes->class(['jds-stepper__step', 'jds-stepper__step--'.$orientation])->merge(['data-index' => $index, 'data-slot' => 'stepper-step', 'data-status' => $status]) }}>
    <{{ $clickable ? 'button' : 'div' }} class="jds-stepper__step-button jds-stepper__step-button--{{ $orientation }}" data-slot="stepper-step-button" @if($clickable) type="button" data-clickable="true" @endif @if($status === 'active') aria-current="step" @endif>{{ $content }}</{{ $clickable ? 'button' : 'div' }}>
    {{ $separator }}
</li>
