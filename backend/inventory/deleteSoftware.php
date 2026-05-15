<?php
include '../../services/action_handle.php';

// =========================
// Delete Software Function
// =========================
function deleteInstalledSoftware($conn)
{
    if (!isset($_POST['installed_id'])) {
        Response::error([], "Missing installed ID");
        return;
    }

    $installed_id = intval($_POST['installed_id']);

    $stmt = $conn->prepare(
        "DELETE FROM tbl_software_installed WHERE installed_id = ?"
    );

    if (!$stmt) {
        Response::error([], "Prepare failed: " . $conn->error);
        return;
    }

    $stmt->bind_param("i", $installed_id);

    if ($stmt->execute()) {
        Response::done([], "Software deleted successfully");
    } else {
        Response::error([], "Delete failed: " . $stmt->error);
    }

    $stmt->close();
}

// =========================
// Add Installed Software
// =========================
function addSoftwareInstalled($conn)
{
    $details_id = isset($_POST['details_id']) ? intval($_POST['details_id']) : 0;
    $software_id = isset($_POST['software_id']) ? intval($_POST['software_id']) : 0;
    $dtc = isset($_POST['dtc']) ? $_POST['dtc'] : '';

    if ($details_id <= 0 || $software_id <= 0 || empty($dtc)) {
        Response::error([], "Invalid input data.");
        return;
    }

    // Check if already installed
    $check = $conn->prepare(
        "SELECT installed_id FROM tbl_software_installed WHERE details_id = ? AND software_id = ?"
    );
    $check->bind_param("ii", $details_id, $software_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $check->close();
        Response::info([], "This software is already installed for this asset.");
        return;
    }
    $check->close();

    // Insert record
    $stmt = $conn->prepare(
        "INSERT INTO tbl_software_installed (details_id, software_id, dtc) VALUES (?, ?, ?)"
    );
    $stmt->bind_param("iis", $details_id, $software_id, $dtc);

    if ($stmt->execute()) {
        $insertedId = $stmt->insert_id;
        $stmt->close();
        Response::done(["installed_id" => $insertedId], "Software installed successfully.");
    } else {
        $stmt->close();
        Response::error([], "Failed to install software. Please try again.");
    }
}
