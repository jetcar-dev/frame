<div {{ $attributes->class(['jds-stepper__separator', 'jds-stepper__separator--'.$orientation])->merge(['aria-hidden' => 'true', 'data-slot' => 'stepper-separator', 'data-progress' => $progress]) }}>
    <div class="jds-stepper__separator-track jds-stepper__separator-track--{{ $orientation }}" data-slot="stepper-separator-track" @if($progressValue >= 1) data-complete="true" @endif>
        <div class="jds-stepper__separator-fill jds-stepper__separator-fill--{{ $orientation }}" data-slot="stepper-separator-fill" style="--jds-stepper-separator-progress: {{ $progressValue }}"></div>
    </div>
</div>
