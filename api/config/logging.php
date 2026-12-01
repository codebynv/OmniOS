<?php
/**
 * OmniOS Server-Side Logging Module
 * 
 * Provides safe error logging without exposing credentials, session IDs,
 * CSRF tokens, or authorization headers in logs.
 */

function logServerError(string $context, \Throwable $e, array $extra = []): void {
    $sanitizedExtra = sanitizeLogData($extra);
    
    $message = sprintf(
        "[%s] %s: %s in %s:%d\nContext: %s\nExtra: %s\nStack: %s",
        date('c'),
        $context,
        $e->getMessage(),
        $e->getFile(),
        $e->getLine(),
        json_encode($sanitizedExtra, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        json_encode($sanitizedExtra, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        $e->getTraceAsString()
    );
    
    error_log($message);
}

function logInfo(string $message, array $extra = []): void {
    $sanitizedExtra = sanitizeLogData($extra);
    $logMessage = sprintf(
        "[%s] INFO: %s\nExtra: %s",
        date('c'),
        $message,
        json_encode($sanitizedExtra, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
    );
    error_log($logMessage);
}

function logWarning(string $message, array $extra = []): void {
    $sanitizedExtra = sanitizeLogData($extra);
    $logMessage = sprintf(
        "[%s] WARNING: %s\nExtra: %s",
        date('c'),
        $message,
        json_encode($sanitizedExtra, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
    );
    error_log($logMessage);
}

// Remove sensitive data from log output
function sanitizeLogData(array $data): array {
    $sensitiveKeys = [
        'password', 'password_hash', 'pass', 'pwd',
        'token', 'csrf', 'csrf_token', '_csrf',
        'authorization', 'auth', 'bearer', 'cookie',
        'session', 'session_id', 'sessid',
        'email', 'credit_card', 'ssn', 'secret', 'key', 'api_key'
    ];
    
    $sanitized = [];
    foreach ($data as $key => $value) {
        $lowerKey = strtolower($key);
        $isSensitive = false;
        foreach ($sensitiveKeys as $sensitive) {
            if (str_contains($lowerKey, $sensitive)) {
                $isSensitive = true;
                break;
            }
        }
        $sanitized[$key] = $isSensitive ? '[REDACTED]' : $value;
    }
    return $sanitized;
}

// Safe database error handler - returns generic message for client
function handleDatabaseException(string $context, \Throwable $e): array {
    logServerError($context, $e, ['context' => $context]);
    return [
        'success' => false,
        'error'   => 'A server error occurred. Please try again later.'
    ];
}

// Safe generic exception handler
function handleException(string $context, \Throwable $e): array {
    logServerError($context, $e, ['context' => $context]);
    return [
        'success' => false,
        'error'   => 'An unexpected error occurred. Please try again later.'
    ];
}