<?php
include '../../services/action_handle.php';

$conn->begin_transaction();

function deleteAsset($conn)
{ 
    try {
    $details_id = $_POST['details_id'] ?? null;
    $no_specs = isset($_POST['no_specs']) ? (int)$_POST['no_specs'] : 1;

    if (!$details_id) {
        Response::error([], "Asset ID is required");
    }

    // Delete from tbl_dates
    $stmt = $conn->prepare("DELETE FROM tbl_dates WHERE details_id = ?");
    $stmt->bind_param("i", $details_id);
    $stmt->execute();
    $stmt->close();

    if ($no_specs === 0) {
        // Delete from tbl_devices_specs if asset has specs
        $stmt = $conn->prepare("DELETE FROM tbl_devices_specs WHERE details_id = ?");
        $stmt->bind_param("i", $details_id);
        $stmt->execute();
        $stmt->close();
    }

    // Delete from tbl_details
    $stmt = $conn->prepare("DELETE FROM tbl_details WHERE details_id = ?");
    $stmt->bind_param("i", $details_id);
    $stmt->execute();
    $stmt->close();

    $conn->commit();
    Response::done([], "Asset deleted successfully");

} catch (Exception $e) {
    $conn->rollback();
    Response::error([], $e->getMessage());
}
}
