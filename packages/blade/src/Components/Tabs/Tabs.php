<?php

namespace Jetcar\Jds\Components\Tabs;

use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use InvalidArgumentException;

final class Tabs extends Component
{
    private string $prefix;
    private array $parts = [];

    public function __construct(
        public string $variant = 'primary',
        public string $orientation = 'horizontal',
        public string $align = 'center',
        public string|int|null $defaultSelectedKey = null,
        public string|int|null $selectedKey = null,
        public string $keyboardActivation = 'automatic',
        public bool $isDisabled = false,
        public array $disabledKeys = [],
    ) {
        foreach ([
            [$variant, ['primary', 'secondary']],
            [$orientation, ['horizontal', 'vertical']],
            [$align, ['start', 'center', 'end']],
            [$keyboardActivation, ['automatic', 'manual']],
        ] as [$value, $allowed]) {
            if (! in_array($value, $allowed, true)) {
                throw new InvalidArgumentException("Invalid Frame tabs option: {$value}.");
            }
        }
        $this->prefix = 'jds-tabs-'.Str::uuid();
    }

    public function jdsTabs(): self
    {
        return $this;
    }

    public function part(string $kind, string|int $key, ComponentAttributeBag $attributes, ComponentSlot $content, bool $disabled = false): HtmlString
    {
        $key = (string) $key;
        $marker = '<!--tabs-'.Str::uuid().'-->';
        $disabled = $disabled || $this->isDisabled || in_array($key, array_map('strval', $this->disabledKeys), true);
        $this->parts[$marker] = compact('kind', 'key', 'attributes', 'content', 'disabled');

        return new HtmlString($marker);
    }

    public function renderParts(ComponentSlot $slot): HtmlString
    {
        $tabs = $panels = [];
        foreach ($this->parts as $part) {
            $key = $part['key'];
            $id = $part['attributes']->get('id') ?: $this->prefix.'-'.$part['kind'].'-'.substr(hash('sha256', $key), 0, 16);
            if ($part['kind'] === 'tab') {
                $tabs[$key] = ['id' => $id, 'disabled' => $part['disabled']];
            } else {
                $panels[$key] = $id;
            }
        }

        $firstEnabled = null;
        foreach ($tabs as $key => $tab) {
            if (! $tab['disabled']) {
                $firstEnabled = (string) $key;
                break;
            }
        }
        $key = $this->selectedKey ?? $this->defaultSelectedKey;
        $selected = $key !== null ? (string) $key : null;
        $enabledSelection = $selected !== null && isset($tabs[$selected]) && ! $tabs[$selected]['disabled'];
        if ($this->selectedKey === null && ! $enabledSelection) {
            $selected = $firstEnabled;
        }
        $tabStop = $enabledSelection ? $selected : $firstEnabled;

        $replacements = [];
        foreach ($this->parts as $marker => $part) {
            $key = $part['key'];
            $replacements[$marker] = view('jds::components.tabs.entry', $part + [
                'selected' => $key === $selected,
                'tabStop' => $key === $tabStop,
                'tabId' => $tabs[$key]['id'] ?? null,
                'panelId' => $panels[$key] ?? null,
                'orientation' => $this->orientation,
            ])->render();
        }

        return new HtmlString(strtr($slot->toHtml(), $replacements));
    }

    public function render(): View
    {
        return view('jds::components.tabs.tabs');
    }
}
