<?php

namespace Jetcar\Jds\Components\InputOtp;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use InvalidArgumentException;
use Jetcar\Jds\Support\FieldAttributes;

final class InputOtp extends Component
{
    private const INPUT_ATTRIBUTES = [
        'id', 'name', 'form', 'disabled', 'readonly', 'required', 'autofocus', 'autocomplete',
        'inputmode', 'enterkeyhint', 'tabindex', 'spellcheck', 'autocorrect', 'autocapitalize',
        'minlength', 'list', 'title',
    ];

    private string $errorId;
    private string $initialValue;
    private array $characters = [];

    public function __construct(
        public int $maxLength,
        public string $variant = 'primary',
        public ?string $value = null,
        public ?string $defaultValue = null,
        public bool $isDisabled = false,
        public ?bool $isInvalid = null,
        public bool $isReadOnly = false,
        public bool $isRequired = false,
        public bool $autoFocus = false,
        public ?string $pattern = null,
        public string $inputMode = 'numeric',
        public string $textAlign = 'left',
        public ?string $placeholder = null,
        public ?string $inputClass = null,
        public array $validationErrors = [],
    ) {
        if ($maxLength < 1 || $maxLength > 2147483647) {
            throw new InvalidArgumentException('InputOTP requires a positive HTML maxlength.');
        }
        if (! in_array($variant, ['primary', 'secondary'], true)) {
            throw new InvalidArgumentException("Invalid JED input OTP variant: {$variant}.");
        }
        if (! in_array($textAlign, ['left', 'center', 'right'], true)) {
            throw new InvalidArgumentException("Invalid JED input OTP text alignment: {$textAlign}.");
        }

        $this->errorId = 'jds-input-otp-'.Str::uuid().'-error';
        $value = str_replace(["\r", "\n"], '', $value ?? $defaultValue ?? '');
        $length = 0;
        foreach (mb_str_split($value, encoding: 'UTF-8') as $character) {
            // Characters above U+FFFF use two UTF-16 code units in HTML maxlength.
            $length += strlen($character) === 4 ? 2 : 1;
            if ($length > $maxLength) {
                break;
            }
            $this->characters[] = $character;
        }
        $this->initialValue = implode('', $this->characters);
    }

    public function jdsInputOtp(): self
    {
        return $this;
    }

    public function character(int $index): ?string
    {
        return $this->characters[$index] ?? null;
    }

    public function containerAttributes(): ComponentAttributeBag
    {
        return $this->attributes->filter(fn ($value, $name) => ! $this->belongsToInput($name)
            && ! in_array($name, ['maxlength', 'type'], true))
            ->class(['jds-input-otp', 'jds-input-otp--'.$this->variant])
            ->merge([
                'data-slot' => 'input-otp-container',
                'data-jds-input-otp' => '',
                'data-disabled' => $this->disabled() ? 'true' : null,
                'data-invalid' => $this->invalid() ? 'true' : null,
                'data-text-align' => $this->textAlign,
                'translate' => 'no',
            ]);
    }

    public function inputAttributes(): ComponentAttributeBag
    {
        $attributes = $this->attributes->filter(fn ($value, $name) => $this->belongsToInput($name));
        $input = FieldAttributes::normalizeAriaStates($attributes->all());
        $input['disabled'] = $this->disabled();
        $input['readonly'] = $this->isReadOnly || $this->hasAttribute('readonly');
        $input['required'] = $this->isRequired || $this->hasAttribute('required');
        $input['autofocus'] = $this->autoFocus || $this->hasAttribute('autofocus');
        if ($this->isInvalid ?? ($this->validationErrors !== [])) {
            $input['aria-invalid'] = 'true';
        }
        if ($this->validationErrors !== []) {
            $input['aria-describedby'] = FieldAttributes::idReferences(
                $input['aria-describedby'] ?? null,
                $this->errorId,
            );
        }

        return (new ComponentAttributeBag($input))->class(['jds-input-otp__input', $this->inputClass])
            ->merge([
                'type' => 'text',
                'data-slot' => 'input-otp',
                'data-disabled' => $this->disabled() ? 'true' : null,
                'data-invalid' => $this->invalid() ? 'true' : null,
                'maxlength' => $this->maxLength,
                'value' => $this->initialValue,
                'inputmode' => $this->inputMode,
                'autocomplete' => 'one-time-code',
                'autocapitalize' => 'off',
                'spellcheck' => 'false',
                'pattern' => $this->pattern,
                'placeholder' => $this->placeholder,
            ]);
    }

    public function disabled(): bool
    {
        return $this->isDisabled || $this->hasAttribute('disabled');
    }

    public function invalid(): bool
    {
        return ($this->isInvalid ?? ($this->validationErrors !== []))
            || ! in_array($this->attributes->get('aria-invalid'), [null, '', false, 'false'], true);
    }

    public function errorId(): string
    {
        return $this->errorId;
    }

    public function render(): View
    {
        return view('jds::components.input-otp.input-otp');
    }

    private function belongsToInput(string $name): bool
    {
        return in_array($name, self::INPUT_ATTRIBUTES, true)
            || str_starts_with($name, 'aria-') || preg_match('/^on[a-z]/', $name)
            || str_starts_with($name, 'wire:model') || str_starts_with($name, 'x-model');
    }

    private function hasAttribute(string $name): bool
    {
        return ! in_array($this->attributes->get($name), [null, false], true);
    }
}
