<?php
/**
 * OmniOS Notifications Helper Module
 *
 * Provides reusable functions for creating, formatting, and processing genuine business notifications.
 */

require_once __DIR__ . '/db.php';

/**
 * Creates a notification record for a specific user within a business.
 */
function createNotification(
    mysqli $conn,
    int $businessId,
    int $recipientUserId,
    string $type,
    string $title,
    string $message,
    ?string $entityType = null,
    ?int $entityId = null
): bool {
    if ($businessId <= 0 || $recipientUserId <= 0) {
        return false;
    }

    // Verify recipient belongs to the same business
    $stmt = $conn->prepare("SELECT id FROM users WHERE id = ? AND business_id = ? AND status = 'active' LIMIT 1");
    if (!$stmt) return false;
    $stmt->bind_param("ii", $recipientUserId, $businessId);
    $stmt->execute();
    $valid = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$valid) {
        return false;
    }

    $insStmt = $conn->prepare("
        INSERT INTO notifications (business_id, user_id, type, title, message, entity_type, entity_id)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    if (!$insStmt) return false;

    $insStmt->bind_param("iissssi", $businessId, $recipientUserId, $type, $title, $message, $entityType, $entityId);
    $success = $insStmt->execute();
    $insStmt->close();

    return $success;
}

/**
 * Finds the primary active Owner user ID for a given business.
 */
function getBusinessOwnerId(mysqli $conn, int $businessId): ?int {
    $stmt = $conn->prepare("SELECT id FROM users WHERE business_id = ? AND role = 'owner' AND status = 'active' ORDER BY id ASC LIMIT 1");
    if (!$stmt) return null;
    $stmt->bind_param("i", $businessId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    return $row ? (int) $row['id'] : null;
}

/**
 * Processes automated business rules (Overdue Task Alerts & Daily Executive Digest)
 * based on the business's persisted settings in MySQL.
 */
function processAutomations(mysqli $conn, int $businessId, int $userId, string $role): void {
    if ($businessId <= 0 || $userId <= 0) {
        return;
    }

    // Load persisted automation rules from businesses table
    $settingsStmt = $conn->prepare("SELECT settings FROM businesses WHERE id = ?");
    if (!$settingsStmt) return;
    $settingsStmt->bind_param("i", $businessId);
    $settingsStmt->execute();
    $res = $settingsStmt->get_result()->fetch_assoc();
    $settingsStmt->close();

    $decodedSettings = !empty($res['settings'])
        ? json_decode($res['settings'], true)
        : [];
    $settings = is_array($decodedSettings) ? $decodedSettings : [];
    $defaultRules = [
        'digest'         => true,
        'overdueAlerts'  => true,
        'autoFollowup'   => true,
        'compactDensity' => false
    ];
    $rules = isset($settings['rules']) && is_array($settings['rules'])
        ? array_merge($defaultRules, $settings['rules'])
        : $defaultRules;

    // 1. Process Overdue Task Alerts (if enabled)
    if (!empty($rules['overdueAlerts'])) {
        // Find tasks in this business that are not done and have past/yesterday due dates
        $taskStmt = $conn->prepare("
            SELECT id, title, due_date, assigned_to
            FROM tasks
            WHERE business_id = ? AND status != 'done' AND (due_date = 'Yesterday' OR (due_date REGEXP '^[0-9]{4}-[0-9]{2}-[0-9]{2}$' AND due_date < CURDATE()))
            LIMIT 5
        ");
        if ($taskStmt) {
            $taskStmt->bind_param("i", $businessId);
            $taskStmt->execute();
            $taskRes = $taskStmt->get_result();
            while ($task = $taskRes->fetch_assoc()) {
                $taskId = (int) $task['id'];
                // Check if notification already exists for this task today
                $chkStmt = $conn->prepare("
                    SELECT id FROM notifications
                    WHERE business_id = ? AND entity_type = 'task' AND entity_id = ? AND type = 'task_overdue' AND created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
                    LIMIT 1
                ");
                if ($chkStmt) {
                    $chkStmt->bind_param("ii", $businessId, $taskId);
                    $chkStmt->execute();
                    $alreadyNotified = $chkStmt->get_result()->num_rows > 0;
                    $chkStmt->close();

                    if (!$alreadyNotified) {
                        createNotification(
                            $conn,
                            $businessId,
                            $userId,
                            'task_overdue',
                            'Overdue Task Alert',
                            "Task \"{$task['title']}\" is past its scheduled due date and requires immediate follow-up.",
                            'task',
                            $taskId
                        );
                    }
                }
            }
            $taskStmt->close();
        }
    }

    // 2. Process Daily Executive Digest (if enabled and user is Owner)
    if (!empty($rules['digest']) && $role === 'owner') {
        // Check if digest was already issued today
        $chkDigest = $conn->prepare("
            SELECT id FROM notifications
            WHERE business_id = ? AND user_id = ? AND type = 'daily_digest' AND DATE(created_at) = CURRENT_DATE
            LIMIT 1
        ");
        if ($chkDigest) {
            $chkDigest->bind_param("ii", $businessId, $userId);
            $chkDigest->execute();
            $digestSent = $chkDigest->get_result()->num_rows > 0;
            $chkDigest->close();

            if (!$digestSent) {
                // Gather live pipeline figures
                $ordStmt = $conn->prepare("
                    SELECT COUNT(*) AS pending_count, COALESCE(SUM(total_amount), 0) AS pending_total
                    FROM orders
                    WHERE business_id = ? AND status IN ('Pending', 'Processing')
                ");
                $ordStmt->bind_param("i", $businessId);
                $ordStmt->execute();
                $ordData = $ordStmt->get_result()->fetch_assoc();
                $ordStmt->close();

                $tskStmt = $conn->prepare("
                    SELECT COUNT(*) AS pending_tasks
                    FROM tasks
                    WHERE business_id = ? AND status != 'done'
                ");
                $tskStmt->bind_param("i", $businessId);
                $tskStmt->execute();
                $tskData = $tskStmt->get_result()->fetch_assoc();
                $tskStmt->close();

                $pCount = (int) $ordData['pending_count'];
                $pAmount = (float) $ordData['pending_total'];
                $pTasks = (int) $tskData['pending_tasks'];

                $msg = "Morning pipeline summary: $pCount pending order(s) (₹" . number_format($pAmount) . " in receivables) and $pTasks active task(s) awaiting completion.";

                createNotification(
                    $conn,
                    $businessId,
                    $userId,
                    'daily_digest',
                    'Daily Executive Digest — ' . date('d M Y'),
                    $msg,
                    'digest',
                    null
                );
            }
        }
    }
}

/**
 * Formats a notification row for JSON API responses.
 */
function formatNotificationRow(array $row): array {
    $type = $row['type'] ?? '';
    $icon = '🔔';
    if (strpos($type, 'task') !== false) {
        $icon = '📋';
    } elseif (strpos($type, 'order') !== false) {
        $icon = '📦';
    } elseif (strpos($type, 'digest') !== false) {
        $icon = '📊';
    } elseif (strpos($type, 'payment') !== false) {
        $icon = '💰';
    }

    $createdAt = $row['created_at'];
    $timestamp = strtotime($createdAt);
    $diffSecs = time() - $timestamp;

    if ($diffSecs < 60) {
        $timeStr = 'Just now';
    } elseif ($diffSecs < 3600) {
        $mins = floor($diffSecs / 60);
        $timeStr = "$mins min" . ($mins === 1 ? '' : 's') . ' ago';
    } elseif ($diffSecs < 86400) {
        $hours = floor($diffSecs / 3600);
        $timeStr = "$hours hour" . ($hours === 1 ? '' : 's') . ' ago';
    } else {
        $timeStr = date('d M Y, h:i A', $timestamp);
    }

    $isUnread = empty($row['read_at']);

    return [
        'id'          => (int) $row['id'],
        'business_id' => (int) $row['business_id'],
        'user_id'     => (int) $row['user_id'],
        'type'        => $row['type'],
        'title'       => $row['title'],
        'message'     => $row['message'],
        'desc'        => $row['message'],
        'icon'        => $icon,
        'entity_type' => $row['entity_type'] ?? null,
        'entity_id'   => $row['entity_id'] ? (int) $row['entity_id'] : null,
        'unread'      => $isUnread,
        'read_at'     => $row['read_at'] ?? null,
        'created_at'  => $row['created_at'],
        'time'        => $timeStr
    ];
}
