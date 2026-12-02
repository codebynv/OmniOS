<?php
/**
 * OmniOS Rate Limiting Module
 * 
 * Provides simple file-based rate limiting for authentication endpoints.
 * Uses atomic file operations with locking to prevent race conditions.
 */

function getRateLimitStorageDir(): string {
    $dir = sys_get_temp_dir() . '/omnios_ratelimit';
    if (!is_dir($dir)) {
        @mkdir($dir, 0700, true);
    }
    return $dir;
}

// Generate storage key from identifier (IP + optional account)
function getRateLimitKey(string $identifier): string {
    $dir = getRateLimitStorageDir();
    $hash = hash('sha256', $identifier);
    return $dir . '/' . $hash . '.json';
}

// Check and record rate limit attempt
// Returns true if allowed, false if rate limited
function checkRateLimit(string $identifier, int $maxAttempts = 5, int $windowSeconds = 300): bool {
    $maxAttempts = max(1, $maxAttempts);
    $windowSeconds = max(1, $windowSeconds);
    $file = getRateLimitKey($identifier);
    $now = time();
    
    $data = ['attempts' => [], 'blocked_until' => 0];
    
    if (file_exists($file)) {
        $json = @file_get_contents($file);
        if ($json !== false) {
            $decoded = json_decode($json, true);
            if (is_array($decoded)) {
                $data['attempts'] = isset($decoded['attempts']) && is_array($decoded['attempts'])
                    ? array_filter($decoded['attempts'], 'is_numeric')
                    : [];
                $data['blocked_until'] = isset($decoded['blocked_until']) && is_numeric($decoded['blocked_until'])
                    ? (int) $decoded['blocked_until']
                    : 0;
            }
        }
    }
    
    // Check if currently blocked
    if ($data['blocked_until'] > $now) {
        return false;
    }
    
    // Clean old attempts outside the window
    $data['attempts'] = array_filter($data['attempts'], function($timestamp) use ($now, $windowSeconds) {
        return ($now - $timestamp) < $windowSeconds;
    });
    
    // Check if over limit
    if (count($data['attempts']) >= $maxAttempts) {
        // Block for the remainder of the window
        $data['blocked_until'] = $now + $windowSeconds;
        @file_put_contents($file, json_encode($data), LOCK_EX);
        return false;
    }
    
    // Record this attempt
    $data['attempts'][] = $now;
    @file_put_contents($file, json_encode($data), LOCK_EX);
    return true;
}

// Send rate limit exceeded response
function sendRateLimitResponse(int $retryAfter = 300): void {
    http_response_code(429);
    header('Content-Type: application/json; charset=utf-8');
    header('Retry-After: ' . $retryAfter);
    // Apply CORS headers if function exists
    if (function_exists('applyCorsHeaders')) {
        applyCorsHeaders();
    }
    echo json_encode([
        'success' => false,
        'error'   => 'Too many login attempts. Please wait before trying again.',
        'retry_after' => $retryAfter
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Clear rate limit for identifier (e.g., on successful login)
function clearRateLimit(string $identifier): void {
    $file = getRateLimitKey($identifier);
    if (file_exists($file)) {
        @unlink($file);
    }
}