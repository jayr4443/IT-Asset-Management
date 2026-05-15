<?php
include '../../services/action_handle.php';

function getDashboardStats($conn) {
    try {
        $sql = "
            SELECT
                COUNT(id) AS total_reports,
                SUM(
                    CASE 
                        WHEN MONTH(created_at) = MONTH(CURRENT_DATE())
                        AND YEAR(created_at) = YEAR(CURRENT_DATE())
                        THEN 1 ELSE 0
                    END
                ) AS this_month
            FROM report_history
        ";

        $result = $conn->query($sql);
        $stats = $result->fetch_assoc();

        Response::done($stats, "Dashboard stats loaded");

    } catch (Exception $e) {
        Response::error([], $e->getMessage());
    }
}

function generateReport($conn) {
    header('Content-Type: application/json');

    try {
        $category   = trim($_POST['category'] ?? '');
        $fromDate   = trim($_POST['from_date'] ?? '');
        $toDate     = trim($_POST['to_date'] ?? '');
        $reportType = trim($_POST['report_type'] ?? 'list');
        $assetTag   = trim($_POST['asset_tag'] ?? '');

        $params = [];
        $types = "";

        // LIST reports
        if ($reportType === 'list') {
            switch ($category) {
                case 'hardware':
                case 'software':
                case 'peripherals':
                    $sql = "SELECT category_name, COUNT(asset_tag) AS total_assets
                            FROM vw_summary_asset WHERE 1=1";
                    if ($fromDate && $toDate) {
                        $sql .= " AND dtc_date BETWEEN ? AND ?";
                        $params[] = $fromDate . " 00:00:00";
                        $params[] = $toDate . " 23:59:59";
                        $types .= "ss";
                    }
                    $sql .= " AND LOWER(category_name) = LOWER(?)";
                    $params[] = $category;
                    $types .= "s";
                    $sql .= " GROUP BY category_name ORDER BY category_name ASC";
                    break;

                case 'upgrades':
                    $sql = "SELECT details_id, asset_tag, change_at, changed_by, processor_model,
                                   gpu_model, ram_size, ssd_capacity, hdd_capacity, os_version, os_license
                            FROM vw_specs_history_device WHERE 1=1";
                    if ($fromDate && $toDate) {
                        $sql .= " AND change_at BETWEEN ? AND ?";
                        $params[] = $fromDate . " 00:00:00";
                        $params[] = $toDate . " 23:59:59";
                        $types .= "ss";
                    }
                    $sql .= " ORDER BY change_at DESC";
                    break;

                case 'warranties':
                    $sql = "SELECT a.details_id, a.asset_tag, a.assigned_to, td.warranty_date,
                                   CASE
                                       WHEN td.warranty_date IS NULL THEN 'No Warranty Info'
                                       WHEN td.warranty_date < CURDATE() THEN 'Expired'
                                       ELSE CONCAT(DATEDIFF(td.warranty_date, CURDATE()), ' days left')
                                   END AS warranty_status
                            FROM tbl_details a
                            LEFT JOIN tbl_dates td ON td.details_id = a.details_id
                            WHERE 1=1";
                    if ($fromDate && $toDate) {
                        $sql .= " AND td.warranty_date BETWEEN ? AND ?";
                        $params[] = $fromDate;
                        $params[] = $toDate;
                        $types .= "ss";
                    }
                    $sql .= " ORDER BY td.warranty_date ASC";
                    break;

                case 'licenses':
                    $sql = "SELECT a.softwareapp_id, e.assigned_to, a.software_name, a.software_version,
                                   a.expiration_date, a.software_dtc
                            FROM tbl_softwareapp a
                            LEFT JOIN tbl_software_installed d ON d.software_id = a.softwareapp_id
                            LEFT JOIN tbl_details e ON e.details_id = d.details_id
                            WHERE 1=1";
                    if ($fromDate && $toDate) {
                        $sql .= " AND a.expiration_date BETWEEN ? AND ?";
                        $params[] = $fromDate;
                        $params[] = $toDate;
                        $types .= "ss";
                    }
                    $sql .= " ORDER BY a.expiration_date ASC";
                    break;

                case 'deployed':
                case 'spare':
                case 'borrowed':
                case 'reserved':
                case 'retired':
                    $sql = "SELECT asset_tag, assigned_to, department, category_name, type_name, status, dtc_date
                            FROM vw_summary_asset WHERE 1=1";

                    if ($fromDate && $toDate) {
                        $sql .= " AND dtc_date BETWEEN ? AND ?";
                        $params[] = $fromDate . " 00:00:00";
                        $params[] = $toDate . " 23:59:59";
                        $types .= "ss";
                    }

                    // Filter by status
                    $sql .= " AND LOWER(status) = LOWER(?)";
                    $params[] = $category;
                    $types .= "s";

                    $sql .= " ORDER BY dtc_date ASC, asset_tag ASC";
                    break;

                default:
                    Response::info([], "Invalid category selected");
                    return;
            }
        } 
        // Accountability report
        else {
            $sql = "SELECT asset_tag, assigned_to, department, category_name, type_name, dtc_date, brand, model, serial_number, status, value, location
                    FROM vw_summary_asset WHERE 1=1";
            if ($assetTag) {
                $sql .= " AND LOWER(asset_tag) = LOWER(?)";
                $params[] = $assetTag;
                $types .= "s";
            }
            if ($fromDate && $toDate) {
                $sql .= " AND dtc_date BETWEEN ? AND ?";
                $params[] = $fromDate . " 00:00:00";
                $params[] = $toDate . " 23:59:59";
                $types .= "ss";
            }
            $sql .= " ORDER BY category_name ASC";
        }

        $stmt = $conn->prepare($sql);
        if (!$stmt) throw new Exception($conn->error);

        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_all(MYSQLI_ASSOC);

if ($data) {
    Response::done($data, "Report generated successfully");
} else {
    Response::done([], "No data found for the selected filters"); // ? was Response::error
}

    } catch (Exception $e) {
        Response::error([], "Error generating report: " . $e->getMessage());
    }
}


function saveReportHistory($conn){
    try {

        $category   = $_POST['category'] ?? '';
        $reportType = $_POST['report_type'] ?? '';
        $assetTag   = $_POST['asset_tag'] ?? '';
        $assigned_to = $_POST['assigned_to'] ?? '';
        $title      = $_POST['title'] ?? '';

        $fromDate   = !empty($_POST['from_date']) ? $_POST['from_date'] : null;
        $toDate     = !empty($_POST['to_date']) ? $_POST['to_date'] : null;

        if (empty($reportType) || empty($category)) {
            Response::error([], "Missing required fields");
            return;
        }

        // ? CHECK (FIXED)
        $checkStmt = $conn->prepare("
            SELECT id FROM report_history
            WHERE category = ? 
            AND report_type = ? 
            AND title = ?
            LIMIT 1
        ");

        if (!$checkStmt) {
            Response::error([], "Prepare failed: " . $conn->error);
            return;
        }

        $checkStmt->bind_param("sss", $category, $reportType, $title);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        if ($checkResult && $checkResult->num_rows > 0) {
            $existing = $checkResult->fetch_assoc();
            Response::done(["id" => $existing['id']], "Report already exists");
            return;
        }

        // ? INSERT (FIXED)
        $stmt = $conn->prepare("
            INSERT INTO report_history 
            (category, report_type, optional, fullname, from_date, to_date, title, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ");

        if (!$stmt) {
            Response::error([], "Prepare failed: " . $conn->error);
            return;
        }

        $stmt->bind_param(
            "sssssss",
            $category,
            $reportType,
            $assetTag,      // ? optional = assetTag
            $assigned_to,
            $fromDate,
            $toDate,
            $title          // ? title column
        );

        if (!$stmt->execute()) {
            Response::error([], "Insert failed: " . $stmt->error);
            return;
        }

        Response::done(["id" => $stmt->insert_id], "Report saved successfully");

    } catch (Exception $e) {
        Response::error([], "Error: " . $e->getMessage());
    }
}

function getReportHistory($conn) {
    header('Content-Type: application/json');

    try {
        // 1. Fetch report history
       $sql = "
    SELECT 
    a.id,
    a.category,
    a.report_type,
    a.optional,
    a.fullname AS assigned_to,
    a.from_date,
    a.to_date,
    a.title,
    c.type_name,
    b.brand,
    b.model,
    b.serial_number,
    b.`status`,
    b.value,
    b.location,
    a.created_at
FROM report_history a

LEFT JOIN (
    SELECT 
        category,
        report_type,
        from_date,
        to_date,
        title,
        MAX(created_at) AS latest_created
    FROM report_history
    GROUP BY category, report_type, from_date, to_date, title
) latest
    ON a.category = latest.category
    AND a.report_type = latest.report_type
    AND (
        a.from_date = latest.from_date 
        OR (a.from_date IS NULL AND latest.from_date IS NULL)
    )
    AND (
        a.to_date = latest.to_date 
        OR (a.to_date IS NULL AND latest.to_date IS NULL)
    )
    AND a.title = latest.title
    AND a.created_at = latest.latest_created

LEFT JOIN tbl_details b ON b.asset_tag = a.optional
LEFT JOIN tbl_type c ON c.type_id = b.type_id

ORDER BY a.created_at DESC

";

        $result = $conn->query($sql);

        if (!$result) {
            Response::error([], "Failed to fetch report history");
            return;
        }

        $reports = $result->fetch_all(MYSQLI_ASSOC);

        if (empty($reports)) {
            Response::done([], "No report history found");
            return;
        }

        // 2. Collect unique LIST categories
        $categories = [];
        foreach ($reports as $r) {
            if ($r['report_type'] === 'list' && !empty($r['category'])) {
                $categories[] = strtolower($r['category']);
            }
        }

        $categories = array_unique($categories);

        // 3. Fetch ALL breakdowns in ONE query
        $breakdowns = [];

        if (!empty($categories)) {
            $placeholders = implode(',', array_fill(0, count($categories), '?'));

            $sqlBreakdown = "
                SELECT
                    LOWER(category_name) AS category,
                    type_name,
                    COUNT(*) AS total
                FROM vw_summary_asset
                WHERE LOWER(category_name) IN ($placeholders)
                GROUP BY LOWER(category_name), type_name
                ORDER BY total DESC
            ";

            $stmt = $conn->prepare($sqlBreakdown);

            // bind params dynamically
            $types = str_repeat('s', count($categories));
            $stmt->bind_param($types, ...$categories);

            $stmt->execute();
            $res = $stmt->get_result();

            while ($row = $res->fetch_assoc()) {
                $breakdowns[$row['category']][] = [
                    'type_name' => $row['type_name'],
                    'total'     => (int)$row['total']
                ];
            }
        }

        // 4. Attach breakdowns to reports
        foreach ($reports as &$report) {
            if ($report['report_type'] === 'list') {
                $key = strtolower($report['category']);
                $report['breakdown'] = $breakdowns[$key] ?? [];
            }
        }

        Response::done($reports, "Report history fetched successfully");

    } catch (Exception $e) {
        Response::error([], "Error fetching report history: " . $e->getMessage());
    }
}


function deleteReportHistory($conn) {
    header('Content-Type: application/json');

    try {
        $id = $_POST['id'] ?? '';

        if (empty($id) || !is_numeric($id)) {
            Response::error([], "Invalid report ID");
            return;
        }

        // Check if report exists
        $checkStmt = $conn->prepare("SELECT id FROM report_history WHERE id = ? LIMIT 1");
        $checkStmt->bind_param("i", $id);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        if ($checkResult->num_rows === 0) {
            Response::error([], "Report not found");
            return;
        }

        // Delete the report
        $deleteStmt = $conn->prepare("DELETE FROM report_history WHERE id = ?");
        $deleteStmt->bind_param("i", $id);
        
        if ($deleteStmt->execute()) {
            Response::done(["id" => $id], "Report deleted successfully");
        } else {
            Response::error([], "Failed to delete report");
        }

    } catch (Exception $e) {
        Response::error([], "Error deleting report: " . $e->getMessage());
    }
}