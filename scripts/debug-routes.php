<?php

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$urls = [
    'http://cbrhomeloan.canberragroup.test:8000/',
    'http://canberragroup.test:8000/homeloan',
    'http://canberraaccount.canberragroup.test:8000/',
];

foreach ($urls as $url) {
    $request = Illuminate\Http\Request::create($url, 'GET');
    echo $url.PHP_EOL;
    echo '  host: '.$request->getHost().PHP_EOL;

    try {
        $route = $app->make('router')->getRoutes()->match($request);
        echo '  route: '.$route->getName().PHP_EOL;
        echo '  domain: '.($route->getDomain() ?? 'none').PHP_EOL;
    } catch (Throwable $e) {
        echo '  error: '.$e->getMessage().PHP_EOL;
    }

    echo PHP_EOL;
}
