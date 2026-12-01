<?php
/**
 * OmniOS User Profile & Settings API Endpoint
 *
 * Implements prepared statement queries for authenticated users to manage their profile & settings:
 * - GET: Fetch current user profile (name, email, department, role, business, company, currency, rules)
 * - PUT/PATCH: Update profile (name, email, department, company name if Owner, automation rules if Owner)
 * - POST: Change password with current-password verification, secure hashing, and session preservation
 *
 * Enforces strict tenant and user isolation (users cannot modify other businesses).
 * Never permits changing role, business_id, or status.
 */

// Handle CORS Preflight OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    $origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '*';
    header("Access-Control-Allow-Origin: $origin");
    header('Access-Control-Allow-Credentials: true');
    header('Access-Control-Allow-Methods: GET, PUT, PATCH, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';

$conn = getDbConnection();

// 1. Enforce Authentication (HTTP 401 if unauthenticated)
$currentUser = requireAuth($conn);

$currentUserId = (int) $currentUser['id'];
$businessId = (int) $currentUser['business_id'];
$method = $_SERVER['REQUEST_METHOD'];

/**
 * Helper to parse request payload (supports JSON body and standard form data).
 */
function getRequestPayload(): array {
    $rawInput = file_get_contents('php://input');
    $jsonData = json_decode($rawInput, true);
    if (is_array($jsonData)) {
        return $jsonData;
    }
    return is_array($_POST) ? $_POST : [];
}

/**
 * Validate profile update fields.
 * @param array $data
 * @return array Array of validation error messages (empty if valid)
 */
function validateProfileData(array $data): array {
    $errors = [];

    // Name validation
    if (isset($data['name'])) {
        $name = trim((string) $data['name']);
        if ($name === '') {
            $errors[] = 'Name cannot be empty.';
        } elseif (mb_strlen($name) < 2) {
            $errors[] = 'Name must be at least 2 characters.';
        } elseif (mb_strlen($name) > 100) {
            $errors[] = 'Name cannot exceed 100 characters.';
        }
    }

    // Email validation
    if (isset($data['email'])) {
        $email = trim((string) $data['email']);
        if ($email === '') {
            $errors[] = 'Email cannot be empty.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please provide a valid email address.';
        } elseif (mb_strlen($email) > 150) {
            $errors[] = 'Email cannot exceed 150 characters.';
        }
    }

    // Department validation (optional)
    if (isset($data['department']) && mb_strlen(trim((string) $data['department'])) > 100) {
        $errors[] = 'Department cannot exceed 100 characters.';
    }

    // Company validation (optional)
    if (isset($data['company']) && mb_strlen(trim((string) $data['company'])) > 150) {
        $errors[] = 'Company workspace name cannot exceed 150 characters.';
    }

    return $errors;
}

/**
 * Validate password change fields.
 * @param array $data
 * @return array Array of validation error messages (empty if valid)
 */
function validatePasswordChange(array $data): array {
    $errors = [];

    if (!isset($data['current_password']) || $data['current_password'] === '') {
        $errors[] = 'Current password is required.';
    }

    if (!isset($data['new_password']) || $data['new_password'] === '') {
        $errors[] = 'New password is required.';
    } elseif (strlen($data['new_password']) < 8) {
        $errors[] = 'New password must be at least 8 characters.';
    } elseif (strlen($data['new_password']) > 128) {
        $errors[] = 'New password cannot exceed 128 characters.';
    }

    if (!isset($data['confirm_password']) || $data['confirm_password'] === '') {
        $errors[] = 'Please confirm your new password.';
    } elseif ($data['new_password'] !== $data['confirm_password']) {
        $errors[] = 'New password and confirmation do not match.';
    }

    return $errors;
}

// ============================================================================
// METHOD DISPATCHING
// ============================================================================

switch ($method) {
    case 'GET':
        handleGet($conn, $currentUserId, $businessId);
        break;

    case 'PUT':
    case 'PATCH':
        handleUpdateProfile($conn, $currentUserId, $businessId);
        break;

    case 'POST':
        handleChangePassword($conn, $currentUserId, $businessId);
        break;

    default:
        sendJsonResponse(405, [
            'success' => false,
            'error'   => 'Method not allowed. Supported methods: GET, PUT, PATCH, POST.'
        ]);
        break;
}

// ============================================================================
// HANDLERS
// ============================================================================

/**
 * Handle GET request (Fetch current user profile and business settings).
 */
function handleGet(mysqli $conn, int $currentUserId, int $businessId): void {
    $stmt = $conn->prepare('
        SELECT 
            u.id, u.name, u.email, u.business_id, u.company, u.department, u.role, u.status,
            b.name AS business_name, b.settings AS business_settings
        FROM users u
        INNER JOIN businesses b ON u.business_id = b.id
        WHERE u.id = ? AND u.business_id = ?
    ');
    if (!$stmt) {
        sendJsonResponse(500, ['success' => false, 'error' => 'Query preparation failed.']);
    }

    $stmt->bind_param('ii', $currentUserId, $businessId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        $stmt->close();

        $defaultRules = [
            'digest'         => true,
            'overdueAlerts'  => true,
            'autoFollowup'   => true,
            'compactDensity' => false
        ];
        $settings = !empty($user['business_settings']) ? (json_decode($user['business_settings'], true) ?: []) : [];
        $rules = isset($settings['rules']) && is_array($settings['rules'])
            ? array_merge($defaultRules, $settings['rules'])
            : $defaultRules;
        $currency = $settings['currency'] ?? 'INR';

        sendJsonResponse(200, [
            'success' => true,
            'data'    => [
                'id'            => (int) $user['id'],
                'name'          => $user['name'],
                'email'         => $user['email'],
                'business_id'   => (int) $user['business_id'],
                'business_name' => $user['business_name'],
                'company'       => $user['business_name'] ?: $user['company'],
                'department'    => $user['department'],
                'role'          => $user['role'],
                'status'        => $user['status'],
                'currency'      => $currency,
                'rules'         => $rules
            ]
        ]);
    } else {
        $stmt->close();
        sendJsonResponse(404, [
            'success' => false,
            'error'   => 'User profile not found.'
        ]);
    }
}

/**
 * Handle PUT/PATCH request (Update own profile and organization settings).
 * Owners can update: name, email, department, company workspace name, automation rules
 * Team Members can update: name, email, department
 */
function handleUpdateProfile(mysqli $conn, int $currentUserId, int $businessId): void {
    $payload = getRequestPayload();

    $errors = validateProfileData($payload);
    if (!empty($errors)) {
        sendJsonResponse(400, [
            'success' => false,
            'error'   => implode(' ', $errors),
            'errors'  => $errors
        ]);
    }

    // Fetch current user and business record
    $checkStmt = $conn->prepare('
        SELECT u.id, u.name, u.email, u.role, u.department, u.company,
               b.name AS business_name, b.settings AS business_settings
        FROM users u
        INNER JOIN businesses b ON u.business_id = b.id
        WHERE u.id = ? AND u.business_id = ?
    ');
    if (!$checkStmt) {
        sendJsonResponse(500, ['success' => false, 'error' => 'Query preparation failed.']);
    }
    $checkStmt->bind_param('ii', $currentUserId, $businessId);
    $checkStmt->execute();
    $existing = $checkStmt->get_result()->fetch_assoc();
    $checkStmt->close();

    if (!$existing) {
        sendJsonResponse(404, ['success' => false, 'error' => 'User not found.']);
    }

    $isOwner = ($existing['role'] === 'owner');

    $name       = isset($payload['name']) ? trim((string) $payload['name']) : $existing['name'];
    $email      = isset($payload['email']) ? trim((string) $payload['email']) : $existing['email'];
    $department = isset($payload['department']) ? trim((string) $payload['department']) : $existing['department'];

    // Email uniqueness check (if changed)
    if ($email !== $existing['email']) {
        $dupStmt = $conn->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
        if ($dupStmt) {
            $dupStmt->bind_param('si', $email, $currentUserId);
            $dupStmt->execute();
            if ($dupStmt->get_result()->num_rows > 0) {
                $dupStmt->close();
                sendJsonResponse(409, [
                    'success' => false,
                    'error'   => 'Another user account with this email address already exists.'
                ]);
            }
            $dupStmt->close();
        }
    }

    $companyName = $existing['business_name'];

    // Owner operations: Update company name & automation rules in businesses table
    if ($isOwner) {
        if (!empty($payload['company'])) {
            $trimmedCompany = trim((string) $payload['company']);
            if ($trimmedCompany !== '') {
                $companyName = $trimmedCompany;
                // Update businesses table name
                $bizStmt = $conn->prepare('UPDATE businesses SET name = ? WHERE id = ?');
                if ($bizStmt) {
                    $bizStmt->bind_param('si', $companyName, $businessId);
                    $bizStmt->execute();
                    $bizStmt->close();
                }
                // Update company string in users table for consistency
                $uCompStmt = $conn->prepare('UPDATE users SET company = ? WHERE business_id = ?');
                if ($uCompStmt) {
                    $uCompStmt->bind_param('si', $companyName, $businessId);
                    $uCompStmt->execute();
                    $uCompStmt->close();
                }
            }
        }

        // Update automation rules in businesses.settings
        if (isset($payload['rules']) && is_array($payload['rules'])) {
            $existingSettings = !empty($existing['business_settings']) ? (json_decode($existing['business_settings'], true) ?: []) : [];
            $existingSettings['currency'] = 'INR';
            $existingSettings['rules'] = [
                'digest'         => !empty($payload['rules']['digest']),
                'overdueAlerts'  => !empty($payload['rules']['overdueAlerts']),
                'autoFollowup'   => !empty($payload['rules']['autoFollowup']),
                'compactDensity' => !empty($payload['rules']['compactDensity'])
            ];
            $jsonSettings = json_encode($existingSettings);

            $setStmt = $conn->prepare('UPDATE businesses SET settings = ? WHERE id = ?');
            if ($setStmt) {
                $setStmt->bind_param('si', $jsonSettings, $businessId);
                $setStmt->execute();
                $setStmt->close();
            }
        }
    }

    // Update users table for the current user
    $stmt = $conn->prepare('
        UPDATE users 
        SET name = ?, email = ?, department = ?, company = ?
        WHERE id = ? AND business_id = ?
    ');
    if (!$stmt) {
        sendJsonResponse(500, ['success' => false, 'error' => 'Database query preparation failed.']);
    }

    $stmt->bind_param('ssssii', $name, $email, $department, $companyName, $currentUserId, $businessId);

    if (!$stmt->execute()) {
        if ($stmt->errno === 1062) {
            $stmt->close();
            sendJsonResponse(409, [
                'success' => false,
                'error'   => 'Another user account with this email address already exists.'
            ]);
        }
        $stmt->close();
        sendJsonResponse(500, ['success' => false, 'error' => 'Failed to update profile.']);
    }
    $stmt->close();

    // If Owner, synchronize legacy owners table
    if ($isOwner) {
        $syncOwnStmt = $conn->prepare('UPDATE owners SET name = ?, email = ?, company = ? WHERE email = ? OR id = ?');
        if ($syncOwnStmt) {
            $syncOwnStmt->bind_param('ssssi', $name, $email, $companyName, $existing['email'], $currentUserId);
            $syncOwnStmt->execute();
            $syncOwnStmt->close();
        }
    }

    // Refresh PHP session variables
    initOmniSession();
    $_SESSION['user_name']     = $name;
    $_SESSION['user_email']    = $email;
    $_SESSION['business_name'] = $companyName;
    $_SESSION['owner_name']    = $name;
    $_SESSION['owner_email']   = $email;

    // Return the fresh updated profile
    handleGet($conn, $currentUserId, $businessId);
}

/**
 * Handle POST request (Change password).
 * Validates current password, securely hashes new password, updates database,
 * preserves session via session_regenerate_id(true).
 */
function handleChangePassword(mysqli $conn, int $currentUserId, int $businessId): void {
    $payload = getRequestPayload();

    $errors = validatePasswordChange($payload);
    if (!empty($errors)) {
        sendJsonResponse(400, [
            'success' => false,
            'error'   => implode(' ', $errors),
            'errors'  => $errors
        ]);
    }

    $currentPassword = $payload['current_password'];
    $newPassword     = $payload['new_password'];

    // Fetch current password hash
    $stmt = $conn->prepare('SELECT password_hash, email, role FROM users WHERE id = ? AND business_id = ?');
    if (!$stmt) {
        sendJsonResponse(500, ['success' => false, 'error' => 'Query preparation failed.']);
    }
    $stmt->bind_param('ii', $currentUserId, $businessId);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if (!$user) {
        sendJsonResponse(404, ['success' => false, 'error' => 'User not found.']);
    }

    // Verify current password
    if (!password_verify($currentPassword, $user['password_hash'])) {
        sendJsonResponse(401, [
            'success' => false,
            'error'   => 'Current password is incorrect.'
        ]);
    }

    // Hash new password with PHP password_hash()
    $newHash = password_hash($newPassword, PASSWORD_DEFAULT);

    // Update password hash in users table
    $upStmt = $conn->prepare('UPDATE users SET password_hash = ? WHERE id = ? AND business_id = ?');
    if (!$upStmt) {
        sendJsonResponse(500, ['success' => false, 'error' => 'Database query preparation failed.']);
    }
    $upStmt->bind_param('sii', $newHash, $currentUserId, $businessId);

    if (!$upStmt->execute()) {
        $upStmt->close();
        sendJsonResponse(500, ['success' => false, 'error' => 'Failed to update password.']);
    }
    $upStmt->close();

    // If user is owner, keep owners table synchronized
    if ($user['role'] === 'owner') {
        $ownStmt = $conn->prepare('UPDATE owners SET password_hash = ? WHERE email = ?');
        if ($ownStmt) {
            $ownStmt->bind_param('ss', $newHash, $user['email']);
            $ownStmt->execute();
            $ownStmt->close();
        }
    }

    // Keep session active without invalidating existing cookie
    initOmniSession();

    sendJsonResponse(200, [
        'success' => true,
        'message' => 'Password changed successfully.'
    ]);
}
