<?php
include '../../services/action_handle.php';

// // ---------------- DASHBOARD FUNCTIONS ----------------
// function getDashboardCounts($conn) {
//     $data = [];

//     // Total Software Installed
//     $software_query = "SELECT COUNT(DISTINCT sw.softwareapp_id) AS total_software
//                        FROM tbl_softwareapp sw
//                        JOIN tbl_software_installed d ON sw.softwareapp_id = d.software_id";
//     $software_result = $conn->query($software_query);
//     $data['total_software'] = ($software_result && $software_result->num_rows > 0)
//         ? (int)$software_result->fetch_assoc()['total_software']
//         : 0;

// // Active Licenses (keep LEFT JOIN but just count)
// $licenses_query = "SELECT COUNT(*) AS total_installed
//                    FROM tbl_softwareapp l
//                    LEFT JOIN tbl_softwareapp s ON l.softwareapp_id = s.softwareapp_id
//                    WHERE s.expiration_date IS NULL OR s.expiration_date >= CURDATE()";

// $licenses_result = $conn->query($licenses_query);
// $data['active_licenses'] = ($licenses_result && $licenses_result->num_rows > 0)
//     ? (int)$licenses_result->fetch_assoc()['total_installed']
//     : 0;


//     // Warranty Alerts (expiring within 30 days)
//     $warranty_query = "SELECT COUNT(*) AS warranty_alerts
// FROM tbl_dates td
// JOIN tbl_details d ON td.details_id = d.details_id
// LEFT JOIN tbl_category c ON d.category_id = c.category_id
// LEFT JOIN tbl_type t ON d.type_id = t.type_id
// WHERE td.warranty_date IS NOT NULL
//   AND td.warranty_date >= CURDATE()          -- not expired
//   AND td.warranty_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)  -- expiring within 30 days
//   AND d.asset_tag IS NOT NULL;               -- only real assets
// ";
//     $warranty_result = $conn->query($warranty_query);
//     $data['warranty_alerts'] = ($warranty_result && $warranty_result->num_rows > 0)
//         ? (int)$warranty_result->fetch_assoc()['warranty_alerts']
//         : 0;

//     // Vendors
//     $vendors_query = "SELECT COUNT(DISTINCT vendor) AS total_vendors
//                       FROM tbl_details
//                       WHERE vendor IS NOT NULL AND vendor != ''";
//     $vendors_result = $conn->query($vendors_query);
//     $data['total_vendors'] = ($vendors_result && $vendors_result->num_rows > 0)
//         ? (int)$vendors_result->fetch_assoc()['total_vendors']
//         : 0;

//     // Registered Warranties (only not expired)
//     $warranty_registered_query = "SELECT COUNT(*) AS registered_warranties
// FROM tbl_dates td
// JOIN tbl_details d ON td.details_id = d.details_id
// LEFT JOIN tbl_category c ON d.category_id = c.category_id
// LEFT JOIN tbl_type t ON d.type_id = t.type_id
// WHERE td.warranty_date IS NOT NULL
//   AND td.warranty_date >= CURDATE()      -- only not expired
//   AND d.asset_tag IS NOT NULL;           -- only real assets
// ";
//     $warranty_registered_result = $conn->query($warranty_registered_query);
//     $data['registered_warranties'] = ($warranty_registered_result && $warranty_registered_result->num_rows > 0)
//         ? (int)$warranty_registered_result->fetch_assoc()['registered_warranties']
//         : 0;

//     // Borrowed Device
//     $borrowed_devices_query = "SELECT COUNT(*) AS borrowed_devices
//                                FROM asset_borrow_history
//                                WHERE status IN ('Borrowed','Overdue')";
//     $borrowed_devices_result = $conn->query($borrowed_devices_query);
//     $data['borrowed_devices'] = ($borrowed_devices_result && $borrowed_devices_result->num_rows > 0)
//         ? (int)$borrowed_devices_result->fetch_assoc()['borrowed_devices']
//         : 0;

//     Response::done($data, "Dashboard counts retrieved successfully");
// }


// // ---------------- RECENT ACTIVITY ----------------
// function retrieveActivity($conn) {
//     $sql = "SELECT id, activity_logs, changed_by, changed_at
//             FROM tbl_user_history
//             WHERE DATE(changed_at) = CURDATE()
//             ORDER BY changed_at DESC";

//     $result = $conn->query($sql);
//     $activities = [];

//     if ($result->num_rows > 0) {
//         while ($row = $result->fetch_assoc()) {
//             $activities[] = [
//                 'activity_logs' => $row['activity_logs'],
//                 'changed_by' => $row['changed_by'],
//                 'changed_at' => date("H:i", strtotime($row['changed_at']))
//             ];
//         }
//     }

//     Response::done($activities, "Recent activity retrieved successfully");
// }

// // ---------------- BORROWED DEVICES ----------------
// function retrieveBorrowedDevice($conn) {
//     $sql = "SELECT
//     b.id,
//                 d.details_id,
//                 d.asset_tag,
//                 COALESCE(ds.hostname,'-') AS hostname,
//                 COALESCE(cat.category_name,'-') AS category_name,
//                 COALESCE(ty.type_name,'-') AS type_name,
//                 b.employee_name,
//                 b.borrowed_date,
//                 b.expected_return_date,
//                 CASE
//                     WHEN b.actual_return_date IS NULL AND b.expected_return_date < CURDATE() THEN '🔴 Overdue'
//                     WHEN b.actual_return_date IS NULL THEN '🟡 Borrowed'
//                     ELSE '✅ Returned'
//                 END AS status
//             FROM asset_borrow_history b
//             LEFT JOIN tbl_details d ON d.details_id = b.details_id
//             LEFT JOIN tbl_type ty ON ty.type_id = d.type_id
//             LEFT JOIN tbl_devices_specs ds ON ds.details_id = b.details_id
//             LEFT JOIN tbl_category cat ON cat.category_id = d.category_id
//             WHERE b.status IN ('Borrowed', 'Overdue');";

//     $result = $conn->query($sql);
//     $borrowedItems = [];

//     if ($result->num_rows > 0) {
//         while ($row = $result->fetch_assoc()) {
//             $borrowedItems[] = $row;
//         }
//     }

//     Response::done($borrowedItems, "Borrowed items retrieved successfully");
// }

// // ---------------- SOFTWARE INSTALLED ----------------
// function retrieveSoftware($conn) {
//     $sql = "SELECT sw.softwareapp_id, sw.software_name, COUNT(d.software_id) AS installed_count
//             FROM tbl_softwareapp sw
//             LEFT JOIN tbl_software_installed d ON sw.softwareapp_id = d.software_id
//             GROUP BY sw.software_name";
//     $result = $conn->query($sql);
//     $data = [];

//     if ($result->num_rows > 0) {
//         while ($row = $result->fetch_assoc()) {
//             $data[] = $row;
//         }
//     }

//     Response::done($data, "Software list retrieved successfully");
// }

// // ---------------- ACTIVE LICENSES ----------------
// function retrieveLicenses($conn) {
//     $sql = "SELECT l.softwareapp_id, s.software_name, l.software_version, l.expiration_date
//             FROM tbl_softwareapp l
//             LEFT JOIN tbl_softwareapp s ON l.softwareapp_id = s.softwareapp_id";
//     $result = $conn->query($sql);
//     $data = [];

//     if ($result->num_rows > 0) {
//         while ($row = $result->fetch_assoc()) {
//             $data[] = $row;
//         }
//     }

//     Response::done($data, "Licenses retrieved successfully");
// }

// // ---------------- WARRANTY ALERTS (EXPIRING SOON) ----------------
// function retrieveWarrantyAlerts($conn) {
//     $sql = "SELECT 
//     a.details_id,
//                 a.asset_tag,
//                 a.transaction_no AS asset_name,
//                 td.warranty_date,
//                 CONCAT(DATEDIFF(td.warranty_date, CURDATE()), ' days remaining') AS status
//             FROM tbl_details a
//             LEFT JOIN tbl_dates td ON td.details_id = a.details_id
//             WHERE td.warranty_date >= CURDATE()
//               AND td.warranty_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
//             ORDER BY td.warranty_date ASC";

//     $result = $conn->query($sql);
//     $data = [];

//     if ($result && $result->num_rows > 0) {
//         while ($row = $result->fetch_assoc()) {
//             $data[] = $row;
//         }
//     }

//     Response::done($data, "Expiring soon warranties retrieved successfully");
// }

// // ---------------- REGISTERED WARRANTIES ----------------
// function retrieveRegisteredWarranties($conn) {
//     $sql = "SELECT 
//     a.details_id,

//                 a.asset_tag,
//                 a.assigned_to,
//                 td.warranty_date,
//                 CONCAT(DATEDIFF(td.warranty_date, CURDATE()), ' days remaining') AS status
//             FROM tbl_details a
//             LEFT JOIN tbl_dates td ON td.details_id = a.details_id
//             WHERE td.warranty_date >= CURDATE()
//             ORDER BY td.warranty_date ASC";

//     $result = $conn->query($sql);
//     $data = [];

//     if ($result->num_rows > 0) {
//         while ($row = $result->fetch_assoc()) {
//             $data[] = $row;
//         }
//     }

//     Response::done($data, "Registered warranties retrieved successfully");
// }

// // ---------------- VENDORS ----------------
// function retrieveVendors($conn) {
//     $sql = "SELECT vendor_id, vendor_name, vendor_location
//             FROM tbl_vendor
//             WHERE vendor_name IS NOT NULL AND vendor_name != ''
//             GROUP BY vendor_name, vendor_location";
//     $result = $conn->query($sql);
//     $data = [];

//     if ($result->num_rows > 0) {
//         while ($row = $result->fetch_assoc()) {
//             $data[] = $row;
//         }
//     }

//     Response::done($data, "Vendors retrieved successfully");
// }


/* ---------------- DASHBOARD COUNTS ---------------- */
function getDashboardCounts($conn) {
    $result = $conn->query("CALL sp_dashboard_counts()");
    $data = $result->fetch_assoc();
    $conn->next_result();
    Response::done($data, "Dashboard counts retrieved successfully");
}

/* ---------------- RECENT ACTIVITY ---------------- */
function retrieveActivity($conn) {
    $result = $conn->query("CALL sp_recent_activity()");
    $data = $result->fetch_all(MYSQLI_ASSOC);
    $conn->next_result();
    Response::done($data, "Recent activity retrieved successfully");
}

/* ---------------- BORROWED DEVICES ---------------- */
function retrieveBorrowedDevice($conn) {
    $result = $conn->query("CALL sp_borrowed_devices()");
    $data = $result->fetch_all(MYSQLI_ASSOC);
    $conn->next_result();
    Response::done($data, "Borrowed items retrieved successfully");
}

/* ---------------- SOFTWARE INSTALLED ---------------- */
function retrieveSoftware($conn) {
    $result = $conn->query("CALL sp_software_installed()");
    $data = $result->fetch_all(MYSQLI_ASSOC);
    $conn->next_result();
    Response::done($data, "Software list retrieved successfully");
}

function retrieveSoftwareByAsset($conn) {
    $software_name = $_POST['software_name'] ?? '';
    $stmt = $conn->prepare("
        SELECT DISTINCT
            a.asset_tag,
            b.hostname,
            a.assigned_to,
            a.location,
            ty.type_name AS device_type,
            COALESCE(GROUP_CONCAT(DISTINCT sw.software_name ORDER BY sw.software_name), '-') AS software_installed
        FROM tbl_details a
        LEFT JOIN tbl_devices_specs b ON b.details_id = a.details_id
        LEFT JOIN tbl_type ty ON ty.type_id = a.type_id
        LEFT JOIN tbl_software_installed d ON d.details_id = a.details_id
        LEFT JOIN tbl_softwareapp sw ON sw.softwareapp_id = d.software_id
        WHERE sw.software_name = ?
        GROUP BY a.details_id
    ");
    $stmt->bind_param("s", $software_name);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    Response::done($data, "Devices with $software_name retrieved successfully");
}


/* ---------------- ACTIVE LICENSES ---------------- */
function retrieveLicenses($conn) {
    $result = $conn->query("CALL sp_licenses()");
    $data = $result->fetch_all(MYSQLI_ASSOC);
    $conn->next_result();
    Response::done($data, "Licenses retrieved successfully");
}

/* ---------------- WARRANTY ALERTS ---------------- */
function retrieveWarrantyAlerts($conn) {
    $result = $conn->query("CALL sp_warranty_alerts()");
    $data = $result->fetch_all(MYSQLI_ASSOC);
    $conn->next_result();
    Response::done($data, "Expiring soon warranties retrieved successfully");
}

/* ---------------- REGISTERED WARRANTIES ---------------- */
function retrieveRegisteredWarranties($conn) {
    $result = $conn->query("CALL sp_registered_warranties()");
    $data = $result->fetch_all(MYSQLI_ASSOC);
    $conn->next_result();
    Response::done($data, "Registered warranties retrieved successfully");
}

/* ---------------- VENDORS ---------------- */
function retrieveVendors($conn) {
    $result = $conn->query("CALL sp_vendors()");
    $data = $result->fetch_all(MYSQLI_ASSOC);
    $conn->next_result();
    Response::done($data, "Vendors retrieved successfully");
}

function retrieveSystemHealth($conn) {
    try {
        $sql = "
            SELECT
                COUNT(DISTINCT details_id) AS total_assets,

                -- Assets currently deployed / in use
                SUM(CASE WHEN `status` = 'Deployed' THEN 1 ELSE 0 END) AS deployed_assets,

                -- Deployed assets with OS license recorded
                SUM(
                    CASE 
                        WHEN `status` IN ('Deployed', 'Spare', 'Borrowed')
                         AND os_license IS NOT NULL
                         AND os_license != '-'
                        THEN 1 ELSE 0
                    END
                ) AS licensed_assets,

                -- Deployed assets with valid (not expired) warranty
                SUM(
                    CASE 
                        WHEN `status` = 'Deployed'
                         AND warranty_date IS NOT NULL
                         AND warranty_date >= CURDATE()
                        THEN 1 ELSE 0
                    END
                ) AS warranty_covered_assets,

                -- Deployed assets that have at least one hardware spec recorded
                SUM(
                    CASE 
                        WHEN `status` IN ('Deployed', 'Reserved', 'Spare', 'Retired', 'Borrowed')
                         AND no_specs = 0
                        THEN 1 ELSE 0
                    END
                ) AS assets_with_specs,

                -- Deployed assets with at least one software installed
                SUM(
                    CASE 
                        WHEN `status` IN ('Deployed', 'Borrowed', 'Spare')
                         AND software_installed IS NOT NULL
                         AND software_installed != '-'
                        THEN 1 ELSE 0
                    END
                ) AS assets_with_software,

                -- Spare assets count
                SUM(
                    CASE
                        WHEN `status` = 'Spare'
                        THEN 1 
                        ELSE 0
                    END
                ) AS spare_assets

            FROM vw_summary_asset
        ";

        $result = $conn->query($sql);
        if (!$result) {
            throw new Exception($conn->error);
        }

        $summary = $result->fetch_assoc();

        if ($summary['total_assets'] > 0) {
            $totalAssets    = (int) $summary['total_assets'];
            $deployedAssets = (int) $summary['deployed_assets'];
            $spareAssets    = (int) $summary['spare_assets'];

            // Ensure we never divide by zero
            $metrics = [
                [
                    "name" => "Active Assets",
                    "percentage" => min(100, round($deployedAssets / $totalAssets * 100))
                ],
                [
                    "name" => "Spare Assets",
                    "percentage" => min(100, round($spareAssets / $totalAssets * 100))
                ],
                [
                    "name" => "License Compliance",
                    "percentage" => $deployedAssets > 0 ? min(100, round($summary['licensed_assets'] / $deployedAssets * 100)) : 0
                ],
                [
                    "name" => "Warranty Coverage",
                    "percentage" => $deployedAssets > 0 ? min(100, round($summary['warranty_covered_assets'] / $deployedAssets * 100)) : 0
                ],
                [
                    "name" => "Assets with Specs",
                    "percentage" => $deployedAssets > 0 ? min(100, round($summary['assets_with_specs'] / $deployedAssets * 100)) : 0
                ],
                [
                    "name" => "Software Installed",
                    "percentage" => $deployedAssets > 0 ? min(100, round($summary['assets_with_software'] / $deployedAssets * 100)) : 0
                ],
            ];

            Response::done($metrics, "System Health retrieved successfully.");
        } else {
            Response::info([], "No system health data available.");
        }

    } catch (Exception $e) {
        Response::error([], "System Health Error: " . $e->getMessage());
    }
}






