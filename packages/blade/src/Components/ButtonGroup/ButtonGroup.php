<?php

namespace Jetcar\Jds\Components\ButtonGroup;

use DOMDocument;
use DOMElement;
use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use InvalidArgumentException;
use Jetcar\Jds\Components\Button\Button;

final class ButtonGroup extends Component
{
    private const MARKER = 'data-jds-button-group-candidate';

    private array $buttons = [];

    public function __construct(
        public string $orientation = 'horizontal',
        public ?string $size = null,
        public ?string $variant = null,
        public bool $fullWidth = false,
        public bool $isDisabled = false,
    ) {
        foreach (['orientation' => ['horizontal', 'vertical'], 'size' => Button::SIZES, 'variant' => Button::VARIANTS] as $prop => $choices) {
            if ($this->{$prop} !== null && ! in_array($this->{$prop}, $choices, true)) {
                throw new InvalidArgumentException("Invalid JDS button group {$prop}: {$this->{$prop}}.");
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

        // Blade context also reaches buttons inside ordinary HTML wrappers.
        // Inspect the rendered children so only direct buttons inherit the defaults.
        $document = new DOMDocument('1.0', 'UTF-8');
        $document->loadHTML(
            '<meta charset="utf-8"><div id="jds-button-group">'.$html.'</div>',
            LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING,
        );
        $direct = [];
        foreach ($document->getElementById('jds-button-group')?->childNodes ?? [] as $child) {
            if ($child instanceof DOMElement && $child->tagName === 'button') {
                $direct[$child->getAttribute(self::MARKER)] = true;
            }
        }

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
