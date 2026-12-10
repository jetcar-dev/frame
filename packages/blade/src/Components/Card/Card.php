<?php

namespace Jetcar\Jds\Components\Card;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use InvalidArgumentException;
use Jetcar\Jds\Support\VisualOptions;

final class Card extends Component
{
    private const VARIANTS = ['default', 'secondary', 'tertiary', 'transparent', 'outline'];
    private const ELEMENT_TYPES = ['div', 'article', 'section', 'aside', 'a'];

    public function __construct(
        public string $variant = 'default',
        public string $elementType = 'div',
        public string $size = 'md',
        public ?string $radius = null,
    ) {
        VisualOptions::validate($this->radius, $this->size);
        if (! in_array($this->variant, self::VARIANTS, true)) {
            throw new InvalidArgumentException("Invalid JED card variant: {$this->variant}.");
        }

        if (! in_array($this->elementType, self::ELEMENT_TYPES, true)) {
            throw new InvalidArgumentException("Invalid JED card element type: {$this->elementType}.");
        }
    }

    public function classes(): array
    {
        return ['jds-card', "jds-card--{$this->variant}", "jds-card--{$this->size}", VisualOptions::radiusClass($this->radius)];
    }

    public function render(): View
    {
        return view('jds::components.card.card');
    }
}
