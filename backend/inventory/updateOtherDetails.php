<?php
include '../../services/action_handle.php';

function otherDetailsUpdate($conn)
{
    // 1️⃣ Get posted data
    $data = $_POST['data'] ?? null;
    if (!$data || !isset($data['details_id'])) {
        Response::error($data, 'Missing details_id or data');
    }
    $details_id = $data['details_id'];
    $changed_by = $_POST['changed_by'] ?? ($_SESSION['user_name'] ?? 'System');

    // 2️⃣ Get current values from tbl_details
    $stmt = $conn->prepare("SELECT brand, model, asset_type, serial_number, mac_address, value, notes FROM tbl_details WHERE details_id = ?");
    $stmt->bind_param("i", $details_id);
    $stmt->execute();
    $current = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$current) Response::error([], "Asset not found");

    // 3️⃣ Prepare changes for tbl_details
    $detailFields = ['brand', 'model', 'asset_type', 'serial_number', 'mac_address', 'value', 'notes'];
    $detailSet = [];
    $params = [];
    $types = '';
    $changes = [];

    foreach ($detailFields as $field) {
        if (isset($data[$field])) {
            $newVal = $data[$field];
            if ($current[$field] != $newVal) {
                $changes[] = ucfirst($field) . " changed from '{$current[$field]}' to '{$newVal}'";
                $detailSet[] = "$field = ?";
                $params[] = $newVal;
                $types .= 's';
            }
        }
    }

    if (!empty($detailSet)) {
        $params[] = $details_id;
        $types .= 'i';
        $sql = "UPDATE tbl_details SET " . implode(', ', $detailSet) . " WHERE details_id = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) Response::error([], "Prepare failed (tbl_details): " . $conn->error);
        $stmt->bind_param($types, ...$params);
        if (!$stmt->execute()) Response::error([], "Execute failed (tbl_details): " . $stmt->error);
        $stmt->close();
    }

    // 4️⃣ Prepare changes for tbl_devices_specs
    $deviceFields = ['hostname', 'os_version', 'os_license'];
    $deviceSet = [];
    $params = [];
    $types = '';

    $stmt = $conn->prepare("SELECT hostname, os_version, os_license FROM tbl_devices_specs WHERE details_id = ?");
    $stmt->bind_param("i", $details_id);
    $stmt->execute();
    $currentDevice = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    foreach ($deviceFields as $field) {
        if (isset($data[$field])) {
            $newVal = $data[$field];
            if ($currentDevice[$field] != $newVal) {
                $changes[] = ucfirst($field) . " changed from '{$currentDevice[$field]}' to '{$newVal}'";
                $deviceSet[] = "$field = ?";
                $params[] = $newVal;
                $types .= 's';
            }
        }
    }

    if (!empty($deviceSet)) {
        $params[] = $details_id;
        $types .= 'i';
        $sql = "UPDATE tbl_devices_specs SET " . implode(', ', $deviceSet) . " WHERE details_id = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) Response::error([], "Prepare failed (tbl_devices_specs): " . $conn->error);
        $stmt->bind_param($types, ...$params);
        if (!$stmt->execute()) Response::error([], "Execute failed (tbl_devices_specs): " . $stmt->error);
        $stmt->close();
    }

    // 5️⃣ Update date fields if any
    $dateFields = ['purchase_date', 'warranty_date', 'date_receive', 'date_deployment'];
    $dateSet = [];
    $params = [];
    $types = '';

    $stmt = $conn->prepare("SELECT purchase_date, warranty_date, date_receive, date_deployment FROM tbl_dates WHERE details_id = ?");
    $stmt->bind_param("i", $details_id);
    $stmt->execute();
    $currentDates = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    foreach ($dateFields as $field) {
        if (!empty($data[$field])) {
            $newVal = $data[$field];
            if ($currentDates[$field] != $newVal) {
                $changes[] = ucfirst(str_replace('_', ' ', $field)) . " updated to '{$newVal}'";
                $dateSet[] = "$field = ?";
                $params[] = $newVal;
                $types .= 's';
            }
        }
    }

    if (!empty($dateSet)) {
        $params[] = $details_id;
        $types .= 'i';
        $sql = "UPDATE tbl_dates SET " . implode(', ', $dateSet) . " WHERE details_id = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) Response::error([], "Prepare failed (tbl_dates): " . $conn->error);
        $stmt->bind_param($types, ...$params);
        if (!$stmt->execute()) Response::error([], "Execute failed (tbl_dates): " . $stmt->error);
        $stmt->close();
    }

    // 6️⃣ SAVE ACTIVITY LOG (details_id, changed_by, activity_logs)
    if (!empty($changes)) {
        $activityLogStr = implode("; ", $changes);
        $hist = $conn->prepare("
            INSERT INTO tbl_user_history
            (details_id, changed_by, activity_logs)
            VALUES (?, ?, ?)
        ");
        if (!$hist) Response::error([], "History prepare failed: " . $conn->error);
        $hist->bind_param("iss", $details_id, $changed_by, $activityLogStr);
        if (!$hist->execute()) Response::error([], "History insert failed: " . $hist->error);
        $hist->close();
    }

    Response::done($data, "Device and details updated successfully");
}
