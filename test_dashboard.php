<?php
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

try {
    // First login
    $getRequest = Illuminate\Http\Request::create('/login', 'GET');
    $getResponse = $kernel->handle($getRequest);
    
    preg_match('/<input[^>]*name="_token"[^>]*value="([^"]*)"/', $getResponse->getContent(), $matches);
    $csrfToken = $matches[1] ?? '';
    
    $postRequest = Illuminate\Http\Request::create('/login', 'POST', [
        '_token' => $csrfToken,
        'email' => 'admin@whisperhrm.com',
        'password' => 'password',
    ]);
    $postRequest->setLaravelSession($getRequest->session());
    $kernel->handle($postRequest);
    
    // Now try dashboard
    $dashRequest = Illuminate\Http\Request::create('/dashboard', 'GET');
    $dashRequest->setLaravelSession($getRequest->session());
    $dashResponse = $kernel->handle($dashRequest);
    
    echo "Dashboard Status: " . $dashResponse->getStatusCode() . "\n";
    
    if ($dashResponse->getStatusCode() >= 400) {
        echo "Content: " . substr($dashResponse->getContent(), 0, 3000) . "\n";
    } else {
        echo "Dashboard loaded successfully!\n";
    }
    
} catch (\Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
    echo "Trace:\n" . $e->getTraceAsString() . "\n";
}
