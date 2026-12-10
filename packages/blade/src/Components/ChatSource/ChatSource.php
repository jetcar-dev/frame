<?php

namespace Jetcar\Jds\Components\ChatSource;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use InvalidArgumentException;

final class ChatSource extends Component
{
    public readonly ?string $href;

    public readonly string $sourceType;

    public readonly string $domain;

    public readonly bool $enablePreview;

    public function __construct(
        ?string $href = null,
        public ?string $title = null,
        public ?string $description = null,
        public ?string $faviconUrl = null,
        ?string $sourceType = null,
        ?bool $enablePreview = null,
    ) {
        if ($sourceType !== null && ! in_array($sourceType, ['url', 'document'], true)) {
            throw new InvalidArgumentException("Invalid JDS chat source type: {$sourceType}.");
        }

        $this->href = self::webHref($href);
        $this->sourceType = $sourceType ?? ($this->href !== null ? 'url' : 'document');
        $host = $this->href !== null ? parse_url($this->href, PHP_URL_HOST) : null;
        $this->domain = $host
            ? preg_replace('/^www\./i', '', $host)
            : ($this->href ? (Str::afterLast($this->href, '/') ?: $this->href) : '');
        $this->enablePreview = $this->sourceType === 'url' && $this->href !== null
            && ($enablePreview ?? (filled($title) || filled($description)));
    }

    public static function webHref(?string $href): ?string
    {
        $href = trim($href ?? '');
        if ($href === '') {
            return null;
        }

        $probe = preg_replace('/[\x00-\x20]/', '', $href);
        if (preg_match('/^([a-z][a-z0-9+.-]*):/i', $probe, $scheme)
            && ! in_array(strtolower($scheme[1]), ['http', 'https'], true)) {
            return null;
        }

        return $href;
    }

    public function jdsChatSource(): self
    {
        return $this;
    }

    public function label(): string
    {
        return $this->title ?? ($this->domain !== '' ? $this->domain : '출처');
    }

    public function render(): View
    {
        return view('jds::components.chat-source.chat-source');
    }
}
