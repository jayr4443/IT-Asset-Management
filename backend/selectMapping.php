<?php
include '../services/action_handle.php';

// -------------------------
// INSERT NEW RECORD with duplicate check
// -------------------------
function selectMapping($conn){
    $tab = $_POST['tab'] ?? '';
    $fields = $_POST['fields'] ?? [];

    if (!$tab || empty($fields)) {
        Response::error([], "Missing data.");
        exit;
    }

    $now = date("Y-m-d H:i:s");

    switch ($tab) {
        case "Processor":
            $checkSql = "SELECT COUNT(*) as cnt FROM tbl_processor WHERE processor_model=? AND cores=?";
            $checkStmt = $conn->prepare($checkSql);
            $checkStmt->bind_param("ss", $fields['Processor Model'], $fields['Cores']);
            $checkStmt->execute();
            $result = $checkStmt->get_result()->fetch_assoc();

            if ($result['cnt'] > 0) {
                Response::error([], "Duplicate Processor entry.");
                exit;
            }

            $sql = "INSERT INTO tbl_processor (processor_model, cores, processor_dtc) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $fields['Processor Model'], $fields['Cores'], $now);
            break;

        case "GPU":
            $checkSql = "SELECT COUNT(*) as cnt FROM tbl_gpu WHERE gpu_model=? AND memory=?";
            $checkStmt = $conn->prepare($checkSql);
            $checkStmt->bind_param("ss", $fields['GPU Model'], $fields['Memory']);
            $checkStmt->execute();
            $result = $checkStmt->get_result()->fetch_assoc();

            if ($result['cnt'] > 0) {
                Response::error([], "Duplicate GPU entry.");
                exit;
            }

            $sql = "INSERT INTO tbl_gpu (gpu_model, memory, gpu_dtc) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $fields['GPU Model'], $fields['Memory'], $now);
            break;

        case "RAM":
            $checkSql = "SELECT COUNT(*) as cnt FROM tbl_ram WHERE ram_size=? AND ram_type=?";
            $checkStmt = $conn->prepare($checkSql);
            $checkStmt->bind_param("ss", $fields['RAM Size'], $fields['Type']);
            $checkStmt->execute();
            $result = $checkStmt->get_result()->fetch_assoc();

            if ($result['cnt'] > 0) {
                Response::error([], "Duplicate RAM entry.");
                exit;
            }

            $sql = "INSERT INTO tbl_ram (ram_size, ram_type, ram_dtc) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $fields['RAM Size'], $fields['Type'], $now);
            break;

        case "SSD":
            $checkSql = "SELECT COUNT(*) as cnt FROM tbl_ssd WHERE ssd_model=? AND ssd_capacity=?";
            $checkStmt = $conn->prepare($checkSql);
            $checkStmt->bind_param("ss", $fields['SSD Model'], $fields['Capacity']);
            $checkStmt->execute();
            $result = $checkStmt->get_result()->fetch_assoc();

            if ($result['cnt'] > 0) {
                Response::error([], "Duplicate SSD entry.");
                exit;
            }

            $sql = "INSERT INTO tbl_ssd (ssd_model, ssd_capacity, ssd_dtc) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $fields['SSD Model'], $fields['Capacity'], $now);
            break;

        case "HDD":
            $checkSql = "SELECT COUNT(*) as cnt FROM tbl_hdd WHERE hdd_model=? AND hdd_capacity=?";
            $checkStmt = $conn->prepare($checkSql);
            $checkStmt->bind_param("ss", $fields['HDD Model'], $fields['Capacity']);
            $checkStmt->execute();
            $result = $checkStmt->get_result()->fetch_assoc();

            if ($result['cnt'] > 0) {
                Response::error([], "Duplicate HDD entry.");
                exit;
            }

            $sql = "INSERT INTO tbl_hdd (hdd_model, hdd_capacity, hdd_dtc) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $fields['HDD Model'], $fields['Capacity'], $now);
            break;

        case "SoftwareApp":
            $checkSql = "SELECT COUNT(*) as cnt FROM tbl_softwareapp WHERE software_name=? AND software_email=?";
            $checkStmt = $conn->prepare($checkSql);
            $checkStmt->bind_param("ss", $fields['Software Name'], $fields['Version']);
            $checkStmt->execute();
            $result = $checkStmt->get_result()->fetch_assoc();

            if ($result['cnt'] > 0) {
                Response::error([], "Duplicate Software entry.");
                exit;
            }

            $sql = "INSERT INTO tbl_softwareapp (software_name, software_email, software_subscription, software_contract, expiration_date, software_dtc, software_reseller)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssss", $fields['Software Name'], $fields['Email'], $fields['Subscription ID'], $fields['Contract'], $fields['Expiration Date'], $now, $fields['Reseller']);
            break;
case "Vendor":
    // Use vendor_name + location + contact_person for duplicate check
    $checkSql = "SELECT COUNT(*) as cnt 
                 FROM tbl_vendor 
                 WHERE vendor_name=? AND vendor_location=? AND contact_person=?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param(
        "sss", 
        $fields['Vendor Name'], 
        $fields['Location'], 
        $fields['Contact Person']
    );
    $checkStmt->execute();
    $result = $checkStmt->get_result()->fetch_assoc();

    if ($result['cnt'] > 0) {
        Response::error([], "Duplicate Vendor entry.");
        exit;
    }

    // Insert all Vendor fields
    $sql = "INSERT INTO tbl_vendor 
            (vendor_name, vendor_location, contact_person, contact_no, contact_email, telephone, vendor_dtc) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssssss",
        $fields['Vendor Name'],
        $fields['Location'],
        $fields['Contact Person'],
        $fields['Contact No.'],
        $fields['Contact Email'],
        $fields['Telephone'],
        $now
    );
    break;

        default:
            Response::error([], "Unknown tab: $tab");
            exit;
    }

    if ($stmt->execute()) {
        $insertId = $conn->insert_id;
        Response::done(["id" => $insertId], "Saved successfully.");
    } else {
        Response::error([], "Insert failed: " . $stmt->error);
    }
    exit;
}

// -------------------------
// GET TABLE DATA
// -------------------------
function getAssets($conn){
    header('Content-Type: application/json');
    $tab = $_POST['tab'] ?? '';

    $tables = [
        "Employee"    => "SELECT id, fullname, department, empid FROM vw_employee",
        "Processor"   => "SELECT processor_id, processor_model, cores FROM tbl_processor",
        "GPU"         => "SELECT gpu_id, gpu_model, memory FROM tbl_gpu",
        "RAM"         => "SELECT ram_id, ram_size, ram_type FROM tbl_ram",
        "SSD"         => "SELECT ssd_id, ssd_capacity, ssd_model FROM tbl_ssd",
        "HDD"         => "SELECT hdd_id, hdd_capacity, hdd_model FROM tbl_hdd",
        "SoftwareApp" => "SELECT softwareapp_id, software_name, software_email, software_subscription, software_contract, expiration_date, software_reseller FROM tbl_softwareapp",
        "Vendor"      => "SELECT vendor_id, vendor_name, vendor_location, vendor_id, contact_person, contact_no, contact_email, telephone FROM tbl_vendor"
    ];

    if (!isset($tables[$tab])) {
        Response::error([], "Unknown table: " . $tab);
        exit;
    }

    $sql = $tables[$tab];
    $result = $conn->query($sql);
    if (!$result) Response::error([], "Query failed: " . $conn->error);

    $rows = [];
    while ($row = $result->fetch_assoc()) $rows[] = $row;

    Response::done($rows, "Data loaded.");
    exit;
}

// -------------------------
// UPDATE RECORD
// -------------------------
function updateMapping($conn){
    $tab = $_POST['tab'] ?? '';
    $id = $_POST['id'] ?? '';
    $fields = $_POST['fields'] ?? [];

    if (!$tab || !$id || empty($fields)) {
        Response::error([], "Missing update data.");
        exit;
    }

    $now = date("Y-m-d H:i:s");
    $updateSql = "";
    $updateParams = [];
    $paramTypes = "";

    switch ($tab) {
        case "Processor":
            // Check for duplicates (excluding current ID)
            $checkSql = "SELECT COUNT(*) as cnt FROM tbl_processor WHERE processor_model=? AND cores=? AND processor_id!=?";
            $checkStmt = $conn->prepare($checkSql);
            $checkStmt->bind_param("ssi", $fields['Processor Model'], $fields['Cores'], $id);
            $checkStmt->execute();
            $result = $checkStmt->get_result()->fetch_assoc();
            if ($result['cnt'] > 0) {
                Response::error([], "Duplicate Processor entry.");
                exit;
            }
            $updateSql = "UPDATE tbl_processor SET processor_model=?, cores=?, processor_dtc=? WHERE processor_id=?";
            $updateParams = [$fields['Processor Model'], $fields['Cores'], $now, $id];
            $paramTypes = "sssi";
            break;

        case "GPU":
            $checkSql = "SELECT COUNT(*) as cnt FROM tbl_gpu WHERE gpu_model=? AND memory=? AND gpu_id!=?";
            $checkStmt = $conn->prepare($checkSql);
            $checkStmt->bind_param("ssi", $fields['GPU Model'], $fields['Memory'], $id);
            $checkStmt->execute();
            $result = $checkStmt->get_result()->fetch_assoc();
            if ($result['cnt'] > 0) {
                Response::error([], "Duplicate GPU entry.");
                exit;
            }
            $updateSql = "UPDATE tbl_gpu SET gpu_model=?, memory=?, gpu_dtc=? WHERE gpu_id=?";
            $updateParams = [$fields['GPU Model'], $fields['Memory'], $now, $id];
            $paramTypes = "sssi";
            break;

        case "RAM":
            $checkSql = "SELECT COUNT(*) as cnt FROM tbl_ram WHERE ram_size=? AND ram_type=? AND ram_id!=?";
            $checkStmt = $conn->prepare($checkSql);
            $checkStmt->bind_param("ssi", $fields['RAM Size'], $fields['Type'], $id);
            $checkStmt->execute();
            $result = $checkStmt->get_result()->fetch_assoc();
            if ($result['cnt'] > 0) {
                Response::error([], "Duplicate RAM entry.");
                exit;
            }
            $updateSql = "UPDATE tbl_ram SET ram_size=?, ram_type=?, ram_dtc=? WHERE ram_id=?";
            $updateParams = [$fields['RAM Size'], $fields['Type'], $now, $id];
            $paramTypes = "sssi";
            break;

        case "SSD":
            $checkSql = "SELECT COUNT(*) as cnt FROM tbl_ssd WHERE ssd_model=? AND ssd_capacity=? AND ssd_id!=?";
            $checkStmt = $conn->prepare($checkSql);
            $checkStmt->bind_param("ssi", $fields['SSD Model'], $fields['Capacity'], $id);
            $checkStmt->execute();
            $result = $checkStmt->get_result()->fetch_assoc();
            if ($result['cnt'] > 0) {
                Response::error([], "Duplicate SSD entry.");
                exit;
            }
            $updateSql = "UPDATE tbl_ssd SET ssd_model=?, ssd_capacity=?, ssd_dtc=? WHERE ssd_id=?";
            $updateParams = [$fields['SSD Model'], $fields['Capacity'], $now, $id];
            $paramTypes = "sssi";
            break;

        case "HDD":
            $checkSql = "SELECT COUNT(*) as cnt FROM tbl_hdd WHERE hdd_model=? AND hdd_capacity=? AND hdd_id!=?";
            $checkStmt = $conn->prepare($checkSql);
            $checkStmt->bind_param("ssi", $fields['HDD Model'], $fields['Capacity'], $id);
            $checkStmt->execute();
            $result = $checkStmt->get_result()->fetch_assoc();
            if ($result['cnt'] > 0) {
                Response::error([], "Duplicate HDD entry.");
                exit;
            }
            $updateSql = "UPDATE tbl_hdd SET hdd_model=?, hdd_capacity=?, hdd_dtc=? WHERE hdd_id=?";
            $updateParams = [$fields['HDD Model'], $fields['Capacity'], $now, $id];
            $paramTypes = "sssi";
            break;

case "SoftwareApp":
    $checkSql = "SELECT COUNT(*) as cnt 
                 FROM tbl_softwareapp 
                 WHERE software_name=? AND software_email=? AND softwareapp_id!=?";
                 
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param(
        "ssi",
        $fields['Software Name'],
        $fields['Email'],
        $id
    );
    $checkStmt->execute();

    $result = $checkStmt->get_result()->fetch_assoc();
    if ($result['cnt'] > 0) {
        Response::error([], "Duplicate Software entry.");
        exit;
    }

    // Handle "Present" expiration
    $expiration = $fields['Expiration Date'] ?? null;
    if (strtolower($expiration) === "present" || empty($expiration)) {
        $expiration = null;
    }

    $updateSql = "UPDATE tbl_softwareapp SET 
                    software_name=?, 
                    software_email=?, 
                    software_subscription=?, 
                    software_contract=?, 
                    expiration_date=?, 
                    software_reseller=?, 
                    software_dtc=? 
                  WHERE softwareapp_id=?";

    $updateParams = [
        $fields['Software Name'],
        $fields['Email'],
        $fields['Subscription ID'] ?? '',
        $fields['Contract'] ?? '',
        $expiration,
        $fields['Reseller'] ?? '',
        $now,
        $id
    ];

    $paramTypes = "sssssssi";
    break;

        case "Vendor":
            $checkSql = "SELECT COUNT(*) as cnt FROM tbl_vendor WHERE vendor_name=? AND vendor_location=? AND contact_person=? AND vendor_id!=?";
            $checkStmt = $conn->prepare($checkSql);
            $checkStmt->bind_param(
                "sssi", 
                $fields['Vendor Name'], 
                $fields['Location'], 
                $fields['Contact Person'], 
                $id
            );
            $checkStmt->execute();
            $result = $checkStmt->get_result()->fetch_assoc();
            if ($result['cnt'] > 0) {
                Response::error([], "Duplicate Vendor entry.");
                exit;
            }
            $updateSql = "UPDATE tbl_vendor 
                          SET vendor_name=?, vendor_location=?, contact_person=?, contact_no=?, contact_email=?, telephone=?, vendor_dtc=? 
                          WHERE vendor_id=?";
            $updateParams = [
                $fields['Vendor Name'],
                $fields['Location'],
                $fields['Contact Person'] ?? '',
                $fields['Contact No.'] ?? '',
                $fields['Contact Email'] ?? '',
                $fields['Telephone'] ?? '',
                $now,
                $id
            ];
            $paramTypes = "sssssssi";
            break;

        default:
            Response::error([], "Unknown tab: $tab");
            exit;
    }

    // Execute the update
    $stmt = $conn->prepare($updateSql);
    $stmt->bind_param($paramTypes, ...$updateParams);

    if ($stmt->execute()) {
        Response::done([], "Updated successfully.");
    } else {
        Response::error([], "Update failed: " . $stmt->error);
    }

    exit;
}

// -------------------------
// DELETE RECORD
// -------------------------
function deleteMapping($conn){
    $tab = $_POST['tab'] ?? '';
    $id = $_POST['id'] ?? '';

    if (!$tab || !$id) Response::error([], "Missing delete ID.");

    switch ($tab) {
        case "Processor": $sql = "DELETE FROM tbl_processor WHERE processor_id=?"; break;
        case "GPU": $sql = "DELETE FROM tbl_gpu WHERE gpu_id=?"; break;
        case "RAM": $sql = "DELETE FROM tbl_ram WHERE ram_id=?"; break;
        case "SSD": $sql = "DELETE FROM tbl_ssd WHERE ssd_id=?"; break;
        case "HDD": $sql = "DELETE FROM tbl_hdd WHERE hdd_id=?"; break;
        case "SoftwareApp": $sql = "DELETE FROM tbl_softwareapp WHERE softwareapp_id=?"; break;
        case "Vendor": $sql = "DELETE FROM tbl_vendor WHERE vendor_id=?"; break;
        default: Response::error([], "Unknown tab: $tab"); exit;
    }

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        Response::done([], "Deleted successfully.");
    } else {
        Response::error([], "Delete failed: " . $stmt->error);
    }
    exit;
}
