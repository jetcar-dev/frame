<?php

namespace Jetcar\Jds\Components\Overlay;

use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use InvalidArgumentException;

class Modal extends Component
{
    protected const KIND = 'modal';

    private string $prefix;
    private ?string $headingId = null;
    private array $parts = [];
    private ?ComponentAttributeBag $dialogAttributes = null;
    private ?string $placement = null;
    private string $size = 'md';
    private string $scroll = 'inside';

    public function __construct(
        public bool $defaultOpen = false,
        public ?bool $isOpen = null,
        public bool $reduceMotion = false,
    ) {
        $this->prefix = 'jds-'.static::KIND.'-'.Str::uuid();
    }

    public function jdsOverlay(): self
    {
        return $this;
    }

    public function overlayId(): string
    {
        return $this->prefix;
    }

    public function kind(): string
    {
        return static::KIND;
    }

    public function headingId(ComponentAttributeBag $attributes): string
    {
        return $this->headingId = $attributes->get('id') ?: $this->prefix.'-heading';
    }

    public function configure(string $placement, string $size = 'md', string $scroll = 'inside'): void
    {
        $placements = in_array(static::KIND, ['drawer', 'sheet'], true)
            ? ['top', 'left', 'right', 'bottom']
            : ['auto', 'top', 'center', 'bottom'];
        $sizes = ['xs', 'sm', 'md', 'lg', 'cover'];
        if (static::KIND !== 'alert-dialog') $sizes[] = 'full';
        if (! in_array($placement, $placements, true) || ! in_array($size, $sizes, true)
            || ! in_array($scroll, ['inside', 'outside'], true)) {
            throw new InvalidArgumentException('Invalid Frame overlay placement, size or scroll.');
        }

        $this->placement = $placement;
        $this->size = $size;
        $this->scroll = $scroll;
    }

    public function part(string $name, ComponentAttributeBag $attributes, ComponentSlot $content): HtmlString
    {
        if ($name === 'dialog') {
            $this->dialogAttributes = $attributes;
        }
        $marker = '<!--overlay-'.Str::uuid().'-->';
        $this->parts[$marker] = compact('name', 'attributes', 'content');

        return new HtmlString($marker);
    }

    public function renderParts(ComponentSlot $slot): HtmlString
    {
        $html = $slot->toHtml();
        foreach (array_reverse($this->parts, true) as $marker => $part) {
            $html = str_replace($marker, view('jds::components.overlay.part', $part + [
                'kind' => static::KIND,
                'placement' => $this->placement ?? (static::KIND === 'drawer' ? 'bottom' : 'auto'),
                'size' => $this->size,
                'scroll' => $this->scroll,
            ])->render(), $html);
        }

        return new HtmlString($html);
    }

    public function shellAttributes(): ComponentAttributeBag
    {
        $label = $this->dialogAttributes?->get('aria-label');

        return new ComponentAttributeBag([
            'aria-label' => $label,
            'aria-labelledby' => $this->dialogAttributes?->get('aria-labelledby') ?? ($label === null ? $this->headingId : null),
            'aria-describedby' => $this->dialogAttributes?->get('aria-describedby'),
        ]);
    }

    protected function dialogRole(): string
    {
        return $this->dialogAttributes?->get('role') === 'alertdialog' ? 'alertdialog' : 'dialog';
    }

    public function render(): View
    {
        return view('jds::components.overlay.root', ['overlayKind' => static::KIND]);
    }
}
