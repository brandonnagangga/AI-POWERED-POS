<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$request = Illuminate\Http\Request::create('/api/ai-chat', 'POST', [], [], [], [
    'CONTENT_TYPE' => 'application/json',
], json_encode(['query' => 'hello']));

$response = $kernel->handle($request);

echo $response->getContent();
echo "\n";
?>
