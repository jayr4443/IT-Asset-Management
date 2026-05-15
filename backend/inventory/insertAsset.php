<?php
include '../../services/action_handle.php';

function makeDateTime($input)
{
    if (empty($input)) return null;
    if (strpos($input, 'T') !== false) {
        return str_replace("T", " ", $input) . ":00";
    }
    return $input . " 00:00:00";
}

function insertAsset($conn)
{
    // --- Collect Inputs ---
    $typeDropdown = $_POST['typeDropdown'] ?? '';
    $categoryDropdown = $_POST['categoryDropdown'] ?? '';
    $assetTag = $_POST['assetTag'] ?? '';
    $assignedTo = $_POST['assignedTo'] ?? '';
    $assignedEmpid = $_POST['assignedEmpid'] ?? '';
    $assetTypeDropdown = $_POST['assetTypeDropdown'] ?? '';

    $brandDropdown = $_POST['brandDropdown'] ?? '';
    $brandManual   = $_POST['brand'] ?? '';

    if (in_array($typeDropdown, [1, 2, 4])) {
        $brand = $brandDropdown;
    } else {
        $brand = $brandManual;
    }

    $model = $_POST['model'] ?? '';
    $serialNumber = $_POST['serialNumber'] ?? '';
    $macAddress = $_POST['macAddress'] ?? '';
    $value = floatval($_POST['value'] ?? 0);
    $location = $_POST['location'] ?? '';
    $status = $_POST['status'] ?? '';
    // $condition = $_POST['condition'] ?? '';
    $vendor = $_POST['vendor'] ?? '';
    $notes = $_POST['notes'] ?? '';

    $purchaseDate    = makeDateTime($_POST['purchaseDate'] ?? null);
    $warrantyDate    = makeDateTime($_POST['warrantyDate'] ?? null);
    $receiveDate     = makeDateTime($_POST['receiveDate'] ?? null);
    $deploymentDate  = makeDateTime($_POST['deploymentDate'] ?? null);

    if (!$typeDropdown || empty($assetTag)) {
        Response::error([], "Missing required data.");
        exit;
    }

   // 1️⃣ Get today's date in mdY format
$today = date('mdY'); // e.g., 03172026

// 2️⃣ Get last transaction number for today
$sqlLast = "SELECT transaction_no 
            FROM tbl_details 
            WHERE transaction_no LIKE ? 
            ORDER BY details_id DESC 
            LIMIT 1";
$stmtLast = $conn->prepare($sqlLast);
if (!$stmtLast) {
    die("Prepare failed: " . $conn->error);
}

$likePattern = $today . "%";
$stmtLast->bind_param("s", $likePattern);
$stmtLast->execute();
$stmtLast->store_result();
$stmtLast->bind_result($lastTransaction);

$series = 1; // default series if none exist today

if ($stmtLast->fetch() && $lastTransaction) {
    // Grab everything after the date part (dynamic length)
    $lastSeries = (int)substr($lastTransaction, strlen($today));
    $series = $lastSeries + 1;
}

$stmtLast->close();

// 3️⃣ Generate new transaction number
$transactionNo = $today . str_pad($series, 3, "0", STR_PAD_LEFT);

// 4️⃣ Example: Update a specific row (use $detailsId)
$sqlUpdate = "UPDATE tbl_details SET transaction_no = ? WHERE details_id = ?";
$stmtUpdate = $conn->prepare($sqlUpdate);
$stmtUpdate->bind_param("si", $transactionNo, $detailsId);
$stmtUpdate->execute();
$stmtUpdate->close();

    $transactionNo = $today . str_pad($series, 3, "0", STR_PAD_LEFT);

    // --- INSERT tbl_details ---
    $sql = "INSERT INTO tbl_details 
        (category_id, type_id, transaction_no, asset_tag, assigned_to, assigned_empid, brand, asset_type, model, serial_number, mac_address, value, location, status, vendor, notes)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if (!$stmt) Response::error([], "Prepare failed for details: " . $conn->error);

    $stmt->bind_param(
        "iissssssssdsssss",
        $categoryDropdown,
        $typeDropdown,
        $transactionNo,
        $assetTag,
        $assignedTo,
        $assignedEmpid,
        $brand,
        $assetTypeDropdown,
        $model,
        $serialNumber,
        $macAddress,
        $value,
        $location,
        $status,
        // $condition,
        $vendor,
        $notes
    );

    if (!$stmt->execute()) {
        Response::error([], "Insert details failed: " . $stmt->error);
        exit;
    }

    $detailsId = $conn->insert_id;
    $stmt->close();

    // --- INSERT tbl_dates ---
    $sqlDates = "INSERT INTO tbl_dates 
        (details_id, dtc_date, purchase_date, warranty_date, date_receive, date_deployment)
        VALUES (?, NOW(), ?, ?, ?, ?)";

    $stmtDates = $conn->prepare($sqlDates);
    if (!$stmtDates) Response::error([], "Prepare failed for dates: " . $conn->error);

    // details_id is integer -> 'i'
    $stmtDates->bind_param(
        "issss",
        $detailsId,
        $purchaseDate,
        $warrantyDate,
        $receiveDate,
        $deploymentDate
    );

    if (!$stmtDates->execute()) {
        Response::error([], "Insert dates failed: " . $stmtDates->error);
        exit;
    }

    $dateId = $conn->insert_id;
    $stmtDates->close();

    // --- INSERT tbl_devices_specs ---
    $deviceId = null;

    if (in_array($typeDropdown, [1, 2, 4])) {

        $hostname = $_POST['hostname'] ?? '';
        $processor = $_POST['processor'] ?? '';
        $gpu = $_POST['gpu'] ?? '';
        $ram = $_POST['ram'] ?? '';
        $ssd = $_POST['ssd'] ?? '';
        $hdd = $_POST['hdd'] ?? '';
        $osVersion = $_POST['osVersion'] ?? '';
        $osLicensekey = $_POST['osLicensekey'] ?? '';

        $sqlSpecs = "INSERT INTO tbl_devices_specs 
            (details_id, hostname, processor_id, gpu_id, ram_id, ssd_id, hdd_id, os_version, os_license)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmtSpecs = $conn->prepare($sqlSpecs);
        if (!$stmtSpecs) Response::error([], "Prepare failed for specs: " . $conn->error);

        $stmtSpecs->bind_param(
            "issssssss",
            $detailsId,
            $hostname,
            $processor,
            $gpu,
            $ram,
            $ssd,
            $hdd,
            $osVersion,
            $osLicensekey
        );

        if (!$stmtSpecs->execute()) {
            Response::error([], "Insert specs failed: " . $stmtSpecs->error);
            exit;
        }

        $deviceId = $conn->insert_id;
        $stmtSpecs->close();
    }

    // --- INSERT tbl_software_installed ---
    if (!empty($_POST['softwareApp'])) {

        $softwareApps = $_POST['softwareApp'];
        if (!is_array($softwareApps)) {
            $softwareApps = explode(',', $softwareApps);
        }

        $sqlSoftware = "INSERT INTO tbl_software_installed (details_id, software_id, dtc) 
                        VALUES (?, ?, NOW())";
        $stmtSoftware = $conn->prepare($sqlSoftware);
        if (!$stmtSoftware) Response::error([], "Prepare failed for software: " . $conn->error);

        foreach ($softwareApps as $softwareId) {

            $softwareId = (int)$softwareId;
            if ($softwareId <= 0) continue;

            $stmtSoftware->bind_param("ii", $detailsId, $softwareId);

            if (!$stmtSoftware->execute()) {
                Response::error([], "Insert software failed: " . $stmtSoftware->error);
                exit;
            }
        }

        $stmtSoftware->close();
    }

    // FOR EDIT 
    // --- UPDATE tbl_details with date_id and device_id ---
    $sqlUpdate = "UPDATE tbl_details SET date_id = ?, device_id = ? WHERE details_id = ?";
    $stmtUpdate = $conn->prepare($sqlUpdate);
    if (!$stmtUpdate) Response::error([], "Prepare failed for update: " . $conn->error);

    $stmtUpdate->bind_param("iii", $dateId, $deviceId, $detailsId);

    if (!$stmtUpdate->execute()) {
        Response::error([], "Update details failed: " . $stmtUpdate->error);
        exit;
    }
    $stmtUpdate->close();

    // --- INSERT INTO tbl_user_history for new asset ---
    $assignedBefore = 'No assigned before'; // new asset, no previous assigned
    $activityLogs = 'Initial asset creation';
    $changedBy = $_POST['changed_by'] ?? '';

    $histSql = "INSERT INTO tbl_user_history
        (details_id, assign_before, assigned_name, activity_logs, status, location, notes, changed_by)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmtHist = $conn->prepare($histSql);
    if (!$stmtHist) {
        Response::error([], "Prepare failed for user history: " . $conn->error);
        exit;
    }

    $stmtHist->bind_param(
        "isssssss",
        $detailsId,
        $assignedBefore,
        $assignedTo,
        $activityLogs,
        $status,
        $location,
        $notes,
        $changedBy
    );

    if (!$stmtHist->execute()) {
        Response::error([], "Insert user history failed: " . $stmtHist->error);
        exit;
    }
    $stmtHist->close();

    // --- SUCCESS RESPONSE ---
    Response::done([
        "details_id" => $detailsId,
        "date_id" => $dateId,
        "device_id" => $deviceId,
        "transaction_no" => $transactionNo
    ], "Asset saved successfully.");
}
