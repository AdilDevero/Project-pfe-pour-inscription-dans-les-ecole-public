<?php

use Illuminate\Http\Request;
use App\Http\Controllers\ChatController;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';

// Bootstrap Laravel framework
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

$testQueries = [
    'bonjour',
    'comment se faire une inscription ?',
    'je veux voir mes notes',
    'comment justifier mon absence ?',
    'demander une attestation de scolarité',
    'planning des cours',
    'something random'
];

$controller = new ChatController();

foreach ($testQueries as $query) {
    // Simulate request
    $request = Request::create('/chat', 'POST', ['message' => $query]);
    // Bind request to container
    $app->instance('request', $request);

    try {
        $response = $controller->handle($request);
        $data = json_decode($response->getContent(), true);
        echo "QUERY: \"$query\"\n";
        echo "REPLY: " . $data['reply'] . "\n";
        echo "SOURCE: " . $data['source'] . "\n";
        echo "----------------------------------------\n";
    } catch (\Exception $e) {
        echo "ERROR: " . $e->getMessage() . "\n";
    }
}
