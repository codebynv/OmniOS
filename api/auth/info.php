<?php
/**
 * OmniOS Public System / Demo Profile Endpoint
 *
 * Method: GET
 * Returns current public organization and demo profile information directly from MySQL.
 * Designed for public-facing pages (like Login and Explainer) that need live workspace,
 * owner, and demo account metadata without requiring prior authentication.
 *
 * SECURITY:
 * Never exposes password_hash, passwords, secret tokens, or private customer records.
 */

// Handle CORS Preflight OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    $origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '*';
    header("Access-Control-Allow-Origin: $origin");
    header('Access-Control-Allow-Credentials: true');
    header('Access-Control-Allow-Methods: GET, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendJsonResponse(405, [
        'success' => false,
        'error'   => 'Method not allowed. Use GET.'
    ]);
}

$conn = getDbConnection();

// Fetch primary owner account (first active owner) along with current business workspace name
$ownerStmt = $conn->prepare("
    SELECT 
        u.id,
        u.name,
        u.email,
        u.department,
        u.role,
        b.id AS business_id,
        b.name AS business_name
    FROM users u
    INNER JOIN businesses b ON u.business_id = b.id
    WHERE u.role = 'owner' AND u.status = 'active'
    ORDER BY u.id ASC
    LIMIT 2
");

if (!$ownerStmt) {
    sendJsonResponse(500, ['success' => false, 'error' => 'Database query preparation failed.']);
}

$ownerStmt->execute();
$ownersResult = $ownerStmt->get_result();
$owners = [];
while ($row = $ownersResult->fetch_assoc()) {
    $owners[] = [
        'id'            => (int) $row['id'],
        'name'          => $row['name'],
        'email'         => $row['email'],
        'department'    => $row['department'],
        'role'          => $row['role'],
        'business_id'   => (int) $row['business_id'],
        'business_name' => $row['business_name']
    ];
}
$ownerStmt->close();

// Fetch sample active team members for demo login
$teamStmt = $conn->prepare("
    SELECT 
        u.id,
        u.name,
        u.email,
        u.department,
        u.role,
        b.id AS business_id,
        b.name AS business_name
    FROM users u
    INNER JOIN businesses b ON u.business_id = b.id
    WHERE u.role = 'team_member' AND u.status = 'active'
    ORDER BY u.id ASC
    LIMIT 2
");

$teamMembers = [];
if ($teamStmt) {
    $teamStmt->execute();
    $teamResult = $teamStmt->get_result();
    while ($row = $teamResult->fetch_assoc()) {
        $teamMembers[] = [
            'id'            => (int) $row['id'],
            'name'          => $row['name'],
            'email'         => $row['email'],
            'department'    => $row['department'],
            'role'          => $row['role'],
            'business_id'   => (int) $row['business_id'],
            'business_name' => $row['business_name']
        ];
    }
    $teamStmt->close();
}

$primaryOwner = !empty($owners) ? $owners[0] : null;

sendJsonResponse(200, [
    'success'      => true,
    'owner'        => $primaryOwner,
    'owners'       => $owners,
    'team_members' => $teamMembers,
    'business'     => $primaryOwner ? [
        'id'   => $primaryOwner['business_id'],
        'name' => $primaryOwner['business_name']
    ] : null
]);
