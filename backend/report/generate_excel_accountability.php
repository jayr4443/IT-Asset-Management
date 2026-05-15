<?php
require '../../vendor/autoload.php';
require '../../services/database_connection.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

// ============================== 
// GET POST PARAMETERS
// ==============================
$assetTag = isset($_POST['asset_tag']) ? trim($_POST['asset_tag']) : '';
$assigned_to = isset($_POST['assigned_to']) ? trim($_POST['assigned_to']) : '';
$fromDate = isset($_POST['from_date']) ? trim($_POST['from_date']) : '';
$toDate = isset($_POST['to_date']) ? trim($_POST['to_date']) : '';

// ============================== 
// BUILD SQL QUERY - Based on summary_asset structure
// ==============================
$sql = "
SELECT
    a.details_id,
    a.transaction_no,
    a.assigned_to,
    a.assigned_empid,
    vemp.department,
    vemp.position,
    a.asset_tag,
    b.hostname,
    a.brand,
    a.model,
    cat.category_name,
    ty.type_name,
    a.serial_number,
    a.`value`,
    a.location,
    a.`status`,
    a.vendor,
    a.notes,
    b.os_version,
    b.os_license,
    p.processor_model,
    g.gpu_model,
    r.ram_size,
    s.ssd_capacity,
    h.hdd_capacity,
    CASE
        WHEN s.ssd_capacity IS NULL AND h.hdd_capacity IS NULL THEN NULL
        WHEN s.ssd_capacity IS NULL THEN h.hdd_capacity
        WHEN h.hdd_capacity IS NULL THEN s.ssd_capacity
        ELSE CONCAT(s.ssd_capacity, ' + ', h.hdd_capacity)
    END AS storage,
    td.dtc_date,
    td.purchase_date,
    td.warranty_date,
    td.date_receive,
    td.date_deployment
FROM tbl_details a
LEFT JOIN tbl_devices_specs b ON b.details_id = a.details_id
LEFT JOIN tbl_processor p ON p.processor_id = b.processor_id
LEFT JOIN tbl_gpu g ON g.gpu_id = b.gpu_id
LEFT JOIN tbl_ram r ON r.ram_id = b.ram_id
LEFT JOIN tbl_ssd s ON s.ssd_id = b.ssd_id
LEFT JOIN tbl_hdd h ON h.hdd_id = b.hdd_id
LEFT JOIN tbl_category cat ON cat.category_id = a.category_id
LEFT JOIN tbl_type ty ON ty.type_id = a.type_id
LEFT JOIN tbl_dates td ON td.details_id = a.details_id
LEFT JOIN vw_employee vemp ON TRIM(LOWER(vemp.empid)) = TRIM(LOWER(a.assigned_empid))
WHERE 1=1

";

$params = [];
$types = "";

// ============================== 
// FILTER BY ASSET TAG
// ==============================
if (!empty($assetTag)) {
    $sql .= " AND a.asset_tag = ?";
    $params[] = $assetTag;
    $types .= "s";
}

// ============================== 
// FILTER BY EMPLOYEE NAME
// ==============================
// if (!empty($fullname)) {
//     $sql .= " AND (vemp.fullname LIKE ? OR a.assigned_to LIKE ?)";
//     $searchName = "%" . $fullname . "%";
//     $params[] = $searchName;
//     $params[] = $searchName;
//     $types .= "ss";
// }

// if (!empty($fromDate) && $fromDate !== '0000-00-00'
//  && !empty($toDate) && $toDate !== '0000-00-00') {

//     $fromDateTime = $fromDate . " 00:00:00";
//     $toDateTime   = $toDate . " 23:59:59";

//     if ($fromDateTime > $toDateTime) {
//         [$fromDateTime, $toDateTime] = [$toDateTime, $fromDateTime];
//     }

//     $sql .= " AND td.dtc_date BETWEEN ? AND ?";
//     $params[] = $fromDateTime;
//     $params[] = $toDateTime;
//     $types .= "ss";
// }


$sql .= " ORDER BY a.asset_tag ASC";

if (isset($_POST['debug'])) {
    echo "<pre>";
    echo "SQL:\n$sql\n\n";
    echo "Types: $types\n\n";
    echo "Params:\n";
    print_r($params);
    echo "</pre>";
    exit;
}
// ============================== 
// EXECUTE QUERY
// ==============================
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("SQL Error: " . $conn->error);
}

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

// ============================== 
// CHECK IF RESULTS EXIST
// ==============================
if ($result->num_rows === 0) {
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setCellValue('A1', 'No accountability records found for the specified criteria.');
    $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(12);
    
    $filename = "Asset_Accountability_Form_No_Data_" . date("Ymd_His") . ".xlsx";
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header('Cache-Control: max-age=0');
    
    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
}

// ============================== 
// CREATE EXCEL FOR EACH RECORD
// ==============================
$spreadsheet = new Spreadsheet();
$sheetIndex = 0;

while ($data = $result->fetch_assoc()) {
    if ($sheetIndex > 0) {
        $spreadsheet->createSheet();
    }
    $sheet = $spreadsheet->setActiveSheetIndex($sheetIndex);

    // Sanitize sheet title
    $sheetTitle = ($data['asset_tag'] !== '-') ? $data['asset_tag'] : "Record_" . ($sheetIndex + 1);
    $sheetTitle = preg_replace('/[\/\\\?\*\[\]:]/u', '', $sheetTitle);
    $sheet->setTitle(substr($sheetTitle, 0, 31));

    // ============================== 
    // QUERY PERIPHERALS FOR THIS ASSET
    // ==============================
    $peripherals = [
        'laptop_charger' => ['asset_tag' => 'N/A', 'brand_model' => 'N/A', 'serial' => 'N/A'],
        'laptop_bag' => ['color' => 'N/A'],
        'ups' => ['asset_tag' => 'N/A', 'brand_model' => 'N/A', 'serial' => 'N/A', 'value' => 0],
        'monitor' => ['asset_tag' => 'N/A', 'brand_model' => 'N/A', 'serial' => 'N/A', 'adapter_serial' => 'N/A', 'value' => 0],
        'android' => ['asset_tag' => 'N/A', 'brand_model' => 'N/A', 'charger_serial' => 'N/A', 'charger_brand_model' => 'N/A', 'case_color' => 'N/A', 'value' => 0],
        'mouse' => ['asset_tag' => 'N/A', 'brand_model' => 'N/A', 'serial' => 'N/A'],
        'keyboard' => ['asset_tag' => 'N/A', 'brand_model' => 'N/A', 'serial' => 'N/A'],
        'printer' => ['asset_tag' => 'N/A', 'brand_model' => 'N/A', 'serial' => 'N/A', 'value' => 0],
    ];

    // Query peripherals linked to the same employee/assignment
    $peripheralQuery = "
    SELECT DISTINCT
        a.asset_tag,
        ty.type_name,
        CONCAT(COALESCE(a.brand, ''), ' ', COALESCE(a.model, '')) AS brand_model,
        a.serial_number,
        a.value,
        a.notes
    FROM tbl_details a
    LEFT JOIN tbl_type ty ON ty.type_id = a.type_id
    WHERE a.assigned_to = ?
    AND ty.type_name IN ('Laptop Charger', 'Laptop Bag', 'UPS', 'Monitor', 'Android Device', 'Mouse', 'Keyboard', 'Printer')
    AND a.details_id != ?
    ";

    $pStmt = $conn->prepare($peripheralQuery);
    if ($pStmt) {
        $assignedTo = $data['assigned_to'];
        $detailsId = $data['details_id'];
        
        $pStmt->bind_param("si", $assignedTo, $detailsId);
        $pStmt->execute();
        $pResult = $pStmt->get_result();
        
        while ($pRow = $pResult->fetch_assoc()) {
            $typeName = strtolower(str_replace(' ', '_', $pRow['type_name']));
            $brandModel = trim($pRow['brand_model']);
            
            switch ($typeName) {
                case 'laptop_charger':
                    $peripherals['laptop_charger'] = [
                        'asset_tag' => $pRow['asset_tag'] ?? 'N/A',
                        'brand_model' => !empty($brandModel) ? $brandModel : 'N/A',
                        'serial' => $pRow['serial_number'] ?? 'N/A'
                    ];
                    break;
                    
                case 'laptop_bag':
                    $peripherals['laptop_bag'] = [
                        'color' => $pRow['notes'] ?? 'N/A'
                    ];
                    break;
                    
                case 'ups':
                    $peripherals['ups'] = [
                        'asset_tag' => $pRow['asset_tag'] ?? 'N/A',
                        'brand_model' => !empty($brandModel) ? $brandModel : 'N/A',
                        'serial' => $pRow['serial_number'] ?? 'N/A',
                        'value' => $pRow['value'] ?? 0
                    ];
                    break;
                    
                case 'monitor':
                    $peripherals['monitor'] = [
                        'asset_tag' => $pRow['asset_tag'] ?? 'N/A',
                        'brand_model' => !empty($brandModel) ? $brandModel : 'N/A',
                        'serial' => $pRow['serial_number'] ?? 'N/A',
                        'adapter_serial' => $pRow['notes'] ?? 'N/A',
                        'value' => $pRow['value'] ?? 0
                    ];
                    break;
                    
                case 'android_device':
                    $peripherals['android'] = [
                        'asset_tag' => $pRow['asset_tag'] ?? 'N/A',
                        'brand_model' => !empty($brandModel) ? $brandModel : 'N/A',
                        'charger_serial' => 'N/A',
                        'charger_brand_model' => 'N/A',
                        'case_color' => $pRow['notes'] ?? 'N/A',
                        'value' => $pRow['value'] ?? 0
                    ];
                    break;
                    
                case 'mouse':
                    $peripherals['mouse'] = [
                        'asset_tag' => $pRow['asset_tag'] ?? 'N/A',
                        'brand_model' => !empty($brandModel) ? $brandModel : 'N/A',
                        'serial' => $pRow['serial_number'] ?? 'N/A'
                    ];
                    break;
                    
                case 'keyboard':
                    $peripherals['keyboard'] = [
                        'asset_tag' => $pRow['asset_tag'] ?? 'N/A',
                        'brand_model' => !empty($brandModel) ? $brandModel : 'N/A',
                        'serial' => $pRow['serial_number'] ?? 'N/A'
                    ];
                    break;
                    
                case 'printer':
                    $peripherals['printer'] = [
                        'asset_tag' => $pRow['asset_tag'] ?? 'N/A',
                        'brand_model' => !empty($brandModel) ? $brandModel : 'N/A',
                        'serial' => $pRow['serial_number'] ?? 'N/A',
                        'value' => $pRow['value'] ?? 0
                    ];
                    break;
            }
        }
        $pStmt->close();
    }

    // ============================== 
    // HEADER SECTION
    // ==============================
    $sheet->mergeCells('A1:B3');
    $sheet->setCellValue('A1', 'CO BAN KIAT HARDWARE INC.');
    $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14)->getColor()->setARGB('FFFF0000');
    $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)
        ->setVertical(Alignment::VERTICAL_CENTER);

    $sheet->mergeCells('C1:D3');
    $companyInfo = "CO BAN KIAT HARDWARE INC.\nCo Ban Kiat Building II 231 Juan Luna St.\nBinondo Manila, 1006, Philippines\nT: (+632) 8749 8001 / (+632) 8243 1331\nF: (+632) 8743 9269 / (+632) 8241 6279\nwww.cbkhardware.com";
    $sheet->setCellValue('C1', $companyInfo);
    $sheet->getStyle('C1')->getAlignment()->setWrapText(true)
        ->setHorizontal(Alignment::HORIZONTAL_RIGHT)
        ->setVertical(Alignment::VERTICAL_TOP);
    $sheet->getStyle('C1')->getFont()->setSize(8);

    $sheet->getStyle('A1:D3')->getBorders()->getOutline()
        ->setBorderStyle(Border::BORDER_THIN);

    // ============================== 
    // TITLE
    // ==============================
    $sheet->mergeCells('A5:D5');
    $sheet->setCellValue('A5', 'ASSET ACCOUNTABILITY FORM');
    $sheet->getStyle('A5')->getFont()->setBold(true)->setSize(12);
    $sheet->getStyle('A5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('A5')->getFill()->setFillType(Fill::FILL_SOLID)
        ->getStartColor()->setARGB('FFD3D3D3');
    $sheet->getStyle('A5')->getBorders()->getAllBorders()
        ->setBorderStyle(Border::BORDER_THIN);

    // ============================== 
    // EMPLOYEE INFORMATION HEADER
    // ==============================
    $sheet->mergeCells('A6:D6');
    $sheet->setCellValue('A6', 'EMPLOYEE INFORMATION');
    $sheet->getStyle('A6')->getFont()->setBold(true)->setSize(10)->getColor()->setARGB('FFFFFFFF');
    $sheet->getStyle('A6')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('A6')->getFill()->setFillType(Fill::FILL_SOLID)
        ->getStartColor()->setARGB('FFFF0000');

    // ============================== 
    // EMPLOYEE INFORMATION
    // ==============================
    $row = 7;

    $assigned_to = ($data['assigned_to'] !== '-') ? $data['assigned_to'] : 'N/A';
    $position = ($data['position'] !== '-') ? $data['position'] : 'N/A';
    $department = ($data['department'] !== '-') ? $data['department'] : 'N/A';

    $employeeInfo = [
        ['Employee Name:', $assigned_to],
        ['Position:', $position],
        ['Department:', $department]
    ];

    foreach ($employeeInfo as $info) {
        $sheet->setCellValue("A$row", $info[0]);
        $sheet->mergeCells("B$row:D$row");
        $sheet->setCellValue("B$row", $info[1]);
        $sheet->getStyle("A$row")->getFont()->setBold(true);
        $sheet->getStyle("A$row:D$row")->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);
        $row++;
    }

    // ============================== 
    // ITEM DESCRIPTION HEADER
    // ==============================
    $sheet->mergeCells("A$row:D$row");
    $sheet->setCellValue("A$row", 'ITEM DESCRIPTION');
    $sheet->getStyle("A$row")->getFont()->setBold(true)->setSize(10)->getColor()->setARGB('FFFFFFFF');
    $sheet->getStyle("A$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle("A$row")->getFill()->setFillType(Fill::FILL_SOLID)
        ->getStartColor()->setARGB('FFFF0000');
    $row++;

    // ============================== 
    // ITEM DETAILS
    // ==============================
    $brand = ($data['brand'] !== '-') ? trim($data['brand']) : '';
    $model = ($data['model'] !== '-') ? trim($data['model']) : '';
    $brandModel = trim($brand . ' ' . $model);
    if (empty($brandModel)) {
        $brandModel = 'N/A';
    }

    $assetValue = isset($data['value']) && $data['value'] !== '-' && $data['value'] !== '' ? (float)$data['value'] : 0;

    $itemDetails = [
        ['Date of Deployment:', ($data['date_deployment'] !== '-' && !empty($data['date_deployment'])) ? $data['date_deployment'] : 'N/A'],
        ['Workstation Asset Tag:', ($data['asset_tag'] !== '-') ? $data['asset_tag'] : 'N/A'],
        ['Workstation Asset Value:', $assetValue],
        ['Workstation Type:', ($data['type_name'] !== '-') ? $data['type_name'] : 'N/A'],
        ['Workstation Brand/Model:', $brandModel],
        ['Workstation S/N:', ($data['serial_number'] !== '-') ? $data['serial_number'] : 'N/A'],
        ['Hostname:', ($data['hostname'] !== '-') ? $data['hostname'] : 'N/A'],
        ['Processor:', ($data['processor_model'] !== '-') ? $data['processor_model'] : 'N/A'],
        ['Storage:', ($data['storage'] !== '-') ? $data['storage'] : 'N/A'],
        ['Memory:', ($data['ram_size'] !== '-') ? $data['ram_size'] : 'N/A'],
        ['GPU:', ($data['gpu_model'] !== '-') ? $data['gpu_model'] : 'N/A'],
        ['Laptop Charger Asset Tag:', $peripherals['laptop_charger']['asset_tag']],
        ['Laptop Charger Brand/Model:', $peripherals['laptop_charger']['brand_model']],
        ['Laptop Charger S/N:', $peripherals['laptop_charger']['serial']],
        ['Laptop Bag/Color:', $peripherals['laptop_bag']['color']],
        ['UPS Asset Tag:', $peripherals['ups']['asset_tag']],
        ['UPS Asset Value:', $peripherals['ups']['value']],
        ['UPS Brand/Model:', $peripherals['ups']['brand_model']],
        ['UPS S/N:', $peripherals['ups']['serial']],
        ['Monitor Asset Tag:', $peripherals['monitor']['asset_tag']],
        ['Monitor Asset Value:', $peripherals['monitor']['value']],
        ['Monitor Brand/Model:', $peripherals['monitor']['brand_model']],
        ['Monitor S/N:', $peripherals['monitor']['serial']],
        ['Monitor Adapter S/N:', $peripherals['monitor']['adapter_serial']],
        ['Android Device Asset Tag:', $peripherals['android']['asset_tag']],
        ['Android Device Asset Value:', $peripherals['android']['value']],
        ['Android Device Brand/Model:', $peripherals['android']['brand_model']],
        ['Android Device Charger S/N:', $peripherals['android']['charger_serial']],
        ['Android Device Charger Brand/Model:', $peripherals['android']['charger_brand_model']],
        ['Android Device Case/Color:', $peripherals['android']['case_color']],
        ['Optical Mouse Asset Tag:', $peripherals['mouse']['asset_tag']],
        ['Optical Mouse Brand/Model:', $peripherals['mouse']['brand_model']],
        ['Optical Mouse S/N:', $peripherals['mouse']['serial']],
        ['Keyboard Asset Tag:', $peripherals['keyboard']['asset_tag']],
        ['Keyboard Brand/Model:', $peripherals['keyboard']['brand_model']],
        ['Keyboard S/N:', $peripherals['keyboard']['serial']],
        ['Office Printer Asset Tag:', $peripherals['printer']['asset_tag']],
        ['Office Printer Asset Value:', $peripherals['printer']['value']],
        ['Office Printer Brand/Model:', $peripherals['printer']['brand_model']],
        ['Office Printer S/N:', $peripherals['printer']['serial']],
        ['Others:', ($data['notes'] !== '-') ? $data['notes'] : 'N/A'],
    ];

    foreach ($itemDetails as $detail) {
        $sheet->setCellValue("A$row", $detail[0]);
        $sheet->mergeCells("B$row:D$row");
        $sheet->setCellValue("B$row", $detail[1]);
        $sheet->getStyle("A$row")->getFont()->setBold(true);
        $sheet->getStyle("A$row:D$row")->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        // Force left alignment for all values
        $sheet->getStyle("B$row:D$row")->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_LEFT)
            ->setVertical(Alignment::VERTICAL_CENTER);

        // Apply Peso format for value fields
        if (strpos($detail[0], 'Value:') !== false) {
            $sheet->getStyle("B$row")
                ->getNumberFormat()
                ->setFormatCode('"₱"#,##0.00');
        }

        $row++;
    }

    // ============================== 
    // ACKNOWLEDGMENT TEXT
    // ==============================
    $row++;
    $sheet->mergeCells("A$row:D$row");
    $acknowledgment = "I hereby acknowledge receipt of the above-listed company properties. Any loss or damages incurred due to my negligence are my sole accountability and responsibility. I authorize the deduction of the acquisition cost of the said asset in case of loss and the equivalent cost of any damages upon separation out of any damages upon assignment by the IT department. I understand and agree that at the time of my separation (resignation or termination) of employment, regardless of whether termination is voluntarily or not, I am obligated to return the issued assets to the company.";
    $sheet->setCellValue("A$row", $acknowledgment);
    $sheet->getStyle("A$row")->getAlignment()->setWrapText(true);
    $sheet->getStyle("A$row")->getFont()->setSize(8)->setItalic(true);
    $sheet->getRowDimension($row)->setRowHeight(60);
    $row++;

    // ============================== 
    // SIGNATURE SECTION
    // ==============================
    $row += 2;
    $sheet->setCellValue("A$row", $assigned_to);
    $sheet->mergeCells("C$row:D$row");
    $sheet->setCellValue("C$row", '');
    $sheet->getStyle("A$row")->getBorders()->getBottom()
        ->setBorderStyle(Border::BORDER_THIN);
    $sheet->getStyle("C$row:D$row")->getBorders()->getBottom()
        ->setBorderStyle(Border::BORDER_THIN);
    $row++;

    $sheet->setCellValue("A$row", 'Employee printed name and Signature');
    $sheet->mergeCells("C$row:D$row");
    $sheet->setCellValue("C$row", 'Date');
    $sheet->getStyle("A$row")->getFont()->setSize(9);
    $sheet->getStyle("C$row")->getFont()->setSize(9);

    // ============================== 
    // COLUMN WIDTHS
    // ==============================
    $sheet->getColumnDimension('A')->setWidth(35);
    $sheet->getColumnDimension('B')->setWidth(20);
    $sheet->getColumnDimension('C')->setWidth(20);
    $sheet->getColumnDimension('D')->setWidth(20);

    $sheetIndex++;
}

// ============================== 
// DOWNLOAD EXCEL
// ==============================
$filename = "Asset_Accountability_Form_" . date("Ymd_His") . ".xlsx";

ob_clean(); // important
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
