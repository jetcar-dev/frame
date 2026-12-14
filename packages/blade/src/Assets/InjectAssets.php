<?php

namespace Jetcar\Jds\Assets;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class InjectAssets
{
    public function handle(Request $request, Closure $next): Response
    {
        // State belongs to this request, including in long-lived Laravel workers.
        $previous = $request->attributes->get(AssetManager::STATE);
        $state = (object) ['components' => [], 'enabled' => true];
        $request->attributes->set(AssetManager::STATE, $state);

        try {
            $response = $next($request);

            if (! $state->components || ! $state->enabled || $request->isMethod('HEAD')
                || $response instanceof StreamedResponse || $response instanceof BinaryFileResponse
                || ! str_starts_with(strtolower($response->headers->get('Content-Type', '')), 'text/html')
                || $response->getStatusCode() === 204 || $response->isRedirection()) {
                return $response;
            }

            $html = $response->getContent();
            if (! is_string($html) || $html === '') {
                return $response;
            }

            // Tokenize whole tags and raw text, so quoted markup cannot become an insertion point.
            // Shared views such as Select and Calendar can render different BEM blocks.
            // Include nested markup and template contents, but ignore scripts and comments.
            $headEnd = null;
            $templateDepth = 0;
            $cursor = 0;
            $pattern = '~<!--[\s\S]*?-->|<(script|style|title|textarea)\b(?:[^\x22\x27<>]|\x22[^\x22]*\x22|\x27[^\x27]*\x27)*>[\s\S]*?</\1\s*>|<(?:[^\x22\x27<>]|\x22[^\x22]*\x22|\x27[^\x27]*\x27)*>~i';
            while (preg_match($pattern, $html, $match, PREG_OFFSET_CAPTURE, $cursor)) {
                [$tag, $offset] = $match[0];
                $cursor = $offset + strlen($tag);
                if (isset($match[1]) || str_starts_with($tag, '<!--')) {
                    continue;
                }
                if ($headEnd === null) {
                    if (preg_match('~^<template(?:\s|>)~i', $tag)) {
                        $templateDepth++;
                    } elseif (preg_match('~^</template\s*>~i', $tag)) {
                        $templateDepth = max(0, $templateDepth - 1);
                    } elseif ($templateDepth === 0 && preg_match('~^</head\s*>$~i', $tag)) {
                        $headEnd = $offset;
                    }
                }
                if (! str_contains($tag, 'jds-')) {
                    continue;
                }
                if (preg_match('~\sclass=(["\x27])(.*?)\1~s', $tag, $classes)) {
                    preg_match_all('~(?:^|\s)jds-([a-z0-9]+(?:-[a-z0-9]+)*)~', $classes[2], $blocks);
                    foreach ($blocks[1] as $name) {
                        $state->components[$name] = true;
                    }
                }
                if (preg_match('~\sdata-jds-overlay=["\x27]([a-z-]+)~', $tag, $overlay)) {
                    $state->components[$overlay[1]] = true;
                }
            }

            if ($headEnd !== null) {
                $tags = app(AssetManager::class)->tags()->toHtml();
                $response->setContent(substr_replace($html, $tags."\n", $headEnd, 0));
                // The response body changed; downstream middleware may calculate fresh validators.
                $response->headers->remove('Content-Length');
                $response->headers->remove('ETag');
            }

            return $response;
        } finally {
            if ($previous === null) {
                $request->attributes->remove(AssetManager::STATE);
            } else {
                $request->attributes->set(AssetManager::STATE, $previous);
            }
        }
    }
}
