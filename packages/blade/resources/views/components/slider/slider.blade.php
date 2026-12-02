<div {{ $attributes->class('jds-slider')->merge([
    'role' => 'group',
    'data-slot' => 'slider',
    'data-orientation' => $orientation,
    'data-disabled' => $isDisabled ? 'true' : null,
    'aria-disabled' => $isDisabled ? 'true' : null,
    'aria-labelledby' => $attributes->has('aria-label') ? null : $labelId(),
    'data-min' => $minValue,
    'data-max' => $maxValue,
    'data-step' => $step,
    'data-locale' => $locale,
    'data-format-options' => json_encode((object) $formatOptions, JSON_THROW_ON_ERROR),
    'data-controlled' => $value !== null ? 'true' : null,
]) }}>{{ $slot }}</div>
