<?php
include '../../services/action_handle.php';

// function InventoryCounts($conn)
// {
//     try {
//         $result = [
//             'all' => [
//                 'overview' => ['total'=>0,'deployed'=>0,'spare'=>0,'borrowed'=>0,'retired'=>0,'reserved'=>0],
//                 'status' => ['Deployed'=>0,'Spare'=>0,'Borrowed'=>0,'Retired'=>0,'Reserved'=>0],
//                 'type' => []
//             ],
//             'hardware' => ['overview'=>[], 'status'=>[], 'type'=>[]],
//             'software' => ['overview'=>[], 'status'=>[], 'type'=>[]],
//             'peripherals' => ['overview'=>[], 'status'=>[], 'type'=>[]]
//         ];

//         $categories = ["hardware"=>"Hardware","software"=>"Software","peripherals"=>"Peripherals"];

//         // ?? ONE QUERY TO GET EVERYTHING
//         $sql = "SELECT category_name, type_name, status, COUNT(details_id) as cnt 
//                 FROM vw_summary_asset
//                 GROUP BY category_name, type_name, status";
//         $q = $conn->query($sql);

//         $temp = [];
//         while($row = $q->fetch_assoc()) {
//             $catKey = array_search($row['category_name'], $categories);
//             if(!$catKey) continue;

//             $status = $row['status'];
//             $typeName = $row['type_name'];
//             $cnt = (int)$row['cnt'];

//             // overview counts
//             $temp[$catKey]['overview']['total'] = ($temp[$catKey]['overview']['total'] ?? 0) + $cnt;
//             $temp[$catKey]['overview'][strtolower($status)] = ($temp[$catKey]['overview'][strtolower($status)] ?? 0) + $cnt;

//             // status counts
//             $temp[$catKey]['status'][$status] = ($temp[$catKey]['status'][$status] ?? 0) + $cnt;

//             // type counts
//             $temp[$catKey]['type'][$typeName] = ($temp[$catKey]['type'][$typeName] ?? 0) + $cnt;
//         }

//         foreach($categories as $key => $catName) {
//             $overview = array_merge(['total'=>0,'deployed'=>0,'spare'=>0,'borrowed'=>0,'retired'=>0,'reserved'=>0], $temp[$key]['overview'] ?? []);
//             $statusArr = array_merge(['Deployed'=>0,'Spare'=>0,'Borrowed'=>0,'Retired'=>0,'Reserved'=>0], $temp[$key]['status'] ?? []);
//             $typeArr = $temp[$key]['type'] ?? [];

//             $result[$key] = [
//                 'overview' => $overview,
//                 'status' => $statusArr,
//                 'type' => $typeArr
//             ];

//             // merge to ALL
//             foreach($overview as $k => $v) $result['all']['overview'][$k] += $v;
//             foreach($statusArr as $k => $v) $result['all']['status'][$k] += $v;
//             foreach($typeArr as $typeName => $v) $result['all']['type'][$typeName] = ($result['all']['type'][$typeName] ?? 0) + $v;
//         }

//         Response::done($result, "Inventory counts load successfully");

//     } catch(Exception $e) {
//         Response::error([], "Failed to fetch inventory counts: " . $e->getMessage());
//     }
// }

// function getInventoryList($conn)
// {
//     try {
//         $data = [];

//         $sql = "SELECT DISTINCT * FROM vw_summary_asset ORDER BY details_id DESC";
//         $q = $conn->query($sql);

//         if (!$q) {
//             throw new Exception("SQL Error: " . $conn->error);
//         }

//         while ($row = $q->fetch_assoc()) {
//             $data[] = $row;
//         }

//         Response::done($data, "Inventory list load successfully");
//     } catch(Exception $e) {
//         Response::error([], "Failed to fetch inventory list: " . $e->getMessage());
//     }
// }

// function getOtherDetails($conn)
// {
//     try {
//         $details_id = $_POST['details_id'] ?? '';
//         $data = [];

//         $sql = "SELECT DISTINCT details_id, brand, model, category_name, serial_number, value, purchase_date, warranty_date, date_receive, date_deployment, device_age, warranty_status, notes FROM vw_summary_asset WHERE details_id = ?";
//         $stmt = $conn->prepare($sql);
//         if (!$stmt) {
//             throw new Exception("Prepare failed: " . $conn->error);
//         }

//         $stmt->bind_param("i", $details_id);
//         $stmt->execute();
//         $q = $stmt->get_result();

//         if (!$q) {
//             throw new Exception("SQL Error: " . $conn->error);
//         }

//         while ($row = $q->fetch_assoc()) {
//             $data[] = $row;
//         }

//         Response::done($data, "Details load successfully");
//     } catch(Exception $e) {
//         Response::error([], "Failed to fetch Details: " . $e->getMessage());
//     }
// }

// function getSpecsDevice($conn) {
//     try {
//         $details_id = $_POST['details_id'] ?? '';
//         $data = [];

//         $sql = "SELECT DISTINCT device_id, details_id, os_version, os_license, processor_model, gpu_model, ram_size,
//                        ssd_capacity, hdd_capacity, storage
//                 FROM vw_summary_asset
//                 WHERE details_id = '$details_id'
//                 ORDER BY details_id DESC";

//         $q = $conn->query($sql);
//         if (!$q) {
//             throw new Exception("SQL Error: " . $conn->error);
//         }

//         while ($row = $q->fetch_assoc()) {
//             $data[] = $row;
//         }

//         Response::done($data, "Inventory list load successfully");

//     } catch(Exception $e) {
//         Response::error([], "Failed to fetch inventory list: " . $e->getMessage());
//     }
// }

// function getAdditionalSpecs($conn) {
//     try {
//         if (empty($_POST['details_id'])) {
//             throw new Exception("Missing details_id");
//         }

//         $details_id = $_POST['details_id'];
//         $data = [];

//         $sql = "
//             SELECT id, ram_size, ssd_capacity, hdd_capacity
//             FROM vw_additional_specs
//             WHERE details_id = ?
//         ";

//         $stmt = $conn->prepare($sql);
//         if (!$stmt) {
//             throw new Exception("Prepare failed: " . $conn->error);
//         }

//         $stmt->bind_param("s", $details_id);
//         $stmt->execute();

//         $result = $stmt->get_result();
//         while ($row = $result->fetch_assoc()) {
//             $data[] = $row;
//         }

//         Response::done($data, "Additional specs loaded successfully");

//     } catch (Exception $e) {
//         Response::error([], $e->getMessage());
//     }
// }


// function getAuditTrail($conn) {
//     try {
//         $details_id = $_POST['details_id'] ?? null;

//         if (!$details_id) {
//             Response::error([], "Missing device ID");
//             return;
//         }

//         $sql = "
//             SELECT DISTINCT
//                 id,
//                 changed_by,
//                 assign_before,
//                 assigned_name,
//                 changed_at,
//                 activity_logs
//             FROM tbl_user_history
//             WHERE details_id = ?
//             ORDER BY changed_at DESC
//         ";

//         $stmt = $conn->prepare($sql);
//         if (!$stmt) {
//             throw new Exception("Prepare failed: " . $conn->error);
//         }

//         $stmt->bind_param("i", $details_id);
//         $stmt->execute();
//         $result = $stmt->get_result();

//         $data = [];
//         while ($row = $result->fetch_assoc()) {
//             $data[] = $row;
//         }

//         $stmt->close();

//         Response::done($data, "Audit trail loaded successfully");

//     } catch (Exception $e) {
//         Response::error([], "Failed to fetch audit trail: " . $e->getMessage());
//     }
// }

// function getSpecsHistory($conn) {
//     try {
//         $details_id = $_POST['details_id'] ?? '';
//         if (!$details_id) {
//             Response::error([], "Missing device ID");
//             return;
//         }

//         $data = [];

//         $sql = "
//            SELECT DISTINCT
//            history_id,
//   change_at,
//   changed_by,
//   os_version,
//   os_license,
//   processor_model,
//   gpu_model,
//   ram_size,
//   ssd_capacity,
//   hdd_capacity
// FROM vw_specs_history_device
// WHERE details_id = ?
// ORDER BY change_at DESC
//         ";

//         $stmt = $conn->prepare($sql);
//         if (!$stmt) {
//             throw new Exception("Prepare failed: " . $conn->error);
//         }

//         $stmt->bind_param("i", $details_id);
//         $stmt->execute();
//         $result = $stmt->get_result();

//         while ($row = $result->fetch_assoc()) {
//             $data[] = $row;
//         }

//         $stmt->close();

//         Response::done($data, "Specs history load successfully");

//     } catch (Exception $e) {
//         Response::error([], "Failed to fetch specs history: " . $e->getMessage());
//     }
// }

// function getSoftwareInstalled($conn) {
//     try {
//         if (!isset($_POST['details_id']) || empty($_POST['details_id'])) {
//             throw new Exception("Invalid details ID");
//         }

//         $details_id = $_POST['details_id'];
//         $data = [];

//         $sql = "
//             SELECT DISTINCT
//                 a.installed_id,
//                 b.software_name,
//                 b.software_version,
//                 b.expiration_date,
//                 a.dtc
//             FROM tbl_software_installed a
//             LEFT JOIN tbl_softwareapp b 
//                 ON b.softwareapp_id = a.software_id
//             WHERE a.details_id = ?
//             ORDER BY b.software_name ASC
//         ";

//         $stmt = $conn->prepare($sql);
//         if (!$stmt) {
//             throw new Exception("Prepare failed: " . $conn->error);
//         }

//         $stmt->bind_param("s", $details_id);
//         $stmt->execute();

//         $result = $stmt->get_result();
//         while ($row = $result->fetch_assoc()) {
//             $data[] = $row;
//         }

//         $stmt->close();

//         Response::done($data, "Software installed load successfully");

//     } catch (Exception $e) {
//         Response::error([], "Failed to fetch software installed: " . $e->getMessage());
//     }
// }

// function getAssetsByStatus($conn) {
//     $status = $_POST['status'] ?? '';

//     $sql = "SELECT DISTINCT
//         a.details_id,
//         COALESCE(a.assigned_to, '-') AS assigned_to,
//         COALESCE(a.asset_tag, '-') AS asset_tag,
//         COALESCE(b.hostname, '-') AS hostname,
//         COALESCE(a.brand, '-') AS brand,
//         COALESCE(a.model, '-') AS model,
//         COALESCE(ty.type_name, '-') AS type_name,
//         COALESCE(a.`status`, '-') AS `status`,
//         COALESCE(a.`condition`, '-') AS `condition`,
//         CASE
//             WHEN td.dtc_date IS NULL THEN '-'
//             ELSE CONCAT(TIMESTAMPDIFF(YEAR, td.dtc_date, CURDATE()), ' years')
//         END AS device_age,
//         CASE
//             WHEN td.warranty_date IS NULL THEN '-'
//             WHEN td.warranty_date < CURDATE() THEN 'Expired'
//             ELSE CONCAT(TIMESTAMPDIFF(DAY, CURDATE(), td.warranty_date), ' days remaining')
//         END AS warranty_status
//     FROM tbl_details a
//     LEFT JOIN tbl_devices_specs b ON b.details_id = a.details_id
//     LEFT JOIN tbl_type ty ON ty.type_id = a.type_id
//     LEFT JOIN tbl_dates td ON td.details_id = a.details_id";

//     if ($status !== 'All' && $status !== '') {
//         $sql .= " WHERE a.status = ?";
//         $stmt = $conn->prepare($sql);
//         $stmt->bind_param("s", $status);
//     } else {
//         $stmt = $conn->prepare($sql);
//     }

//     $stmt->execute();
//     $result = $stmt->get_result();

//     $data = [];
//     while ($row = $result->fetch_assoc()) {
//         $data[] = $row;
//     }

//     // Always return array even if empty
//     Response::done($data ?? []);
// }


function InventoryCounts($conn)
{
    try {
        $result = [
            'all' => [
                'overview' => ['total'=>0,'deployed'=>0,'spare'=>0,'borrowed'=>0,'retired'=>0,'reserved'=>0],
                'status' => ['deployed'=>0,'spare'=>0,'borrowed'=>0,'retired'=>0,'reserved'=>0],
                'type' => []
            ]
        ];

        $categories = ["hardware","software","peripherals","uncategorized"];

        $q = $conn->query("CALL sp_inventory_counts()");
        $temp = [];

        while($row = $q->fetch_assoc()) {

            $catKey = strtolower(trim($row['category_name']));
            if(!in_array($catKey, $categories)) continue;

            $status = strtolower(trim($row['status']));
            $typeName = trim($row['type_name']);
            $cnt = (int)$row['cnt'];

            // init if not exists
            if(!isset($temp[$catKey])) {
                $temp[$catKey] = [
                    'overview' => ['total'=>0,'deployed'=>0,'spare'=>0,'borrowed'=>0,'retired'=>0,'reserved'=>0],
                    'status' => ['deployed'=>0,'spare'=>0,'borrowed'=>0,'retired'=>0,'reserved'=>0],
                    'type' => []
                ];
            }

            // overview
            $temp[$catKey]['overview']['total'] += $cnt;
            if(isset($temp[$catKey]['overview'][$status])) {
                $temp[$catKey]['overview'][$status] += $cnt;
            }

            // status
            if(isset($temp[$catKey]['status'][$status])) {
                $temp[$catKey]['status'][$status] += $cnt;
            }

            // type
            $temp[$catKey]['type'][$typeName] = ($temp[$catKey]['type'][$typeName] ?? 0) + $cnt;

        }

        // merge per category + ALL
        foreach($temp as $catKey => $data) {
            $result[$catKey] = $data;

            foreach($data['overview'] as $k => $v) {
                $result['all']['overview'][$k] += $v;
            }

            foreach($data['status'] as $k => $v) {
                $result['all']['status'][$k] += $v;
            }

            foreach($data['type'] as $typeName => $v) {
                $result['all']['type'][$typeName] = ($result['all']['type'][$typeName] ?? 0) + $v;
            }
        }

        Response::done($result, "Inventory counts load successfully");
            //  Response::done($temp, "Inventory counts load successfully");

       

    } catch(Exception $e) {
        Response::error([], "Failed to fetch inventory counts: " . $e->getMessage());
    }
}

function getInventoryList($conn)
{
    try {
        $data = [];
        $q = $conn->query("CALL sp_get_inventory_list()");

        while ($row = $q->fetch_assoc()) {
            $data[] = $row;
        }

        Response::done($data, "Inventory list load successfully");
    } catch(Exception $e) {
        Response::error([], "Failed to fetch inventory list: " . $e->getMessage());
    }
}

function getOtherDetails($conn)
{
    try {
        $details_id = $_POST['details_id'] ?? '';
        if (!$details_id) throw new Exception("Missing details_id");

        $stmt = $conn->prepare("CALL sp_get_other_details(?)");
        $stmt->bind_param("i", $details_id);
        $stmt->execute();
        $q = $stmt->get_result();

        $data = [];
        while ($row = $q->fetch_assoc()) $data[] = $row;

        Response::done($data, "Details load successfully");
    } catch(Exception $e) {
        Response::error([], "Failed to fetch Details: " . $e->getMessage());
    }
}

function getSpecsDevice($conn) {
    try {
        $details_id = $_POST['details_id'] ?? '';
        if (!$details_id) throw new Exception("Missing details_id");

        $stmt = $conn->prepare("CALL sp_get_specs_device(?)");
        $stmt->bind_param("i", $details_id);
        $stmt->execute();
        $q = $stmt->get_result();

        $data = [];
        while ($row = $q->fetch_assoc()) $data[] = $row;

        Response::done($data, "Specs load successfully");
    } catch(Exception $e) {
        Response::error([], "Failed to fetch specs: " . $e->getMessage());
    }
}

function getAdditionalSpecs($conn) {
    try {
        $details_id = $_POST['details_id'] ?? '';
        if (!$details_id) throw new Exception("Missing details_id");

        $stmt = $conn->prepare("CALL sp_get_additional_specs(?)");
        $stmt->bind_param("i", $details_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $data = [];
        while ($row = $result->fetch_assoc()) $data[] = $row;

        Response::done($data, "Additional specs loaded successfully");
    } catch (Exception $e) {
        Response::error([], $e->getMessage());
    }
}

function getAuditTrail($conn) {
    try {
        $details_id = $_POST['details_id'] ?? '';
        if (!$details_id) throw new Exception("Missing details_id");

        $stmt = $conn->prepare("CALL sp_get_audit_trail(?)");
        $stmt->bind_param("i", $details_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $data = [];
        while ($row = $result->fetch_assoc()) $data[] = $row;

        Response::done($data, "Audit trail loaded successfully");
    } catch (Exception $e) {
        Response::error([], "Failed to fetch audit trail: " . $e->getMessage());
    }
}

function getSpecsHistory($conn) {
    try {
        $details_id = $_POST['details_id'] ?? '';
        if (!$details_id) throw new Exception("Missing device ID");

        $stmt = $conn->prepare("CALL sp_get_specs_history(?)");
        $stmt->bind_param("i", $details_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $data = [];
        while ($row = $result->fetch_assoc()) $data[] = $row;

        Response::done($data, "Specs history loaded successfully");
    } catch (Exception $e) {
        Response::error([], "Failed to fetch specs history: " . $e->getMessage());
    }
}

function getSoftwareInstalled($conn) {
    try {
        $details_id = $_POST['details_id'] ?? '';
        if (!$details_id) throw new Exception("Invalid details ID");

        $stmt = $conn->prepare("CALL sp_get_software_installed(?)");
        $stmt->bind_param("i", $details_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $data = [];
        while ($row = $result->fetch_assoc()) $data[] = $row;

        Response::done($data, "Software installed loaded successfully");
    } catch (Exception $e) {
        Response::error([], "Failed to fetch software installed: " . $e->getMessage());
    }
}

function getAssetsByStatus($conn) {
    try {
        $status = $_POST['status'] ?? 'All';
        $category = $_POST['category'] ?? 'All';

        // Log the incoming request
        error_log("Getting assets - Status: $status, Category: $category");

        $stmt = $conn->prepare("CALL sp_get_assets_by_status(?, ?)");
        $stmt->bind_param("ss", $status, $category);
        $stmt->execute();
        $result = $stmt->get_result();

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        // Log the result count
        error_log("Found " . count($data) . " assets");

        Response::done($data, "Assets loaded successfully");
    } catch(Exception $e) {
        error_log("Error fetching assets: " . $e->getMessage());
        Response::error([], "Failed to fetch assets: " . $e->getMessage());
    }
}
