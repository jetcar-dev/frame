<?php

namespace Jetcar\Jds\Components\NumberValue;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use InvalidArgumentException;
use NumberFormatter;

final class NumberValue extends Component
{
    private array $options;
    public readonly string $locale;

    public function __construct(
        public int|float $value,
        public string $format = 'decimal',
        public ?string $currency = null,
        public ?string $unit = null,
        public string $notation = 'standard',
        public string $signDisplay = 'auto',
        public ?int $minimumFractionDigits = null,
        public ?int $maximumFractionDigits = null,
        ?string $locale = null,
        public array $formatOptions = [],
        public bool $tabularNums = true,
    ) {
        $this->locale = str_replace('_', '-', $locale ?: (app()->getLocale() ?: 'en-US'));
        $this->options = array_replace(array_filter([
            'style' => $format,
            'currency' => $currency,
            'unit' => $unit,
            'notation' => $notation,
            'signDisplay' => $signDisplay,
            'minimumFractionDigits' => $minimumFractionDigits,
            'maximumFractionDigits' => $maximumFractionDigits,
        ], fn ($value) => $value !== null), $formatOptions);

        if (! is_finite($value)
            || ! in_array($this->options['style'], ['decimal', 'currency', 'percent', 'unit'], true)
            || ($this->options['style'] === 'currency' && ! preg_match('/^[A-Za-z]{3}$/D', $this->options['currency'] ?? ''))
            || ($this->options['style'] === 'unit' && empty($this->options['unit']))) {
            throw new InvalidArgumentException('Frame Number Value requires a finite value and valid format options.');
        }
    }

    public function rawValue(): string
    {
        return json_encode($this->value, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION);
    }

    public function encodedOptions(): string
    {
        return json_encode($this->options, JSON_THROW_ON_ERROR);
    }

    public function formattedValue(): string
    {
        $options = $this->options;
        $value = $this->value;
        $sign = $options['signDisplay'] ?? 'auto';
        $value = $sign === 'never' ? abs($value) : $value;
        $compact = '';
        if (($options['notation'] ?? '') === 'compact') {
            foreach ([1_000_000_000_000 => 'T', 1_000_000_000 => 'B', 1_000_000 => 'M', 1_000 => 'K'] as $divisor => $label) {
                if (abs($value) * ($options['style'] === 'percent' ? 100 : 1) >= $divisor) {
                    $value /= $divisor;
                    $compact = $label;
                    break;
                }
            }
        }

        if (class_exists(NumberFormatter::class)) {
            $style = match ($options['style']) {
                'currency' => ($options['currencySign'] ?? null) === 'accounting' ? NumberFormatter::CURRENCY_ACCOUNTING : NumberFormatter::CURRENCY,
                'percent' => NumberFormatter::PERCENT,
                default => ($options['notation'] ?? '') === 'scientific' ? NumberFormatter::SCIENTIFIC : NumberFormatter::DECIMAL,
            };
            try {
                $formatter = new NumberFormatter($this->locale, $style);
                if ($options['style'] === 'currency') {
                    $formatter->setTextAttribute(NumberFormatter::CURRENCY_CODE, strtoupper($options['currency']));
                    if (($options['currencyDisplay'] ?? null) === 'code') {
                        $formatter->setSymbol(NumberFormatter::CURRENCY_SYMBOL, strtoupper($options['currency']));
                    }
                }
                $min = $this->digits('minimumFractionDigits', $compact === '' ? $formatter->getAttribute(NumberFormatter::MIN_FRACTION_DIGITS) : 0);
                $max = $this->digits('maximumFractionDigits', $compact === '' ? $formatter->getAttribute(NumberFormatter::MAX_FRACTION_DIGITS) : 1);
                $formatter->setAttribute(NumberFormatter::MIN_FRACTION_DIGITS, isset($options['minimumFractionDigits']) ? $min : min($min, $max));
                $formatter->setAttribute(NumberFormatter::MAX_FRACTION_DIGITS, isset($options['maximumFractionDigits']) ? $max : max($min, $max));
                $formatter->setAttribute(NumberFormatter::ROUNDING_MODE, NumberFormatter::ROUND_HALFUP);
                if (isset($options['useGrouping'])) {
                    $formatter->setAttribute(NumberFormatter::GROUPING_USED, $options['useGrouping'] !== false);
                }
                if (($result = $formatter->format($value)) !== false) {
                    return $this->signAndUnit($result, $value, $compact);
                }
            } catch (\IntlException|\ValueError) {
                // A plain-text number still works if the server's ICU lacks this locale.
            }
        }

        if ($options['style'] === 'percent') {
            $value *= 100;
        }
        $minimum = $this->digits('minimumFractionDigits', 0);
        $maximum = max($minimum, $this->digits('maximumFractionDigits', $compact === '' ? 3 : 1));
        $result = number_format($value, $maximum, '.', ($options['useGrouping'] ?? true) === false ? '' : ',');
        if ($maximum > $minimum) {
            [$integer, $fraction] = explode('.', $result, 2);
            $fraction = str_pad(rtrim($fraction, '0'), $minimum, '0');
            $result = $integer.($fraction === '' ? '' : '.'.$fraction);
        }
        if ($options['style'] === 'currency') {
            $result .= ' '.strtoupper($options['currency']);
        } elseif ($options['style'] === 'percent') {
            $result .= '%';
        }

        return $this->signAndUnit($result, $value, $compact);
    }

    private function digits(string $key, int $fallback): int
    {
        return max(0, min(20, (int) ($this->options[$key] ?? $fallback)));
    }

    private function signAndUnit(string $result, int|float $value, string $compact): string
    {
        $sign = $this->options['signDisplay'] ?? 'auto';
        if (($sign === 'always' && $value >= 0 && ! str_starts_with($result, '-')) || ($sign === 'exceptZero' && $value > 0)) {
            $result = '+'.$result;
        }

        return $result.$compact.($this->options['style'] === 'unit' ? ' '.$this->options['unit'] : '');
    }

    public function render(): View
    {
        return view('jds::components.number-value.number-value');
    }
}
