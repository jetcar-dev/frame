<?php

namespace Jetcar\Jds\Components\Avatar;

use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use InvalidArgumentException;
use Jetcar\Jds\Components\AvatarGroup\AvatarGroup;

final class Avatar extends Component
{
    public const COLORS = ['default', 'accent', 'success', 'warning', 'danger'];
    public const SIZES = ['sm', 'md', 'lg'];
    public const VARIANTS = ['default', 'soft'];

    public readonly string $avatarColor;

    private array $fallbackAttributes = [];

    public function __construct(
        private ?string $color = null,
        public ?string $size = null,
        public ?string $variant = null,
    ) {
        foreach ([
            'color' => [$color, self::COLORS],
            'size' => [$size, self::SIZES],
            'variant' => [$variant, self::VARIANTS],
        ] as $property => [$value, $choices]) {
            if ($value !== null && ! in_array($value, $choices, true)) {
                throw new InvalidArgumentException("Invalid JED avatar {$property}: {$value}.");
            }
        }

        $this->avatarColor = $color ?? 'default';
    }

    public function jdsAvatar(): self
    {
        return $this;
    }

    public function registerFallback(ComponentAttributeBag $attributes, string $groupColor): HtmlString
    {
        $marker = 'data-jds-avatar-fallback-candidate="'.Str::uuid().'"';
        $fallback = $attributes->merge(['data-slot' => 'avatar-fallback']);
        $this->fallbackAttributes[$marker] = [
            (string) $fallback->class(['jds-avatar__fallback', "jds-avatar__fallback--{$this->avatarColor}"]),
            (string) $fallback->class(['jds-avatar__fallback', "jds-avatar__fallback--{$groupColor}"]),
        ];

        return new HtmlString($marker);
    }

    public function inheritsColor(): bool
    {
        return $this->color === null;
    }

    public function avatarMarkup(ComponentAttributeBag $attributes, ComponentSlot $slot, ?AvatarGroup $group): HtmlString
    {
        $isCount = $attributes->has('data-jds-avatar-group-count');
        if ($isCount) {
            $attributes = $attributes->except('data-jds-avatar-group-count');
        }

        $local = $this->markup($attributes, $slot, $this->size ?? 'md', $this->variant ?? 'default', 0);
        if ($group === null) {
            return new HtmlString($local);
        }

        $inherited = $this->markup(
            $attributes, $slot, $this->size ?? $group->size, $this->variant ?? $group->variant ?? 'default', 1,
        );

        return $group->registerAvatar($local, $inherited, $isCount);
    }

    private function markup(ComponentAttributeBag $attributes, ComponentSlot $slot, string $size, string $variant, int $fallbackIndex): string
    {
        $attributes = $attributes->class([
            'jds-avatar',
            "jds-avatar--{$size}",
            'jds-avatar--soft' => $variant === 'soft',
        ])->merge(['data-slot' => 'avatar']);
        $content = strtr($slot->toHtml(), array_map(fn (array $fallback) => $fallback[$fallbackIndex], $this->fallbackAttributes));

        return '<span '.$attributes.'>'.$content.'</span>';
    }

    public function render(): View
    {
        return view('jds::components.avatar.avatar');
    }
}
