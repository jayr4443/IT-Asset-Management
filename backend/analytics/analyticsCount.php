<?php
include '../../services/action_handle.php';

// function analyticsCountsRetrieve($conn) {
//     try {
//         // ======================
//         // 1️⃣ Asset Counts & Conditions
//         // ======================
//         // Count total assets and breakdowns by status and condition from the view vw_summary_asset
//         $sql = "
//             SELECT
//                 COUNT(*) AS total_assets,                                     -- Total number of assets
//                 COUNT(CASE WHEN status = 'Deployed' THEN 1 END) AS deployed,  -- Count of assets currently deployed
//                 COUNT(CASE WHEN status = 'Reserved' THEN 1 END) AS reserved,  -- Count of reserved assets
//                 COUNT(CASE WHEN status = 'Spare' THEN 1 END) AS spare,        -- Count of spare assets
//                 COUNT(CASE WHEN status = 'Retired' THEN 1 END) AS retired,    -- Count of retired assets
//                 COUNT(CASE WHEN status = 'Borrowed' THEN 1 END) AS borrowed,  -- Count of borrowed assets
//                 COUNT(CASE WHEN `condition` = 'Brand New' THEN 1 END) AS brand_new,       -- Count of brand new assets
//                 COUNT(CASE WHEN `condition` = 'Operational' THEN 1 END) AS operational,  -- Count of operational assets
//                 COUNT(CASE WHEN `condition` = 'Existing' THEN 1 END) AS existing,        -- Count of existing assets
//                 COUNT(CASE WHEN `condition` = 'Unused' THEN 1 END) AS unused             -- Count of unused assets
//             FROM vw_summary_asset
//         ";

//         $stmt = $conn->prepare($sql);
//         if (!$stmt) throw new Exception($conn->error);
//         $stmt->execute();
//         $result = $stmt->get_result();
//         $data = $result->fetch_assoc() ?: [];

//         // Convert string counts to integers for calculations
//         $total = (int)($data['total_assets'] ?? 0);
//         $deployed = (int)($data['deployed'] ?? 0);
//         $reserved = (int)($data['reserved'] ?? 0);

//         // ======================
//         // 2️⃣ Compute Key Metrics
//         // ======================
//         // Utilization rate = percentage of deployed assets relative to total assets
//         $data['utilization_rate'] = $total ? round(($deployed / $total) * 100, 1) : 0;

//         // Current maintenance rate = percentage of reserved assets relative to total assets
//         $data['current_maintenance_rate'] = $total ? round(($reserved / $total) * 100, 1) : 0;

//         // Growth rate: placeholder random value between 1-5% (can be replaced with actual calculation)
//         $data['growth_rate'] = rand(1, 5);

//         // Available assets = number of brand new assets
//         $data['available'] = (int)($data['brand_new'] ?? 0);

//         // ======================
//         // 3️⃣ Top Locations (Top 5)
//         // ======================
//         // Count number of assets per location and sort descending
//         $sqlLoc = "
//             SELECT 
//                 COALESCE(location, 'Unknown') AS location, -- Default 'Unknown' if location is NULL
//                 COUNT(*) AS total                           -- Number of assets in this location
//             FROM vw_summary_asset
//             GROUP BY location
//             ORDER BY total DESC
//             LIMIT 5                                      -- Top 5 locations only
//         ";
//         $stmtLoc = $conn->prepare($sqlLoc);
//         $stmtLoc->execute();
//         $data['top_locations'] = $stmtLoc->get_result()->fetch_all(MYSQLI_ASSOC);

//         // ======================
//         // 4️⃣ Categories (Top 5)
//         // ======================
//         // Count number of assets per category and sort descending
//         $sqlCat = "
//             SELECT 
//                 COALESCE(category_name, 'Unknown') AS category_name, -- Default 'Unknown' if category_name is NULL
//                 COUNT(*) AS total                                     -- Number of assets in this category
//             FROM vw_summary_asset
//             GROUP BY category_name
//             ORDER BY total DESC
//             LIMIT 5                                                -- Top 5 categories
//         ";
//         $stmtCat = $conn->prepare($sqlCat);
//         $stmtCat->execute();
//         $categories = $stmtCat->get_result()->fetch_all(MYSQLI_ASSOC);

//         $data['categories'] = $categories;                   // Send category breakdown to frontend
//         $data['total_categories'] = count($categories);      // Total number of distinct top categories returned


//         // ======================
// // 6️⃣ Asset Value by Year
// // ======================
// $sqlValue = "
//     SELECT 
//         YEAR(purchase_date) AS year,
//         SUM(`value`) AS total_value
//     FROM vw_summary_asset
//     WHERE purchase_date IS NOT NULL
//     GROUP BY YEAR(purchase_date)
//     ORDER BY year ASC
// ";

// $stmtValue = $conn->prepare($sqlValue);
// $stmtValue->execute();
// $data['asset_values'] = $stmtValue->get_result()->fetch_all(MYSQLI_ASSOC);

// // ======================
// // 7️⃣ Asset Value by Month (Selected Year)
// // ======================
// $selectedYear = $_POST['year'] ?? date('Y');

// $sqlMonthly = "
//     SELECT 
//         DATE_FORMAT(purchase_date, '%b') AS month_label,
//         MONTH(purchase_date) AS month_num,
//         SUM(`value`) AS total_value
//     FROM vw_summary_asset
//     WHERE purchase_date IS NOT NULL
//       AND YEAR(purchase_date) = ?
//     GROUP BY MONTH(purchase_date)
//     ORDER BY month_num ASC
// ";

// $stmtMonthly = $conn->prepare($sqlMonthly);
// $stmtMonthly->bind_param("i", $selectedYear);
// $stmtMonthly->execute();

// $data['asset_values_monthly'] =
//     $stmtMonthly->get_result()->fetch_all(MYSQLI_ASSOC);


//         Response::done($data, "Analytics retrieved successfully");

//     } catch (Throwable $e) {
//         // Catch database errors or other exceptions and return error response
//         Response::error([], "Database error: " . $e->getMessage());
//     }
// }

function analyticsCountsRetrieve($conn) {
    $year = $_POST['year'] ?? date('Y');

    $stmt = $conn->prepare("CALL sp_analytics_counts_retrieve(?)");
    $stmt->bind_param("i", $year);
    $stmt->execute();

    /* 1️⃣ Main metrics */
    $result = $stmt->get_result();
    $data = $result->fetch_assoc() ?: [];

    /* 2️⃣ Top locations */
    $stmt->next_result();
    $data['top_locations'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC) ?? [];

    /* 3️⃣ Categories */
    $stmt->next_result();
    $categories = $stmt->get_result()->fetch_all(MYSQLI_ASSOC) ?? [];
    $data['categories'] = $categories;
    $data['total_categories'] = count($categories);

    /* 4️⃣ Asset value by year */
    $stmt->next_result();
    $data['asset_values'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC) ?? [];

    /* 5️⃣ Asset value by month */
    $stmt->next_result();
    $data['asset_values_monthly'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC) ?? [];

    /* 6️⃣ Device Age Distribution */
    $stmt->next_result();
    $data['device_age_distribution'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC) ?? [];

    /* 7️⃣ End-of-Life Forecast */
    $stmt->next_result();
    $data['end_of_life_assets'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC) ?? [];

    /* 🔥 Flush remaining results */
    while ($stmt->more_results() && $stmt->next_result()) {
        $stmt->get_result();
    }

    Response::done($data, "Analytics retrieved successfully");
}
