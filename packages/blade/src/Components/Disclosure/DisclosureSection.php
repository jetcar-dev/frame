<?php

namespace Jetcar\Jds\Components\Disclosure;

use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;

abstract class DisclosureSection extends Component
{
    protected const SLOT_PREFIX = 'disclosure';
    protected const PANEL_PART = 'content';
    public readonly string $key;

    private string $trigger;

    private string $panel;

    private string $reference;

    public function __construct(
        public string|int|null $id = null,
        public bool $isDisabled = false,
        public bool $defaultExpanded = false,
        public ?bool $isExpanded = null,
        ?string $triggerId = null,
        ?string $panelId = null,
    ) {
        $this->reference = 'jds-'.static::SLOT_PREFIX.'-'.Str::uuid();
        $this->key = (string) ($id ?? $this->reference);
        $this->trigger = $triggerId ?: $this->key.'-trigger';
        $this->panel = $panelId ?: $this->key.'-panel';
    }

    public function expanded(): bool
    {
        return $this->isExpanded ?? $this->defaultExpanded;
    }

    public function triggerAttributes(ComponentAttributeBag $attributes, bool $expanded, bool $disabled = false, bool $styled = false): ComponentAttributeBag
    {
        $this->trigger = $attributes->get('id') ?: $this->trigger;

        $disabled = $disabled || $this->isDisabled || $attributes->get('disabled');

        return $attributes->except(['disabled', 'data-disabled'])->class(['jds-'.static::SLOT_PREFIX.'__trigger' => ! $styled])->merge([
            'id' => $this->trigger,
            'type' => 'button',
            'data-slot' => static::SLOT_PREFIX.'-trigger',
            'aria-expanded' => $expanded ? 'true' : 'false',
            'aria-controls' => $this->reference.'-panel-ref',
            'disabled' => $disabled,
            'data-disabled' => $disabled ? 'true' : null,
        ]);
    }
    public function panelAttributes(ComponentAttributeBag $attributes, bool $expanded): ComponentAttributeBag
    {
        $this->panel = $attributes->get('id') ?: $this->panel;
        return $attributes->class('jds-'.static::SLOT_PREFIX.'__'.static::PANEL_PART)->merge([
            'id' => $this->panel,
            'data-slot' => static::SLOT_PREFIX.'-'.static::PANEL_PART,
            'data-expanded' => $expanded ? 'true' : null,
            'role' => 'group',
            'aria-labelledby' => $this->reference.'-trigger-ref',
            'aria-hidden' => $expanded ? 'false' : 'true',
            'hidden' => ! $expanded,
            'inert' => ! $expanded,
        ]);
    }

    public function itemContent(ComponentSlot $slot): HtmlString
    {
        return new HtmlString(strtr($slot->toHtml(), [
            $this->reference.'-panel-ref' => e($this->panel),
            $this->reference.'-trigger-ref' => e($this->trigger),
        ]));
    }

}
