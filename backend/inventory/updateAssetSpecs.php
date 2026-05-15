<?php
include '../../services/action_handle.php';

function updateSpecs($conn)
{
    header('Content-Type: application/json');
    session_start();

    function cleanFK($val) {
        if ($val === "" || $val === null || $val === "null") return null;
        if (!is_numeric($val)) return null;
        return (int)$val;
    }

    $hostname     = $_POST['hostname'] ?? null;
    $details_id   = $_POST['details_id'] ?? null;
    $device_id    = $_POST['device_id'] ?? null;

    $processor_id = cleanFK($_POST['processor_id'] ?? null);
    $gpu_id       = cleanFK($_POST['gpu_id'] ?? null);
    $ram_id       = cleanFK($_POST['ram_id'] ?? null);
    $ssd_id       = cleanFK($_POST['ssd_id'] ?? null);
    $hdd_id       = cleanFK($_POST['hdd_id'] ?? null);

    $os_version   = $_POST['os_version'] ?? null;
    $os_license   = $_POST['os_license'] ?? null;

    $changed_by   = $_POST['changed_by'] ?? "Unknown";

    if (!$device_id) {
        Response::error([], "Missing device ID");
        return;
    }

    $conn->begin_transaction();

    try {

        // =========================
        // CHECK EXISTING ROW
        // =========================
        $stmt = $conn->prepare("
            SELECT *
            FROM tbl_devices_specs
            WHERE device_id = ?
            LIMIT 1
            FOR UPDATE
        ");
        $stmt->bind_param("i", $device_id);
        $stmt->execute();
        $old = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        // =========================
        // FORCE ALL FIELDS (IMPORTANT)
        // =========================
        $final = [
            'hostname'     => $hostname,
            'processor_id' => $processor_id,
            'gpu_id'       => $gpu_id,
            'ram_id'       => $ram_id,
            'ssd_id'       => $ssd_id,
            'hdd_id'       => $hdd_id,
            'os_version'   => $os_version,
            'os_license'   => $os_license
        ];

        // =========================
        // INSERT IF NOT EXISTS
        // =========================
        if (!$old) {

            $stmt = $conn->prepare("
                INSERT INTO tbl_devices_specs
                (hostname, details_id, device_id, processor_id, gpu_id, ram_id, ssd_id, hdd_id, os_version, os_license)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->bind_param(
                "siiiiiiiss",
                $final['hostname'],
                $details_id,
                $device_id,
                $final['processor_id'],
                $final['gpu_id'],
                $final['ram_id'],
                $final['ssd_id'],
                $final['hdd_id'],
                $final['os_version'],
                $final['os_license']
            );

            $stmt->execute();
            $stmt->close();

            $conn->commit();

            Response::done(['changed' => true], "Inserted successfully");
            return;
        }

        // =========================
        // UPDATE IF EXISTS
        // =========================
        $stmt = $conn->prepare("
            UPDATE tbl_devices_specs
            SET hostname=?,
                processor_id=?,
                gpu_id=?,
                ram_id=?,
                ssd_id=?,
                hdd_id=?,
                os_version=?,
                os_license=?
            WHERE device_id=?
        ");

        $stmt->bind_param(
            "siiiiissi",
            $final['hostname'],
            $final['processor_id'],
            $final['gpu_id'],
            $final['ram_id'],
            $final['ssd_id'],
            $final['hdd_id'],
            $final['os_version'],
            $final['os_license'],
            $device_id
        );

        $stmt->execute();
        $stmt->close();

        $conn->commit();

        Response::done(
            ['changed' => true],
            "Updated successfully"
        );

    } catch (Exception $e) {
        $conn->rollback();
        Response::error([], $e->getMessage());
    }
}

function getSpecsAdditional($conn) {
    try {
        $data = [];

        // RAM
        $resultRam = $conn->query("SELECT ram_id, ram_size FROM tbl_ram");
        if ($resultRam) {
            $data['ram'] = $resultRam->fetch_all(MYSQLI_ASSOC);
            $resultRam->free();
        } else {
            $data['ram'] = [];
        }

        // SSD
        $resultSsd = $conn->query("SELECT ssd_id, ssd_capacity FROM tbl_ssd");
        if ($resultSsd) {
            $data['ssd'] = $resultSsd->fetch_all(MYSQLI_ASSOC);
            $resultSsd->free();
        } else {
            $data['ssd'] = [];
        }

        // HDD
        $resultHdd = $conn->query("SELECT hdd_id, hdd_capacity FROM tbl_hdd");
        if ($resultHdd) {
            $data['hdd'] = $resultHdd->fetch_all(MYSQLI_ASSOC);
            $resultHdd->free();
        } else {
            $data['hdd'] = [];
        }

        // Check if anything was returned
        if (empty($data['ram']) && empty($data['ssd']) && empty($data['hdd'])) {
            Response::info([], "No specs found.");
        } else {
            Response::done($data, "Specs loaded successfully.");
        }
    } catch (Exception $e) {
        Response::error([], "Failed to load specs: " . $e->getMessage());
    }
}

function insertAdditionalSpecs($conn)
{
    $rows = json_decode($_POST['data'] ?? '[]', true);

    if (empty($rows)) {
        Response::error([], "No additional specs to insert.");
        return;
    }

    try {

        $stmt = $conn->prepare("
            INSERT INTO tbl_additional_specs
            (
                details_id,
                ram_id,
                ssd_id,
                hdd_id,
                remarks,
                handle_by,
                created_at
            )
            VALUES (?, ?, ?, ?, ?, ?, NOW())
        ");

        if (!$stmt) {
            throw new Exception($conn->error);
        }

        foreach ($rows as $row) {

            $details_id = (int)$row['details_id'];

            $ram_id = !empty($row['ram_id'])
                ? (int)$row['ram_id']
                : null;

            $ssd_id = !empty($row['ssd_id'])
                ? (int)$row['ssd_id']
                : null;

            $hdd_id = !empty($row['hdd_id'])
                ? (int)$row['hdd_id']
                : null;

            $remarks = trim($row['remarks'] ?? '');

            $handle_by = trim($row['handle_by'] ?? 'Unknown');

            $stmt->bind_param(
                "iiiiss",
                $details_id,
                $ram_id,
                $ssd_id,
                $hdd_id,
                $remarks,
                $handle_by
            );

            if (!$stmt->execute()) {
                throw new Exception($stmt->error);
            }
        }

        $stmt->close();

        Response::done([], "Additional specs inserted successfully.");

    } catch (Exception $e) {

        Response::error([], $e->getMessage());
    }
}

function retrieveAdditionalSpecs($conn) {
    $details_id = isset($_POST['details_id']) ? (int)$_POST['details_id'] : 0;

    try {
        $sql = "
            SELECT id, details_id, ram_size, ssd_capacity, hdd_capacity, remarks, handle_by, created_at
            FROM vw_additional_specs
            WHERE details_id = ?
            ORDER BY created_at DESC
        ";
        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("i", $details_id);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        $stmt->close();

        Response::done($data, "Additional specs retrieved successfully.");
    } catch (Exception $e) {
        Response::error([], "Failed to retrieve additional specs: " . $e->getMessage());
    }
}

function updateAdditionalSpecs($conn) {
    $id        = $_POST['id'] ?? null;
    $ram_id    = $_POST['ram_id'] ?? null;
    $ssd_id    = $_POST['ssd_id'] ?? null;
    $hdd_id    = $_POST['hdd_id'] ?? null;
    $remarks   = $_POST['remarks'] ?? '';
    $handle_by = $_POST['handle_by'] ?? 'Unknown';

    if (!$id) {
        Response::error([], "Missing row ID");
        return;
    }

    $ram_id = is_numeric($ram_id) ? (int)$ram_id : null;
    $ssd_id = is_numeric($ssd_id) ? (int)$ssd_id : null;
    $hdd_id = is_numeric($hdd_id) ? (int)$hdd_id : null;

    $conn->begin_transaction();

    try {
        // FETCH CURRENT ADDITIONAL SPECS
        $stmt = $conn->prepare("SELECT * FROM tbl_additional_specs WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $additional = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$additional) throw new Exception("Additional specs row not found");

        $details_id = $additional['details_id'];
        $original = [
            'ram_id' => $additional['ram_id'],
            'ssd_id' => $additional['ssd_id'],
            'hdd_id' => $additional['hdd_id']
        ];

        $final = [
            'ram_id' => $ram_id ?? $original['ram_id'],
            'ssd_id' => $ssd_id ?? $original['ssd_id'],
            'hdd_id' => $hdd_id ?? $original['hdd_id']
        ];

        // DETERMINE CHANGED FIELDS (RAM, SSD, HDD only)
        $changes = [];
        foreach ($final as $col => $val) {
            if ($val !== $original[$col]) {
                $changes[$col] = $original[$col]; // store OLD value
            }
        }

        // INSERT HISTORY ONLY IF RAM/SSD/HDD CHANGED
        if (!empty($changes)) {
            $columns = ['details_id'];
            $placeholders = ['?'];
            $values = [$details_id];
            $types = 'i';

            // Only add RAM, SSD, HDD to history
            foreach ($changes as $col => $val) {
                $columns[] = $col;
                $placeholders[] = '?';
                $values[] = $val; // store old value
                $types .= 'i';
            }

            // Add metadata
            $columns[] = 'change_at';
            $placeholders[] = 'NOW()';
            $columns[] = 'changed_by';
            $placeholders[] = '?';
            $values[] = $handle_by;
            $types .= 's';

            $sql = "INSERT INTO tbl_devices_specs_history (" . implode(',', $columns) . ") VALUES (" . implode(',', $placeholders) . ")";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param($types, ...$values);
            $stmt->execute();
            $stmt->close();
        }

        // UPDATE ADDITIONAL SPECS
        $stmt = $conn->prepare("
            UPDATE tbl_additional_specs
            SET ram_id = ?, ssd_id = ?, hdd_id = ?, remarks = ?, handle_by = ?, created_at = NOW()
            WHERE id = ?
        ");
        $stmt->bind_param(
            "iiissi",
            $final['ram_id'],
            $final['ssd_id'],
            $final['hdd_id'],
            $remarks,
            $handle_by,
            $id
        );
        $stmt->execute();
        $stmt->close();

        $conn->commit();
        Response::done(
            ['changed' => !empty($changes)], 
            !empty($changes) ? "Additional specs updated successfully, history recorded" : "No changes detected"
        );

    } catch (Exception $e) {
        $conn->rollback();
        Response::error([], $e->getMessage());
    }
}



function deleteAdditionalSpecs($conn) {
    $id = $_POST['id'] ?? null; // use 'id' consistently

    if (!$id) {
        Response::error([], "Missing ID");
        return;
    }

    $conn->begin_transaction();

    try {
        // Check if record exists
        $stmt = $conn->prepare("SELECT * FROM tbl_additional_specs WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $record = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$record) {
            $conn->rollback();
            Response::error([], "Additional spec not found for deletion");
            return;
        }

        // Delete the record
        $stmt = $conn->prepare("DELETE FROM tbl_additional_specs WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        $conn->commit();
        Response::done(['deleted' => true], "Additional specs deleted successfully");

    } catch (Exception $e) {
        $conn->rollback();
        Response::error([], "Failed to delete additional specs: " . $e->getMessage());
    }
}
