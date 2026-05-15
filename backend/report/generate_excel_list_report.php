<?php
require '../../vendor/autoload.php';
require '../../services/database_connection.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// ==============================
// RECEIVE FILTERS
// ==============================
$reportType = $_POST['report_type'] ?? 'list';
$title   = trim($_POST['title'] ?? '');
$assetTag   = trim($_POST['asset_tag'] ?? '');
$fromDate   = trim($_POST['from_date'] ?? '');
$toDate     = trim($_POST['to_date'] ?? '');

// ==============================
// INIT
// ==============================
$params = [];
$types  = "";

// ==============================
// BUILD SQL BASED ON CATEGORY
// ==============================
$sql = "";
$headers = [];

switch (strtolower($title)) {
    case "warranties":
        $sql = "SELECT a.transaction_no, a.asset_tag, vemp.fullname, vemp.department, td.warranty_date,
                       CASE 
                           WHEN td.warranty_date IS NULL THEN 'No Warranty Info'
                           WHEN td.warranty_date < CURDATE() THEN 'Expired'
                           ELSE CONCAT(DATEDIFF(td.warranty_date, CURDATE()), ' days left')
                       END AS warranty_status
                FROM tbl_details a
                LEFT JOIN tbl_dates td ON td.details_id = a.details_id
                LEFT JOIN vw_employee vemp ON vemp.fullname = a.assigned_to
                WHERE 1=1";
        $headers = ['Transaction No','Asset Tag','Employee','Department','Warranty Date','Warranty Status'];
        break;

    case "upgrades":
        $sql = "SELECT details_id, asset_tag, change_at, changed_by, processor_model, gpu_model, ram_size, ssd_capacity, hdd_capacity, os_version, os_license
                FROM vw_specs_history_device WHERE 1=1";
        $headers = ['Details ID','Asset Tag','Change Date','Changed By','Processor','GPU','RAM','SSD','HDD','OS Version','OS License'];
        break;

    case "licenses":
        $sql = "SELECT a.softwareapp_id, e.assigned_to, a.software_name, a.software_version, a.expiration_date
                FROM tbl_softwareapp a
                LEFT JOIN tbl_software_installed d ON d.software_id = a.softwareapp_id
                LEFT JOIN tbl_details e ON e.details_id = d.details_id
                WHERE 1=1";
        $headers = ['Software ID','Assigned To','Software Name','Version','Expiration Date'];
        break;

    case "deployed":
    case "spare":
    case "borrowed":
    case "reserved":
    case "retired":
    $sql = "SELECT a.transaction_no, a.asset_tag, tds.hostname, a.assigned_to, vemp.department, a.location, a.serial_number, cat.category_name, ty.type_name, a.status, 
      p.processor_model, g.gpu_model, r.ram_size, s.ssd_capacity, h.hdd_capacity, td.dtc_date
                FROM tbl_details a
                LEFT JOIN tbl_category cat ON cat.category_id = a.category_id
                LEFT JOIN tbl_type ty ON ty.type_id = a.type_id
                LEFT JOIN tbl_dates td ON td.details_id = a.details_id
                LEFT JOIN vw_employee vemp ON vemp.empid = a.assigned_empid
                LEFT JOIN tbl_devices_specs tds ON a.device_id = tds.device_id
                LEFT JOIN tbl_processor p ON tds.processor_id = p.processor_id
                LEFT JOIN tbl_gpu g ON tds.gpu_id = g.gpu_id
                LEFT JOIN tbl_ram r ON tds.ram_id = r.ram_id
                LEFT JOIN tbl_ssd s ON tds.ssd_id = s.ssd_id
                LEFT JOIN tbl_hdd h ON tds.hdd_id = h.hdd_id
                WHERE 1=1 AND LOWER(a.status) = LOWER(?)";
        $params[] = $title;
        $types .= "s";
        $headers = ['Transaction No','Asset Tag','Hostname','Employee','Department','Location','Serial No.','Category','Type','Status','Processor','GPU','RAM','SSD','HDD','DTC Date'];
        break;

    case "hardware":
    $sql = "SELECT a.transaction_no, a.asset_tag, tds.hostname, a.assigned_to, vemp.department, a.location, a.serial_number, cat.category_name, ty.type_name, a.status, 
      p.processor_model, g.gpu_model, r.ram_size, s.ssd_capacity, h.hdd_capacity, td.dtc_date
                FROM tbl_details a
                LEFT JOIN tbl_category cat ON cat.category_id = a.category_id
                LEFT JOIN tbl_type ty ON ty.type_id = a.type_id
                LEFT JOIN tbl_dates td ON td.details_id = a.details_id
                LEFT JOIN vw_employee vemp ON vemp.empid = a.assigned_empid
                LEFT JOIN tbl_devices_specs tds ON a.device_id = tds.device_id
                LEFT JOIN tbl_processor p ON tds.processor_id = p.processor_id
                LEFT JOIN tbl_gpu g ON tds.gpu_id = g.gpu_id
                LEFT JOIN tbl_ram r ON tds.ram_id = r.ram_id
                LEFT JOIN tbl_ssd s ON tds.ssd_id = s.ssd_id
                LEFT JOIN tbl_hdd h ON tds.hdd_id = h.hdd_id
                WHERE 1=1 AND LOWER(cat.category_name) = LOWER(?)";
        $params[] = $title;
        $types .= "s";
        $headers = ['Transaction No','Asset Tag','Hostname','Employee','Department','Location','Serial No.','Category','Type','Status','Processor','GPU','RAM','SSD','HDD','DTC Date'];
        break;
    case "software":
    case "peripherals":
        $sql = "SELECT a.transaction_no, a.asset_tag, a.assigned_to, vemp.department, a.location, a.model, a.serial_number,  cat.category_name, ty.type_name, a.status, td.dtc_date
                FROM tbl_details a
                LEFT JOIN tbl_category cat ON cat.category_id = a.category_id
                LEFT JOIN tbl_type ty ON ty.type_id = a.type_id
                LEFT JOIN tbl_dates td ON td.details_id = a.details_id
                LEFT JOIN vw_employee vemp ON vemp.empid = a.assigned_empid
                WHERE 1=1 AND LOWER(cat.category_name) = LOWER(?)";
        $params[] = $title;
        $types .= "s";
        $headers = ['Transaction No','Asset Tag','Employee','Department','Location','Model','Serial No.','Category','Type','Status','DTC Date'];
        break;
    case "all":
    default:
        $sql = "SELECT a.transaction_no, a.asset_tag, vemp.fullname, vemp.department, cat.category_name, ty.type_name, a.status, td.dtc_date, td.warranty_date,
                       CASE WHEN td.dtc_date IS NULL THEN '-' ELSE CONCAT(TIMESTAMPDIFF(YEAR, td.dtc_date, CURDATE()), ' years') END AS device_age
                FROM tbl_details a
                LEFT JOIN tbl_category cat ON cat.category_id = a.category_id
                LEFT JOIN tbl_type ty ON ty.type_id = a.type_id
                LEFT JOIN tbl_dates td ON td.details_id = a.details_id
                LEFT JOIN vw_employee vemp ON vemp.fullname = a.assigned_to
                WHERE 1=1";
        $headers = ['Transaction No','Asset Tag','Employee','Department','Category','Type','DTC Date','Warranty Date','Device Age'];
        break;
}

// ==============================
// APPLY COMMON FILTERS
// ==============================
if (!empty($assetTag)) {
    $sql .= " AND a.asset_tag LIKE ?";
    $params[] = "%$assetTag%";
    $types .= "s";
}

if (!empty($fromDate) && !empty($toDate)) {
    $fromDateTime = $fromDate . " 00:00:00";
    $toDateTime   = $toDate . " 23:59:59";
    if ($fromDateTime > $toDateTime) {
        [$fromDateTime, $toDateTime] = [$toDateTime, $fromDateTime];
    }
    $sql .= " AND td.purchase_date BETWEEN ? AND ?";
    $params[] = $fromDateTime;
    $params[] = $toDateTime;
    $types .= "ss";
} elseif (!empty($fromDate)) {
    $sql .= " AND td.purchase_date >= ?";
    $params[] = $fromDate . " 00:00:00";
    $types .= "s";
} elseif (!empty($toDate)) {
    $sql .= " AND td.purchase_date <= ?";
    $params[] = $toDate . " 23:59:59";
    $types .= "s";
}

$sql .= " ORDER BY a.asset_tag ASC LIMIT 500";

// ==============================
// EXECUTE QUERY
// ==============================
$stmt = $conn->prepare($sql);
if (!$stmt) die("SQL Error: " . $conn->error);

if (!empty($params)) $stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

// ==============================
// CREATE EXCEL
// ==============================
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// SET HEADERS
$col = 'A';
foreach ($headers as $header) {
    $sheet->setCellValue($col.'1', $header);
    $sheet->getColumnDimension($col)->setAutoSize(true);
    $col++;
}

// SET ROWS
$row = 2;
while ($data = $result->fetch_assoc()) {
    $sheet->fromArray(array_values($data), null, "A$row");
    $row++;
}

// ==============================
// DOWNLOAD EXCEL
// ==============================
$filename = "Asset_Report_" . date("Ymd_His") . ".xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
