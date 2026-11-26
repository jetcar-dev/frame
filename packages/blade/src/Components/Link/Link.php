<?php

namespace Jetcar\Jds\Components\Link;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use Jetcar\Jds\Support\FieldAttributes;

final class Link extends Component
{
    public function __construct(
        public ?string $href = null,
        public bool $isDisabled = false,
    ) {}

    public function tag(): string
    {
        return $this->href !== null && $this->href !== '' && ! $this->disabled() ? 'a' : 'span';
    }

    public function linkAttributes(): ComponentAttributeBag
    {
        $attributes = FieldAttributes::normalizeAriaStates($this->attributes->all());
        $current = $attributes['aria-current'] ?? null;
        if (is_bool($current)) {
            $attributes['aria-current'] = $current ? 'true' : 'false';
        }

        if ($this->tag() === 'a') {
            $attributes['href'] = $this->href;
            if (($attributes['download'] ?? null) === true) {
                $attributes['download'] = '';
            }
        } else {
            unset($attributes['target'], $attributes['rel'], $attributes['download'], $attributes['ping'], $attributes['referrerpolicy']);
        }

        if ($this->disabled()) {
            $attributes = array_filter($attributes, static fn (string $name): bool => ! str_starts_with(strtolower($name), 'on'), ARRAY_FILTER_USE_KEY);
            unset($attributes['tabindex'], $attributes['autoFocus'], $attributes['autofocus']);
            $attributes['role'] = 'link';
            $attributes['aria-disabled'] = 'true';
            $attributes['data-disabled'] = 'true';
        }

        return (new ComponentAttributeBag($attributes))->class('jds-link')->merge([
            'data-slot' => 'link',
            'data-current' => in_array($current, [null, false, '', 'false'], true) ? null : 'true',
        ]);
    }

    public function render(): View
    {
        return view('jds::components.link.link');
    }

    private function disabled(): bool
    {
        return $this->isDisabled || in_array($this->attributes->get('aria-disabled'), [true, 'true'], true);
    }
}
