<?php

namespace Jetcar\Jds\Components\Separator;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use InvalidArgumentException;

final class Separator extends Component
{
    private const ORIENTATIONS = ['horizontal', 'vertical'];
    private const VARIANTS = ['default', 'secondary', 'tertiary'];
    private const ELEMENT_TYPES = ['hr', 'div', 'span'];

    public function __construct(
        public ?string $orientation = null,
        public string $variant = 'default',
        public bool $isDecorative = false,
        public ?string $elementType = null,
    ) {
        foreach (['orientation' => self::ORIENTATIONS, 'variant' => self::VARIANTS, 'elementType' => self::ELEMENT_TYPES] as $prop => $choices) {
            if ($this->{$prop} !== null && ! in_array($this->{$prop}, $choices, true)) {
                throw new InvalidArgumentException("Invalid JED separator {$prop}: {$this->{$prop}}.");
            }
        }
    }

    public function resolvedOrientation(?string $toolbarOrientation = null): string
    {
        return $this->orientation ?? ($toolbarOrientation === 'horizontal' ? 'vertical' : 'horizontal');
    }

    public function tag(?string $orientation = null): string
    {
        $tag = $this->elementType ?? ($this->isDecorative ? 'div' : 'hr');

        return $tag === 'hr' && ($orientation ?? $this->resolvedOrientation()) === 'vertical' ? 'div' : $tag;
    }

    public function classes(?string $orientation = null): array
    {
        return [
            'jds-separator',
            'jds-separator--'.($orientation ?? $this->resolvedOrientation()),
            "jds-separator--{$this->variant}",
        ];
    }

    public function render(): View
    {
        return view('jds::components.separator.separator');
    }
}
