<?php

// Integration checks against the installed Laravel renderer, without an external test runner.
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Jetcar\Jds\Assets\AssetManager;
use Jetcar\Jds\JdsServiceProvider;

require __DIR__.'/vendor/autoload.php';

$base = sys_get_temp_dir().'/frame-assets-'.bin2hex(random_bytes(6));
$write = static function (string $path, string $contents) use ($base): void {
    $target = $base.'/'.$path;
    if (! is_dir(dirname($target))) {
        mkdir(dirname($target), 0777, true);
    }
    file_put_contents($target, $contents);
};
$write('bootstrap/providers.php', '<?php return [];');
$write('config/app.php', '<?php return '.var_export([
    'name' => 'Frame assets test', 'env' => 'testing', 'debug' => true,
    'key' => 'base64:'.base64_encode(str_repeat('x', 32)), 'cipher' => 'AES-256-CBC',
], true).';');
$write('config/session.php', '<?php return ["driver" => "array"];');
$write('config/cache.php', '<?php return ["default" => "array", "stores" => ["array" => ["driver" => "array"]]];');
foreach (['bootstrap/cache', 'storage/framework/views', 'storage/logs'] as $directory) {
    if (! is_dir($base.'/'.$directory)) {
        mkdir($base.'/'.$directory, 0777, true);
    }
}
$document = '<!doctype html><html><head><title>Frame test</title></head><body>%s</body></html>';
$button = '<x-jds::button id="save">Save</x-jds::button><x-jds::spinner aria-label="Loading" />';
$write('resources/views/frame.blade.php', sprintf($document, $button));
$write('resources/views/off.blade.php', '@frameAssets(false)'.sprintf($document, $button));
$write('resources/views/off-after.blade.php', sprintf($document, $button).'@frameAssets(false)');
$write('resources/views/plain.blade.php', sprintf($document, '<p>No Frame</p>'));
$write('resources/views/conditional.blade.php', sprintf($document, '@if(false)'.$button.'@endif'));
$write('resources/views/fragment.blade.php', $button);
$write('resources/views/layout.blade.php', sprintf($document, '@yield("content")'));
$write('resources/views/inherited.blade.php', '@extends("layout") @section("content")'.$button.'@endsection');
$write('resources/views/quoted.blade.php', '<!doctype html><html><head><!-- </head> --><script>const x="</head>";</script></head><body>'.$button.'</body></html>');
$write('resources/views/quoted-title.blade.php', '<!doctype html><html><head><title>literal </head> title</title><meta content="literal </head> attribute"><template><span>literal </head></span></template></head><body>'.$button.'</body></html>');
$write('resources/views/raw.blade.php', sprintf($document, '<button class="jds-button">A manually styled button</button>'));
$write('resources/views/static.blade.php', sprintf($document, '<x-jds::card>Static</x-jds::card>'));
$write('resources/views/repeated.blade.php', sprintf($document, '<x-jds::spinner />'.$button.$button));
$write('resources/views/form.blade.php', sprintf($document, '<x-jds::text-field><x-jds::label>Email</x-jds::label><x-jds::input /></x-jds::text-field>'));
$write('resources/views/drawer.blade.php', sprintf($document, '<x-jds::drawer><x-jds::button>Open</x-jds::button></x-jds::drawer>'));

$app = Application::configure(basePath: $base)
    ->withExceptions()
    ->withMiddleware()
    ->withProviders([JdsServiceProvider::class])
    ->withRouting(using: static function (): void {
        $router = app('router');
        $router->middleware('web')->group(static function () use ($router): void {
            foreach (['frame', 'off', 'off-after', 'plain', 'conditional', 'fragment', 'inherited', 'quoted', 'quoted-title', 'raw', 'static', 'repeated', 'form', 'drawer'] as $view) {
                $router->view('/'.$view, $view);
            }
            $router->view('/route-off', 'frame')->withoutMiddleware('frame.assets');
            $router->get('/json', static fn () => response()->json(['html' => view('frame')->render()]));
            $router->get('/stream', static fn () => response()->stream(static fn () => print(view('frame')->render()), 200, ['Content-Type' => 'text/html']));
        });
    })->create();
$kernel = $app->make(Kernel::class);
$checks = 0;
$assert = static function (bool $condition, string $message) use (&$checks): void {
    if (! $condition) {
        throw new RuntimeException($message);
    }
    $checks++;
};
$get = static function (string $uri, array $headers = [], string $method = 'GET') use ($kernel, $assert): \Symfony\Component\HttpFoundation\Response {
    $request = Request::create($uri, $method, server: ['HTTP_HOST' => 'frame.test', ...$headers]);
    $response = $kernel->handle($request);
    $assert(! $request->attributes->has(AssetManager::STATE), 'Frame state escaped the request middleware');

    return $response;
};
$hasAssets = static fn ($response): bool => str_contains((string) $response->getContent(), '/frame/assets/');

foreach (['frame', 'inherited', 'quoted', 'quoted-title'] as $view) {
    $response = $get('/'.$view);
    $assert($response->getStatusCode() === 200, $view.' returned '.$response->getStatusCode());
    $body = $response->getContent();
    $assert(substr_count($body, 'href="/frame/assets/bundle/button,spinner.css') === 1, $view.' must contain exactly one stylesheet');
    $assert(substr_count($body, 'src="/frame/assets/bundle/button.js') === 1, $view.' must contain exactly one script');
    $assert(str_contains($body, 'data-slot="button"'), 'Blade markup was changed');
    if ($view === 'quoted-title') {
        $assert(str_contains($body, '<title>literal </head> title</title>'), 'Title markup was modified');
        $assert(str_contains($body, '<meta content="literal </head> attribute">'), 'Attribute markup was modified');
        $assert(str_contains($body, '<template><span>literal </head></span></template>'), 'Template markup was modified');
    }
}
foreach (['off', 'off-after', 'plain', 'conditional', 'fragment', 'route-off', 'json', 'raw', 'stream'] as $view) {
    $response = $get('/'.$view);
    $assert($response->getStatusCode() === 200, $view.' did not render');
    $assert(! $hasAssets($response), 'Unexpected assets in '.$view);
}
$assert(! $hasAssets($get('/frame', method: 'HEAD')), 'HEAD received a response body');
$response = $get('/frame');
$assert($hasAssets($response), 'A previous disabled request affected the next request');
$assert(! $hasAssets($get('/plain')), 'A previous used request affected a plain page');
$assert(! str_contains(file_get_contents($base.'/resources/views/frame.blade.php'), '/frame/assets/'), 'The Blade source was modified');
$response = $get('/control/frame', ['SCRIPT_NAME' => '/control/index.php', 'PHP_SELF' => '/control/index.php', 'SCRIPT_FILENAME' => $base.'/public/index.php']);
$assert($response->getStatusCode() === 200, 'Subdirectory application failed');
$assert(str_contains($response->getContent(), 'href="/control/frame/assets/bundle/button,spinner.css'), 'Subdirectory asset URL lost its base path');

$body = $get('/static')->getContent();
$assert(str_contains($body, 'bundle/card.css') && ! str_contains($body, '<script'), 'Static card should load only CSS');
$body = $get('/repeated')->getContent();
$assert(substr_count($body, '/bundle/') === 2 && str_contains($body, 'bundle/button,spinner.css'), 'Repeated views must share one canonical bundle');
$body = $get('/form')->getContent();
$assert(str_contains($body, 'bundle/field,input,label,textfield.css') && str_contains($body, 'bundle/input,textfield.js'), 'Text field dependencies missing');
$body = $get('/drawer')->getContent();
$assert(str_contains($body, 'overlay,drawer-drag.js'), 'Drawer must include the shared overlay and drag controllers');
$css = $get('/frame/assets/bundle/button,spinner.css')->getContent();
$assert(str_contains($css, '@layer jds-theme') && str_contains($css, '../styles/fonts/PretendardVariable.woff2'), 'Theme or relative font URL missing');
$assert(str_contains($css, '.jds-button') && str_contains($css, '.jds-spinner') && ! str_contains($css, '@import') && ! str_contains($css, '.jds-calendar'), 'Unexpected stylesheet contents');
$js = $get('/frame/assets/bundle/button.js')->getContent();
$assert($js === file_get_contents(__DIR__.'/../../../packages/blade/src/Components/Button/button.js'), 'Button must load only its own controller');
$assert(! str_contains($get('/frame/assets/bundle/button.js?v=wrong')->headers->get('Cache-Control'), 'immutable'), 'Stale URL cached permanently');

foreach ([
    'bundle/button,spinner.css' => 'text/css',
    'bundle/button.js' => 'text/javascript',
    'styles/index.css' => 'text/css',
    'styles/components/button.css' => 'text/css',
    'styles/fonts/PretendardVariable.woff2' => 'font/woff2',
    'blade/index.js' => 'text/javascript',
    'blade/src/Components/Button/button.js' => 'text/javascript',
] as $path => $type) {
    $response = $get('/frame/assets/'.$path);
    $assert($response->getStatusCode() === 200, 'Missing asset: '.$path);
    $assert(str_starts_with($response->headers->get('Content-Type'), $type), 'Incorrect MIME: '.$path);
    $etag = $response->headers->get('ETag');
    $assert($etag !== null, 'Missing cache validator: '.$path);
    $cached = $get('/frame/assets/'.$path, ['HTTP_IF_NONE_MATCH' => $etag]);
    $assert($cached->getStatusCode() === 304, 'Conditional asset request missed the cache: '.$path);
    $head = $get('/frame/assets/'.$path, method: 'HEAD');
    $assert($head->getStatusCode() === 200, 'HEAD asset failed: '.$path);
}
foreach (['bundle/button,button.js', 'bundle/spinner,button.css', 'bundle/button,unknown.css', 'bundle/unknown.js', 'bundle/../composer.json', 'bundle/button.php', 'blade/composer.json', 'blade/src/JdsServiceProvider.php', 'styles/../blade/composer.json', 'styles/LICENSE', 'styles/missing.css', 'blade/src/Components/CodeBlock/build-code-highlighter.mjs'] as $path) {
    $assert($get('/frame/assets/'.$path)->getStatusCode() === 404, 'Unexpected public file: '.$path);
}
echo "Frame assets: {$checks} integration assertions passed.\n";
echo "Temporary application: {$base}\n";
