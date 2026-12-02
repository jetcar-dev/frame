<?php

namespace Jetcar\Jds\Components\ButtonGroup;

use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use InvalidArgumentException;
use Jetcar\Jds\Components\Button\Button;
use Jetcar\Jds\Support\DirectButtonChildren;

final class ButtonGroup extends Component
{
    private const MARKER = 'data-jds-button-group-candidate';

    private array $buttons = [];

    public function __construct(
        public ?string $orientation = null,
        public ?string $size = null,
        public ?string $variant = null,
        public bool $fullWidth = false,
        public bool $isDisabled = false,
    ) {
        foreach (['orientation' => ['horizontal', 'vertical'], 'size' => Button::SIZES, 'variant' => Button::VARIANTS] as $prop => $choices) {
            if ($this->{$prop} !== null && ! in_array($this->{$prop}, $choices, true)) {
                throw new InvalidArgumentException("Invalid JED button group {$prop}: {$this->{$prop}}.");
            }
        }
    }

    public function jdsButtonGroup(): self
    {
        return $this;
    }

    public function registerButton(ComponentAttributeBag $local, ComponentAttributeBag $inherited): HtmlString
    {
        $local = (string) $local;
        $inherited = (string) $inherited;
        if ($local === $inherited) {
            return new HtmlString($local);
        }

        $key = (string) Str::uuid();
        $marker = self::MARKER.'="'.$key.'"';
        $tag = $local.' '.$marker;
        $this->buttons[$key] = [$tag, $local, $inherited];

        return new HtmlString($tag);
    }

    public function groupContent(ComponentSlot $slot): HtmlString
    {
        $html = $slot->toHtml();
        if ($this->buttons === []) {
            return new HtmlString($html);
        }

        $direct = DirectButtonChildren::markers($html, self::MARKER);

        $replacements = [];
        foreach ($this->buttons as $key => [$tag, $local, $inherited]) {
            $replacements['<button '.$tag.'>'] = '<button '.(isset($direct[$key]) ? $inherited : $local).'>';
        }

        return new HtmlString(strtr($html, $replacements));
    }

    public function render(): View
    {
        return view('jds::components.button-group.button-group');
    }
}
