<?php
/**
 * OmniOS CSRF Protection Module
 * 
 * Provides CSRF token generation, validation, and delivery for session-based authentication.
 * Uses double-submit cookie pattern with custom header for SPA compatibility.
 */

// Initialize CSRF token in session
function initCsrfToken(): void {
    if (session_status() === PHP_SESSION_NONE) {
        return; // Session not started yet
    }
    
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}

// Get current CSRF token (creates if needed)
function getCsrfToken(): string {
    initCsrfToken();
    return $_SESSION['csrf_token'] ?? '';
}

// Validate CSRF token from request
// Checks X-CSRF-Token header first, then _csrf in JSON body
function validateCsrfToken(): void {
    // Only validate for state-changing methods
    if (!in_array($_SERVER['REQUEST_METHOD'], ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
        return;
    }
    
    // Skip CSRF for login/logout endpoints (no session yet or destroying session)
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if ($path !== false) {
        $skipPaths = [
            '/api/auth/login.php',
            '/api/auth/logout.php',
            '/api/csrf-token.php', // token endpoint itself
        ];
        foreach ($skipPaths as $skip) {
            if (str_ends_with($path, $skip)) {
                return;
            }
        }
    }
    
    $providedToken = '';
    
    // Check custom header first (preferred for SPA)
    $headerToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (is_string($headerToken) && $headerToken !== '') {
        $providedToken = $headerToken;
    } else {
        // Check JSON body for _csrf field
        $rawInput = file_get_contents('php://input');
        if ($rawInput !== false && $rawInput !== '') {
            $payload = json_decode($rawInput, true);
            if (is_array($payload) && isset($payload['_csrf']) && is_string($payload['_csrf'])) {
                $providedToken = $payload['_csrf'];
            }
        }
    }
    
    $sessionToken = $_SESSION['csrf_token'] ?? '';

    if (!is_string($providedToken) || !is_string($sessionToken)
        || $providedToken === '' || $sessionToken === ''
        || !hash_equals($sessionToken, $providedToken)) {
        http_response_code(403);
        header('Content-Type: application/json; charset=utf-8');
        // Apply CORS headers even for error responses
        if (function_exists('applyCorsHeaders')) {
            applyCorsHeaders();
        }
        echo json_encode([
            'success' => false,
            'error'   => 'Invalid CSRF token. Please refresh the page and try again.'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

// Regenerate CSRF token (e.g., after login, password change)
function regenerateCsrfToken(): void {
    if (session_status() === PHP_SESSION_NONE) {
        return;
    }
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}