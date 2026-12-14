<?php

namespace Jetcar\Jds\Assets;

use Composer\InstalledVersions;

/**
 * Keep the package entry points as the allowlist and the source of cascade/module order.
 * The URL describes a selection, never a filesystem path or a server-side cache file.
 */
final class AssetBundle
{
    private const ROOT = __DIR__.'/../../..';

    // Shared styles, controllers and elements created by JS rather than a Blade view.
    private const DEPENDENCIES = [
        'accordion' => ['disclosure'],
        'autocomplete' => ['select'],
        'calendar' => ['button', 'calendar-year-picker'],
        'cartesian-chart' => ['chart', 'chart-tooltip'],
        'cell-select' => ['select'],
        'cell-slider' => ['slider'],
        'cell-switch' => ['switch'],
        'chat-source' => ['disclosure'],
        'close-button' => ['button'],
        'code-block' => ['code-highlighter'],
        'combo-box' => ['select'],
        'context-menu' => ['dropdown'],
        'date-field' => ['date-input-group'],
        'date-picker' => ['date-input-group', 'button'],
        'date-range-picker' => ['date-picker'],
        'disclosure-group' => ['disclosure'],
        'drawer' => ['overlay', 'drawer-drag'],
        'drop-zone' => ['button', 'progress-bar'],
        'floating-toc' => ['anchored-preview'],
        'hover-card' => ['anchored-preview'],
        'inline-select' => ['select'],
        'input' => ['field'],
        'input-group' => ['input'],
        'markdown' => ['markdown-engine', 'code-block'],
        'pagination' => ['button'],
        'pie-chart' => ['polar-chart'],
        'polar-chart' => ['chart', 'chart-tooltip'],
        'prompt-input' => ['token-input', 'queue'],
        'radar-chart' => ['polar-chart'],
        'radial-chart' => ['polar-chart'],
        'radio' => ['radio-group'],
        'range-calendar' => ['calendar'],
        'reasoning' => ['chain-of-thought'],
        'search-field' => ['textfield'],
        'sheet' => ['overlay'],
        'tabs' => ['button'],
        'tag' => ['tag-group'],
        'textarea' => ['field'],
        'time-field' => ['date-input-group'],
        'toast' => ['button'],
    ];

    private static array $entries = [];

    public static function version(): ?string
    {
        // A Composer release has a stable commit ID. A local path install must revalidate.
        if (! InstalledVersions::isInstalled('jetcar/frame')
            || ! preg_match('/^v?\d+\.\d+\.\d+$/D', InstalledVersions::getPrettyVersion('jetcar/frame') ?? '')) {
            return null;
        }

        return InstalledVersions::getReference('jetcar/frame');
    }

    /** @return array<string, array{string, ?string}> */
    private static function entries(string $type): array
    {
        if (isset(self::$entries[$type])) {
            return self::$entries[$type];
        }

        $entries = [];
        if ($type === 'css') {
            $source = file_get_contents(self::ROOT.'/styles/index.css');
            preg_match_all('~@import url\("\./([\w/-]+)\.css"\) layer\(([\w-]+)\);~', $source, $matches, PREG_SET_ORDER);
            foreach ($matches as [, $path, $layer]) {
                $name = str_starts_with($path, 'components/') ? basename($path) : $path;
                $entries[$name] = [self::ROOT.'/styles/'.$path.'.css', $layer];
            }
        } else {
            $source = file_get_contents(self::ROOT.'/blade/index.js');
            preg_match_all("~^import '\./(src/Components/[\w/-]+)\.js';~m", $source, $matches);
            foreach ($matches[1] as $path) {
                $entries[basename($path)] = [self::ROOT.'/blade/'.$path.'.js', null];
            }
        }

        return self::$entries[$type] = $entries;
    }

    /** @param array<string, true> $components */
    public static function paths(array $components): array
    {
        $pending = array_keys($components);
        while ($pending) {
            foreach (self::DEPENDENCIES[array_pop($pending)] ?? [] as $dependency) {
                if (! isset($components[$dependency])) {
                    $components[$dependency] = true;
                    $pending[] = $dependency;
                }
            }
        }

        $paths = [];
        foreach (['css', 'js'] as $type) {
            $names = array_keys(array_intersect_key(self::entries($type), $components));
            if ($names || $type === 'css') {
                $paths[$type] = 'bundle/'.(implode(',', $names) ?: 'base').'.'.$type;
            }
        }

        return $paths;
    }

    public static function content(string $path): string
    {
        abort_unless(strlen($path) <= 2048 && preg_match('~^bundle/([a-z0-9,-]+)\.(css|js)$~D', $path, $match), 404);
        [, $list, $type] = $match;
        $entries = self::entries($type);
        $selected = array_intersect_key($entries, array_flip(explode(',', $list)));
        // Only one canonical URL per combination. Reject unknown, repeated or reordered names.
        abort_unless(($type === 'css' && $list === 'base') || implode(',', array_keys($selected)) === $list, 404);

        if ($type === 'js') {
            $modules = [];
            foreach ($selected as [$file]) {
                $modules[] = file_get_contents($file);
            }

            return implode("\n;\n", $modules);
        }

        $css = "@layer jds-theme, jds-base, jds-components;\n";
        foreach ($entries as $name => [$file, $layer]) {
            if (! str_contains($name, '/') && ! isset($selected[$name])) {
                continue;
            }
            $content = file_get_contents($file);
            if ($name === 'fonts/pretendard') {
                $font = '../styles/fonts/PretendardVariable.woff2';
                if ($version = self::version()) {
                    $font .= '?v='.$version;
                }
                $content = str_replace('./PretendardVariable.woff2', $font, $content);
            }
            $css .= "@layer $layer {\n".$content."\n}\n";
        }

        return $css;
    }
}
