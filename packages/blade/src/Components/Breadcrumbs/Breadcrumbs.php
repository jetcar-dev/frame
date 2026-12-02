<?php

namespace Jetcar\Jds\Components\Breadcrumbs;

use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;

final class Breadcrumbs extends Component
{
    private array $items = [];

    public function __construct(public bool $isDisabled = false) {}

    public function jdsBreadcrumbs(): self
    {
        return $this;
    }

    public function registerItem(
        ComponentAttributeBag $attributes,
        ComponentSlot $content,
        ?string $href,
        bool $isDisabled,
        ?string $linkClass,
    ): HtmlString {
        $marker = '<!--jds-breadcrumb-'.Str::uuid().'-->';
        $this->items[$marker] = compact('attributes', 'content', 'href', 'isDisabled', 'linkClass');

        return new HtmlString($marker);
    }

    public function renderItems(ComponentSlot $content, ?ComponentSlot $separator): HtmlString
    {
        $last = array_key_last($this->items);
        $replacements = [];

        foreach ($this->items as $marker => $item) {
            $replacements[$marker] = view('jds::components.breadcrumbs.entry', $item + [
                'current' => $marker === $last,
                'groupDisabled' => $this->isDisabled,
                'separator' => $separator,
            ])->render();
        }

        return new HtmlString(strtr($content->toHtml(), $replacements));
    }

    public function render(): View
    {
        return view('jds::components.breadcrumbs.breadcrumbs');
    }
}
