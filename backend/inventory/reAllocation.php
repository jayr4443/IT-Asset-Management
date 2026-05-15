<?php
include '../../services/action_handle.php';

function reAllocate($conn)
{
    if (!isset($_POST['data'])) {
        Response::error([], "No data received");
    }

    $data = $_POST['data'];

    $details_id = $data['id'] ?? null;
    if (!$details_id) {
        Response::error([], "Asset ID is required");
    }

    $conn->begin_transaction();

    try {

        /* ==============================
           1. GET CURRENT DATA
        ============================== */
        $stmt = $conn->prepare("
            SELECT d.asset_tag, d.category_id, d.type_id, d.assigned_to, d.assigned_empid,
                   d.location, d.status, d.notes, d.vendor,
                   s.hostname
            FROM tbl_details d
            LEFT JOIN tbl_devices_specs s ON d.details_id = s.details_id
            WHERE d.details_id = ?
        ");
        $stmt->bind_param("i", $details_id);
        $stmt->execute();
        $current = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$current) {
            throw new Exception("Asset not found");
        }

        /* ==============================
           2. SAFE VALUE ASSIGNMENT
        ============================== */
        $assetTag = !empty($data['asset_tag']) ? trim($data['asset_tag']) : $current['asset_tag'];

        // ?? FIXED HOSTNAME HANDLING
        $hostname = isset($data['hostname'])
            ? trim($data['hostname'])
            : $current['hostname'];

        if ($hostname === '') {
            $hostname = $current['hostname']; // prevent blank overwrite
        }

        $assigned = array_key_exists('assignedName', $data) && trim($data['assignedName']) !== ''
            ? trim($data['assignedName'])
            : $current['assigned_to'];

        $assignedEmpId = isset($data['assignedEmpId'])
            ? (trim($data['assignedEmpId']) !== '' ? trim($data['assignedEmpId']) : null)
            : $current['assigned_empid'];

        $vendorId   = !empty($data['vendorId']) ? $data['vendorId'] : $current['vendor'];
        $categoryId = !empty($data['category_id']) ? $data['category_id'] : $current['category_id'];
        $typeId     = !empty($data['type_id']) ? $data['type_id'] : $current['type_id'];
        $location   = isset($data['location']) ? trim($data['location']) : $current['location'];
        $status     = isset($data['status']) ? trim($data['status']) : $current['status'];
        $notes      = isset($data['notes']) ? trim($data['notes']) : $current['notes'];
        $change_by  = trim($data['changed_by'] ?? '');

        if (strtolower($status) === 'spare' || strtolower($status) === 'retired') {
            $assigned = null;
            $assignedEmpId = null;
        }

        /* ==============================
           NORMALIZE FOR COMPARISON
        ============================== */
        $vendorId = (string)$vendorId;
        $currentVendor = (string)$current['vendor'];

        /* ==============================
           CHECK CHANGES
        ============================== */
        $hasChanges =
            $assetTag !== $current['asset_tag'] ||
            $hostname !== $current['hostname'] ||
            $assigned !== $current['assigned_to'] ||
            $assignedEmpId !== $current['assigned_empid'] ||
            $vendorId !== $currentVendor ||
            $categoryId != $current['category_id'] ||
            $typeId != $current['type_id'] ||
            $location !== $current['location'] ||
            $status !== $current['status'] ||
            $notes !== $current['notes'];

        if (!$hasChanges) {
            $conn->rollback();
            Response::info([], "No changes detected");
        }

        /* ==============================
           4. UPDATE tbl_details
        ============================== */
        $update = $conn->prepare("
            UPDATE tbl_details
            SET asset_tag = ?, 
                category_id = ?, 
                type_id = ?, 
                assigned_to = ?, 
                assigned_empid = ?,
                location = ?, 
                status = ?, 
                vendor = ?, 
                notes = ?
            WHERE details_id = ?
        ");

        $assigned = $assigned ?: null;
        $assignedEmpId = $assignedEmpId ?: null;

        $update->bind_param(
            "siissssisi",
            $assetTag,
            $categoryId,
            $typeId,
            $assigned,
            $assignedEmpId,
            $location,
            $status,
            $vendorId,
            $notes,
            $details_id
        );

        $update->execute();

        if ($update->error) {
            throw new Exception($update->error);
        }

        $update->close();

        /* ==============================
           5. ?? FIXED HOSTNAME SAVE (SAFE INSERT/UPDATE)
        ============================== */
        $checkHost = $conn->prepare("
            SELECT details_id FROM tbl_devices_specs WHERE details_id = ?
        ");
        $checkHost->bind_param("i", $details_id);
        $checkHost->execute();
        $exists = $checkHost->get_result()->num_rows > 0;
        $checkHost->close();

        if ($exists) {
            $updateHost = $conn->prepare("
                UPDATE tbl_devices_specs
                SET hostname = ?
                WHERE details_id = ?
            ");
            $updateHost->bind_param("si", $hostname, $details_id);
        } else {
            $updateHost = $conn->prepare("
                INSERT INTO tbl_devices_specs (details_id, hostname)
                VALUES (?, ?)
            ");
            $updateHost->bind_param("is", $details_id, $hostname);
        }

        $updateHost->execute();

        if ($updateHost->error) {
            throw new Exception("Hostname update failed: " . $updateHost->error);
        }

        $updateHost->close();

        /* ==============================
           HISTORY LOG (UNCHANGED)
        ============================== */
        $assignBefore = $current['assigned_to'] ?? null;
        $assignNow    = $assigned ?? null;

        $changes = [];

        if ($assignBefore !== $assignNow) {
            $before = $assignBefore ?: 'None';
            $after  = $assignNow ?: 'None';
            $changes[] = "Assigned changed from '{$before}' to '{$after}'";
        }

        if (strtolower($status) === 'spare' || strtolower($status) === 'retired') {
            $changes[] = "Assignment cleared because asset is {$status}";
        }

        $activityLog = !empty($changes)
            ? implode("; ", $changes)
            : "Asset updated by {$change_by}";

        $hist = $conn->prepare("
            INSERT INTO tbl_user_history
            (details_id, assigned_name, assign_before, status, location, notes, changed_by, activity_logs)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $hist->bind_param(
            "isssssss",
            $details_id,
            $assignNow,
            $assignBefore,
            $status,
            $location,
            $notes,
            $change_by,
            $activityLog
        );

        $hist->execute();
        $hist->close();

        $conn->commit();

        Response::done([], "Asset updated successfully");

    } catch (Exception $e) {
        $conn->rollback();
        Response::error([], $e->getMessage());
    }
}