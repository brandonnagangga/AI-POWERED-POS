<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// Test different queries
$queries = [
    'who are you',
    'hi',
    'what are my sales today',
    'how to increase sales'
];

foreach ($queries as $query) {
    echo "\n=== Query: $query ===\n";
    
    $request = Illuminate\Http\Request::create('/api/ai-chat', 'POST', [], [], [], [
        'CONTENT_TYPE' => 'application/json',
    ], json_encode(['query' => $query]));

    $response = $kernel->handle($request);
    $data = json_decode($response->getContent(), true);
    
    if (isset($data['response'])) {
        echo $data['response'] . "\n";
        echo "Source: " . ($data['source'] ?? 'unknown') . "\n";
    } else {
        echo "Error: " . ($data['message'] ?? 'Unknown error') . "\n";
    }
}
?>
