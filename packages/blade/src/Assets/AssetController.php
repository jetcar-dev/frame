<?php

namespace Jetcar\Jds\Assets;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

final class AssetController
{
    public function __invoke(Request $request, string $path): Response
    {
        if (str_starts_with($path, 'bundle/')) {
            $response = new Response(AssetBundle::content($path), headers: [
                'Content-Type' => str_ends_with($path, '.css') ? 'text/css; charset=utf-8' : 'text/javascript; charset=utf-8',
                'X-Content-Type-Options' => 'nosniff',
            ]);
            $response->setEtag(hash('sha256', $response->getContent()));

            return $this->cache($request, $response);
        }

        $blade = dirname(__DIR__, 2);
        $styles = dirname($blade).'/styles';
        $allowed = ($path === 'blade/index.js')
            || (str_starts_with($path, 'blade/src/Components/') && str_ends_with($path, '.js'))
            || (str_starts_with($path, 'styles/') && in_array(pathinfo($path, PATHINFO_EXTENSION), ['css', 'woff2'], true));

        abort_unless($allowed && ! str_contains($path, '\\') && ! in_array('..', explode('/', $path), true), 404);

        $isStyle = str_starts_with($path, 'styles/');
        $base = realpath($isStyle ? $styles : $blade);
        $file = realpath(($isStyle ? $styles : $blade).'/'.substr($path, $isStyle ? 7 : 6));

        // Resolve symlinks before allowing a file, and never expose PHP or repository files.
        abort_unless($base !== false && $file !== false && is_file($file)
            && str_starts_with($file, $base.DIRECTORY_SEPARATOR), 404);

        $mime = match (pathinfo($file, PATHINFO_EXTENSION)) {
            'css' => 'text/css; charset=utf-8',
            'js' => 'text/javascript; charset=utf-8',
            'woff2' => 'font/woff2',
            default => abort(404),
        };

        $response = new BinaryFileResponse($file, headers: [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
        ]);
        $response->setEtag(hash_file('sha256', $file));
        $response->setLastModified(\DateTimeImmutable::createFromFormat('U', (string) filemtime($file)));

        return $this->cache($request, $response);
    }

    private function cache(Request $request, Response $response): Response
    {
        $version = AssetBundle::version();
        $response->headers->set('Cache-Control', $version !== null && $request->query('v') === $version
            ? 'public, max-age=31536000, immutable'
            : 'public, max-age=0, must-revalidate');
        $response->isNotModified($request);

        return $response;
    }
}
