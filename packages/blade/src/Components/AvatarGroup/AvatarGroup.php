<?php

namespace Jetcar\Jds\Components\AvatarGroup;

use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\ComponentSlot;
use InvalidArgumentException;
use Jetcar\Jds\Components\Avatar\Avatar;
use Jetcar\Jds\Support\DirectComponentChildren;

final class AvatarGroup extends Component
{
    private const MARKER = 'data-jds-avatar-group-candidate';

    private array $members = [];
    private bool $membersResolved = false;

    public function __construct(
        public string $size = 'md',
        public ?string $color = null,
        public ?string $variant = null,
        public ?int $max = null,
        public bool $isGrid = false,
        public string $overlap = 'clip',
    ) {
        foreach ([
            'size' => Avatar::SIZES,
            'color' => Avatar::COLORS,
            'variant' => Avatar::VARIANTS,
            'overlap' => ['clip', 'ring'],
        ] as $property => $choices) {
            $value = $this->{$property};
            if ($value !== null && ! in_array($value, $choices, true)) {
                throw new InvalidArgumentException("Invalid Frame avatar group {$property}: {$value}.");
            }
        }
    }

    public function jdsAvatarGroup(): ?self
    {
        return $this->membersResolved ? null : $this;
    }

    public function registerAvatar(string $local, string $inherited, bool $isCount): HtmlString
    {
        // Blade context reaches nested avatars as well, so resolve inheritance after seeing the rendered slot.
        $key = (string) Str::uuid();
        $placeholder = '<span '.self::MARKER.'="'.$key.'"></span>';
        $this->members[$key] = [$placeholder, $local, $inherited, $isCount];

        return new HtmlString($placeholder);
    }

    /** @return array{HtmlString, int} */
    public function groupContent(ComponentSlot $slot): array
    {
        // The auto count is rendered by the group view after resolving its slot.
        $this->membersResolved = true;
        $html = $slot->toHtml();
        if ($this->members === []) {
            return [new HtmlString($html), 0];
        }

        $direct = DirectComponentChildren::markers($html, 'span', self::MARKER);
        $replacements = [];
        foreach ($this->members as [$placeholder, $local]) {
            $replacements[$placeholder] = $local;
        }

        $max = $this->max === null ? PHP_INT_MAX : max(0, $this->max);
        $countMarkup = [];
        $visible = 0;
        $remaining = 0;
        foreach (array_keys($direct) as $key) {
            if (! isset($this->members[$key])) {
                continue;
            }
            [$placeholder, , $inherited, $isCount] = $this->members[$key];
            if ($isCount) {
                $countMarkup[] = $inherited;
                $replacements[$placeholder] = '';
            } elseif ($visible < $max) {
                $visible++;
                $replacements[$placeholder] = $inherited;
            } else {
                $remaining++;
                $replacements[$placeholder] = '';
            }
        }

        return [
            new HtmlString(strtr($html, $replacements).implode('', $countMarkup)),
            $countMarkup === [] ? $remaining : 0,
        ];
    }

    public function render(): View
    {
        return view('jds::components.avatar-group.avatar-group');
    }
}
