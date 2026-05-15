<?php
include '../services/action_handle.php';

function getUnreadExpiredNotifications($conn) {
    // Prepare SQL query
    $sql = "
SELECT
    n.notification_id,
    n.notification_type,
    n.message,
    n.alert_status,
    CASE
        WHEN n.notification_type = 'LICENSE' AND s.expiration_date IS NOT NULL THEN
            GREATEST(DATEDIFF(s.expiration_date, CURDATE()), 0)
        WHEN n.notification_type = 'WARRANTY' AND d.warranty_date IS NOT NULL THEN
            GREATEST(DATEDIFF(d.warranty_date, CURDATE()), 0)
        ELSE 0
    END AS days_remaining
FROM tbl_notifications n
LEFT JOIN tbl_softwareapp s ON n.reference_id = s.softwareapp_id
LEFT JOIN tbl_dates d ON n.reference_id = d.details_id
WHERE n.is_read = 0
  AND n.alert_status = 'EXPIRED'
  AND n.notification_type IN ('LICENSE', 'WARRANTY')
ORDER BY n.created_at ASC;
    ";

    // Execute query and check for errors
    if ($result = $conn->query($sql)) {
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        if (!empty($data)) {
            // Return success response with data
            Response::done($data, "Expired notifications fetched successfully.");
        } else {
            // No expired notifications found
            Response::info([], "No expired licenses or warranties.");
        }
    } else {
        // Query error
        Response::error([], "Database error: " . $conn->error);
    }

    exit;
}

function markNotificationsRead($conn) {
    // Ensure we have an array of IDs
    $ids = $_POST['ids'] ?? [];

    if (empty($ids) || !is_array($ids)) {
        Response::info([], "No notifications to mark as read.");
    }

    // Sanitize IDs: convert to integers
    $ids = array_map('intval', $ids);
    $ids_list = implode(',', $ids);

    $sql = "UPDATE tbl_notifications
            SET is_read = 1
            WHERE notification_id IN ($ids_list)";

    if ($conn->query($sql)) {
        Response::done([], "Notifications marked as read successfully.");
    } else {
        Response::error([], "Failed to mark notifications as read: " . $conn->error);
    }

    exit;
}

