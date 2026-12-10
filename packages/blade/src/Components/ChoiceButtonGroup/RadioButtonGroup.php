<?php

namespace Jetcar\Jds\Components\ChoiceButtonGroup;

use Jetcar\Jds\Components\RadioGroup\RadioGroup;

final class RadioButtonGroup extends ChoiceButtonGroup
{
    public function __construct(
        ?string $name = null,
        ?string $value = null,
        ?string $defaultValue = null,
        string $layout = 'flex',
        string $variant = 'primary',
        string $orientation = 'vertical',
        bool $isDisabled = false,
        bool $isRequired = false,
        bool $isReadOnly = false,
        ?bool $isInvalid = null,
        array $validationErrors = [],
        ?string $form = null,
    ) {
        parent::__construct(
            new RadioGroup($name, $value, $defaultValue, $variant, $orientation, $isDisabled, $isRequired, $isReadOnly, $isInvalid, $validationErrors, $form),
            $layout,
            'radio',
        );
    }

    public function jdsRadioGroup(): RadioGroup
    {
        return $this->group;
    }
}
