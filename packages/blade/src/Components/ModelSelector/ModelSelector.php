<?php

namespace Jetcar\Jds\Components\ModelSelector;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;

final class ModelSelector extends Component
{
    private const LABELS = [
        'trigger' => '모델',
        'title' => '모델',
        'searchPlaceholder' => '모델 검색',
        'emptyTitle' => '일치하는 모델 없음',
        'emptyHint' => '모델 이름이나 제공자를 다시 검색하세요.',
        'effort' => '노력 수준',
        'faster' => '더 빠르게',
        'smarter' => '더 깊게',
        'intelligence' => '추론 능력',
        'speed' => '속도',
        'rating' => ':value / :max',
        'contextWindow' => '컨텍스트 창',
    ];

    public readonly string $reference;
    public readonly array $items;
    public readonly array $copy;
    public readonly ?array $current;
    public readonly ?array $level;

    public function __construct(
        array $models = [],
        ?string $value = null,
        ?string $defaultValue = null,
        ?string $effort = null,
        ?string $defaultEffort = null,
        array $labels = [],
        public ?string $name = null,
        public ?string $effortName = null,
        public ?string $form = null,
        public bool $isDisabled = false,
    ) {
        $this->reference = 'jds-model-selector-'.Str::uuid();
        $this->copy = array_replace(self::LABELS, array_intersect_key($labels, self::LABELS));
        $items = [];
        foreach ($models as $model) {
            $id = trim((string) ($model['id'] ?? ''));
            if ($id === '' || isset($items[$id])) continue;

            $levels = [];
            foreach ($model['efforts'] ?? [] as $entry) {
                $levelId = trim((string) ($entry['id'] ?? ''));
                if ($levelId === '' || isset($levels[$levelId])) continue;
                $levels[$levelId] = [
                    'id' => $levelId,
                    'label' => (string) ($entry['label'] ?? $levelId),
                    'description' => (string) ($entry['description'] ?? ''),
                    'tone' => in_array($entry['tone'] ?? null, ['max', 'ultra'], true) ? $entry['tone'] : null,
                ];
            }

            $name = (string) ($model['name'] ?? $id);
            $items[$id] = [
                'id' => $id,
                'name' => $name,
                'shortName' => (string) ($model['shortName'] ?? $name),
                'provider' => (string) ($model['provider'] ?? ''),
                'icon' => $model['icon'] ?? null,
                'badge' => (string) ($model['badge'] ?? ''),
                'description' => (string) ($model['description'] ?? ''),
                'intelligence' => isset($model['intelligence']) ? max(1, min(5, (int) $model['intelligence'])) : null,
                'speed' => isset($model['speed']) ? max(1, min(5, (int) $model['speed'])) : null,
                'contextWindow' => isset($model['contextWindow']) ? max(0, (int) $model['contextWindow']) : null,
                'isDisabled' => (bool) ($model['isDisabled'] ?? false),
                'efforts' => array_values($levels),
                'defaultEffort' => $levels[$model['defaultEffort'] ?? '']['id'] ?? array_key_first($levels),
            ];
        }
        $this->items = $items;

        $enabled = array_filter($items, fn ($model) => ! $model['isDisabled']);
        $this->current = $enabled[$value ?? $defaultValue ?? ''] ?? (reset($enabled) ?: null);
        $levels = array_column($this->current['efforts'] ?? [], null, 'id');
        $this->level = $levels[$effort ?? $defaultEffort ?? ''] ?? $levels[$this->current['defaultEffort'] ?? ''] ?? null;
    }

    public function jdsModelSelector(): self
    {
        return $this;
    }

    public function groups(): array
    {
        $groups = [];
        foreach ($this->items as $model) {
            $groups[$model['provider']][] = $model;
        }

        return $groups;
    }

    public function metadata(): array
    {
        return array_values(array_map(
            fn ($model) => array_intersect_key($model, array_flip(['id', 'name', 'shortName', 'isDisabled', 'efforts', 'defaultEffort'])),
            $this->items,
        ));
    }

    public function label(): string
    {
        return $this->attributes->get('aria-label') ?? $this->copy['trigger'];
    }

    public function isUnavailable(): bool
    {
        return $this->isDisabled || $this->current === null;
    }

    public function context(int $tokens): string
    {
        if ($tokens >= 1_000_000) return round($tokens / 1_000_000, 1).'M';
        if ($tokens >= 1_000) return round($tokens / 1_000, 1).'K';

        return (string) $tokens;
    }

    public function render(): View
    {
        return view('jds::components.model-selector.model-selector');
    }
}
