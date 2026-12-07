@props(['index'])
@aware(['jdsInputOtp' => null])
@php
    $index = filter_var($index ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
    if ($index === false) {
        throw new InvalidArgumentException('An InputOTP slot requires a zero-based integer index.');
    }
    $otp = $jdsInputOtp?->__invoke();
    $character = $otp?->character($index);
@endphp
<div {{ $attributes->except(['data-index'])->class('jds-input-otp__slot')->merge([
    'data-slot' => 'input-otp-slot',
    'data-index' => $index,
    'data-filled' => $character !== null ? 'true' : null,
    'data-disabled' => $otp?->disabled() ? 'true' : null,
    'data-invalid' => $otp?->invalid() ? 'true' : null,
    'aria-hidden' => 'true',
]) }}>
    @if ($character !== null)
        <div class="jds-input-otp__slot-value" data-slot="input-otp-slot-value">{{ $character }}</div>
    @endif
</div>
