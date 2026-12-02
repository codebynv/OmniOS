<?php
/**
 * OmniOS CORS Configuration Module
 * 
 * Provides strict origin allowlist for CORS preflight and response headers.
 * Never reflects arbitrary origins. Handles OPTIONS preflight consistently.
 */

// Load allowed origins from environment variable
function getCorsAllowedOrigins(): array {
    $env = getenv('CORS_ALLOWED_ORIGINS');
    if ($env !== false && trim($env) !== '') {
        return array_values(array_filter(
            array_map('trim', explode(',', $env)),
            static fn(string $origin): bool => $origin !== ''
        ));
    }
    // Development defaults - only used when env var not set
    return [
        'http://localhost:5173',
        'http://127.0.0.1:5173',
    ];
}

// Check if origin is allowed
function isOriginAllowed(string $origin): bool {
    $allowed = getCorsAllowedOrigins();
    return in_array($origin, $allowed, true);
}

// Handle CORS preflight OPTIONS request
function handleCorsPreflight(): void {
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    
    if ($origin !== '' && isOriginAllowed($origin)) {
        header("Access-Control-Allow-Origin: $origin");
        header('Access-Control-Allow-Credentials: true');
        header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-CSRF-Token');
        header('Access-Control-Max-Age: 86400');
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit;
    }
}

// Apply CORS headers for actual responses
function applyCorsHeaders(): void {
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    
    if ($origin !== '' && isOriginAllowed($origin)) {
        header("Access-Control-Allow-Origin: $origin");
        header('Access-Control-Allow-Credentials: true');
    }
}