<?php

namespace Jetcar\Jds\Assets;

use Illuminate\Http\Request;
use Illuminate\Support\HtmlString;

final class AssetManager
{
    public const STATE = '_frame.assets';

    public function used(string $view): void
    {
        $state = $this->state();
        if ($state !== null) {
            $name = explode('.', $view, 3)[1] ?? $view;
            $state->components[$name] = true;
        }
    }

    public function enable(bool $enabled): void
    {
        $state = $this->state();
        if ($state !== null) {
            $state->enabled = $enabled;
        }
    }

    public function tags(): HtmlString
    {
        $base = app('request')->getBaseUrl();
        $version = AssetBundle::version();
        $tags = [];
        foreach (AssetBundle::paths($this->state()?->components ?? []) as $type => $path) {
            $url = e($base.route('frame.assets', ['path' => $path, 'v' => $version], false));
            $tags[] = $type === 'css'
                ? '<link rel="stylesheet" href="'.$url.'">'
                : '<script type="module" src="'.$url.'"></script>';
        }

        return new HtmlString(implode("\n", $tags));
    }

    private function state(): ?object
    {
        if (! app()->bound('request') || ! app('request') instanceof Request) {
            return null;
        }

        return app('request')->attributes->get(self::STATE);
    }
}
