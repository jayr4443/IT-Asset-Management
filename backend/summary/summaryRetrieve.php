<?php
include '../../services/action_handle.php';

// function getSummaryData($conn)
// {
//     $sql = "SELECT 
//                 a.fullname,
//                 a.`position`,
//                 a.department,
//                 b.location
//             FROM vw_employee a
//             INNER JOIN tbl_details b 
//                 ON b.details_id = (
//                     SELECT MAX(details_id)
//                     FROM tbl_details
//                     WHERE assigned_to = a.fullname
//                 )
//             ORDER BY a.fullname ASC";

//     $result = $conn->query($sql);

//     if ($result) {
//         $data = [];
//         while ($row = $result->fetch_assoc()) {
//             $data[] = [
//                 'employee' => $row['fullname'],
//                 'position' => $row['position'],
//                 'department' => $row['department'],
//                 'location' => $row['location']
//             ];
//         }
//         Response::done($data, "Summary data fetched successfully.");
//     } else {
//         Response::error([], "Failed to fetch summary data.");
//     }
// }

// // Fetch all assets for an employee
// function getEmployeeAssets($conn)
// {
//     $employee = trim($_POST['employee']);
    
//     $sql = "SELECT 
//                 a.details_id,
//                 a.asset_tag,
//                 a.assigned_to AS employee,
//                 b.hostname,
//                 a.brand,
//                 a.model,
//                 ty.type_name AS device_type,
//                 a.`status`,
//                 a.`condition`,
//                 td.dtc_date,
//                 td.warranty_date
//             FROM tbl_details a
//             LEFT JOIN tbl_devices_specs b ON b.details_id = a.details_id
//             LEFT JOIN tbl_type ty ON ty.type_id = a.type_id
//             LEFT JOIN tbl_dates td ON td.details_id = a.details_id
//             WHERE a.assigned_to = ?
//             ORDER BY a.details_id DESC";

//     $stmt = $conn->prepare($sql);
//     $stmt->bind_param("s", $employee);
//     $stmt->execute();
//     $result = $stmt->get_result();

//     $data = [];
//     while ($row = $result->fetch_assoc()) {
//         $row['device_age'] = $row['dtc_date'] ? (date('Y') - date('Y', strtotime($row['dtc_date']))) . ' years' : '-';
//         $row['warranty_status'] = $row['warranty_date'] 
//             ? (strtotime($row['warranty_date']) < time() ? 'Expired' : ceil((strtotime($row['warranty_date']) - time()) / 86400) . ' days remaining') 
//             : '-';
//         $data[] = $row;
//     }

//     Response::done($data, "Employee assets fetched successfully.");
// }

/* ---------------- EMPLOYEE SUMMARY ---------------- */
function getSummaryData($conn)
{
    $result = $conn->query("CALL sp_employee_summary()");
    if (!$result) {
        Response::error([], "Failed to fetch summary data.");
        return;
    }

    $rows = $result->fetch_all(MYSQLI_ASSOC);
    $conn->next_result();

    $data = [];
    foreach ($rows as $row) {
        $data[] = [
            'empid'   => $row['empid'],
            'employee'   => $row['fullname'],
            'position'   => $row['position'],
            'department' => $row['department'],
            'location'   => $row['location']
        ];
    }

    Response::done($data, "Summary data fetched successfully.");
}

/* ---------------- EMPLOYEE ASSETS ---------------- */
function getEmployeeAssets($conn)
{
    if (empty($_POST['empid'])) {
        Response::error([], "Employee ID is required.");
        return;
    }

    $empid = trim($_POST['empid']);

    $stmt = $conn->prepare("CALL sp_employee_assets(?)");
    $stmt->bind_param("s", $empid);
    $stmt->execute();

    $result = $stmt->get_result();
    $data = $result->fetch_all(MYSQLI_ASSOC);

    $stmt->close();
    $conn->next_result();

    Response::done($data, "Employee assets fetched successfully.");
}

function getActivityLogsByEmployee($conn)
{
    if (empty($_POST['employee'])) {
        Response::error([], "Employee name is required.");
        return;
    }

    $employee = trim($_POST['employee']);

    $stmt = $conn->prepare("CALL sp_activity_logs_by_employee(?)");
    $stmt->bind_param("s", $employee);
    $stmt->execute();

    $result = $stmt->get_result();
    $data = $result->fetch_all(MYSQLI_ASSOC);

    $stmt->close();
    $conn->next_result();

    Response::done($data, "Activity logs fetched successfully.");
}



