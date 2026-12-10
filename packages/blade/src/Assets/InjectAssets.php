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
        $state = (object) ['used' => false, 'enabled' => true];
        $request->attributes->set(AssetManager::STATE, $state);

        try {
            $response = $next($request);

            if (! $state->used || ! $state->enabled || $request->isMethod('HEAD')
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
            $inserted = false;
            $templateDepth = 0;
            $html = preg_replace_callback(
                '~<!--[\s\S]*?-->|<(script|style|title|textarea)\b(?:[^\x22\x27<>]|\x22[^\x22]*\x22|\x27[^\x27]*\x27)*>[\s\S]*?</\1\s*>|<(?:[^\x22\x27<>]|\x22[^\x22]*\x22|\x27[^\x27]*\x27)*>~i',
                static function (array $match) use (&$inserted, &$templateDepth): string {
                    if (preg_match('~^<template(?:\s|>)~i', $match[0])) {
                        $templateDepth++;
                    } elseif (preg_match('~^</template\s*>~i', $match[0])) {
                        $templateDepth = max(0, $templateDepth - 1);
                    }
                    if (! $inserted && $templateDepth === 0 && preg_match('~^</head\s*>$~i', $match[0])) {
                        $inserted = true;

                        return app(AssetManager::class)->tags()->toHtml()."\n".$match[0];
                    }

                    return $match[0];
                },
                $html,
            );

            if ($inserted && is_string($html)) {
                $response->setContent($html);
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
