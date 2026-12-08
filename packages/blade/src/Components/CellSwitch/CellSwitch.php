<?php

namespace Jetcar\Jds\Components\CellSwitch;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\ComponentAttributeBag;
use InvalidArgumentException;
use Jetcar\Jds\Components\Switch\SwitchField;

final class CellSwitch extends SwitchField
{
    private string $uid;
    private ?string $labelId = null;

    public function __construct(
        string $size = 'md',
        bool $checked = false,
        bool $disabled = false,
        bool $required = false,
        bool $isInvalid = false,
        bool $isReadOnly = false,
        public string $variant = 'default',
        public ?string $label = null,
        public ?string $description = null,
    ) {
        parent::__construct($size, $checked, $disabled, $required, $isInvalid, $isReadOnly);
        if (! in_array($variant, ['default', 'secondary'], true)) {
            throw new InvalidArgumentException('Invalid Frame cell-switch variant: '.$variant);
        }
        $this->uid = 'jds-cell-switch-'.Str::uuid();
    }

    public function jdsCellSwitch(): self
    {
        return $this;
    }

    public function fieldAttributes(ComponentAttributeBag $attributes): ComponentAttributeBag
    {
        return parent::fieldAttributes($attributes)->class(['jds-cell-switch', 'jds-cell-switch--'.$this->variant]);
    }

    public function descriptionId(): ?string
    {
        return $this->description === null || trim($this->description) === ''
            ? null
            : ($this->attributes->get('id') ?: $this->uid).'-description';
    }

    public function cellInputAttributes(): ComponentAttributeBag
    {
        $defaults = ['id' => $this->uid];
        if (! $this->attributes->has('aria-label') && ! $this->attributes->has('aria-labelledby')) {
            $defaults['aria-labelledby'] = $this->labelId;
        }

        return $this->inputAttributes($this->attributes, $this->descriptionId(), null)->merge($defaults);
    }

    public function labelAttributes(ComponentAttributeBag $attributes): ComponentAttributeBag
    {
        $this->labelId = $attributes->get('id', $this->uid.'-label');

        return $attributes->merge(['id' => $this->labelId]);
    }

    public function render(): View
    {
        return view('jds::components.cell-switch.cell-switch');
    }
}
