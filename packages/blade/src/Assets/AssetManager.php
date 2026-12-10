<?php

namespace Jetcar\Jds\Assets;

use Illuminate\Http\Request;
use Illuminate\Support\HtmlString;

final class AssetManager
{
    public const STATE = '_frame.assets';

    public function used(): void
    {
        $state = $this->state();
        if ($state !== null) {
            $state->used = true;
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
        $css = e($base.route('frame.assets', ['path' => 'styles/index.css'], false));
        $js = e($base.route('frame.assets', ['path' => 'blade/index.js'], false));

        return new HtmlString('<link rel="stylesheet" href="'.$css.'">'."\n".
            '<script type="module" src="'.$js.'"></script>');
    }

    private function state(): ?object
    {
        if (! app()->bound('request') || ! app('request') instanceof Request) {
            return null;
        }

        return app('request')->attributes->get(self::STATE);
    }
}
