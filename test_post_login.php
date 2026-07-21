<?php
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

try {
    // First get the login page to get CSRF token
    $getRequest = Illuminate\Http\Request::create('/login', 'GET');
    $getResponse = $kernel->handle($getRequest);
    
    // Extract CSRF token from the response
    preg_match('/<input[^>]*name="_token"[^>]*value="([^"]*)"/', $getResponse->getContent(), $matches);
    $csrfToken = $matches[1] ?? '';
    
    echo "CSRF Token: " . $csrfToken . "\n";
    
    // Now try to POST login
    $postRequest = Illuminate\Http\Request::create('/login', 'POST', [
        '_token' => $csrfToken,
        'email' => 'admin@whisperhrm.com',
        'password' => 'password',
    ]);
    
    // Share session from GET request
    $postRequest->setLaravelSession($getRequest->session());
    
    $postResponse = $kernel->handle($postRequest);
    echo "POST Status: " . $postResponse->getStatusCode() . "\n";
    
    if ($postResponse->getStatusCode() >= 400) {
        echo "Content: " . substr($postResponse->getContent(), 0, 2000) . "\n";
    } else {
        echo "Redirect to: " . $postResponse->headers->get('Location') . "\n";
    }
    
} catch (\Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
    echo "Trace:\n" . $e->getTraceAsString() . "\n";
}
