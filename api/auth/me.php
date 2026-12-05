<?php
/**
 * OmniOS Current Authenticated Owner Session Verification
 *
 * Method: GET
 * Returns HTTP 200 with owner profile if authenticated, or HTTP 401 if unauthenticated.
 */

// Apply the shared strict origin allowlist to preflight and actual responses.
require_once __DIR__ . '/../config/cors.php';
handleCorsPreflight();
applyCorsHeaders();

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/session.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    sendJsonResponse(405, [
        'success' => false,
        'error'   => 'Method not allowed. Use GET.'
    ]);
}

$conn = getDbConnection();
$user = getCurrentUser($conn);

if (!$user) {
    sendJsonResponse(401, [
        'authenticated' => false,
        'error'         => 'No active session found.'
    ]);
}

$userProfile = [
    'id'            => (int) $user['id'],
    'name'          => $user['name'],
    'email'         => $user['email'],
    'business_id'   => (int) $user['business_id'],
    'business_name' => $user['business_name'],
    'company'       => $user['company'],
    'department'    => $user['department'],
    'role'          => $user['role'],
    'status'        => $user['status']
];

sendJsonResponse(200, [
    'authenticated' => true,
    'user'          => $userProfile,
    // Backwards-compatible alias for frontend expecting owner
    'owner'         => $userProfile
]);

