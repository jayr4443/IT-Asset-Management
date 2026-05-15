<?php
include '../../services/action_handle.php';

// INSERT CATEGORY
function categoryInsert($conn)
{
    if (!isset($_POST['category_name']) || empty(trim($_POST['category_name']))) {
        Response::error([], "Missing category name");
        return;
    }

    $category_name = trim($_POST['category_name']);

    // 🔍 Check duplicate
    $stmt = $conn->prepare("SELECT category_id FROM tbl_category WHERE category_name = ?");
    $stmt->bind_param("s", $category_name);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        Response::error([], "Category already exists");
        return;
    }
    $stmt->close();

    // Insert new category
    $category_dtc = date("Y-m-d H:i:s");
    $stmt = $conn->prepare("INSERT INTO tbl_category (category_name, category_dtc) VALUES (?, ?)");
    $stmt->bind_param("ss", $category_name, $category_dtc);

    if ($stmt->execute()) {
        Response::done([], "Category inserted successfully");
    } else {
        Response::error([], "Insert failed: " . $stmt->error);
    }

    $stmt->close();
}


// GET CATEGORIES
function getCategories($conn)
{
    $sql = "SELECT category_id AS id, category_name FROM tbl_category ORDER BY category_dtc DESC";
    $result = $conn->query($sql);

    $categories = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
    }

    Response::done($categories, "Categories retrieved successfully");
}

// UPDATE CATEGORY
function categoryUpdate($conn)
{
    if (!isset($_POST['id'], $_POST['category_name'])) {
        Response::error([], "Missing parameters");
        return;
    }

    $id = intval($_POST['id']);
    $new_name = trim($_POST['category_name']);

    // Get current name
    $stmt = $conn->prepare("SELECT category_name FROM tbl_category WHERE category_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $current = $result->fetch_assoc();
    $stmt->close();

    if (!$current) {
        Response::error([], "Category not found");
        return;
    }

    // 🔍 No changes
    if ($current['category_name'] === $new_name) {
        Response::done([], "No changes detected");
        return;
    }

    // 🔍 Check duplicate
    $stmt = $conn->prepare("SELECT category_id FROM tbl_category WHERE category_name = ? AND category_id != ?");
    $stmt->bind_param("si", $new_name, $id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        Response::error([], "Category name already exists");
        return;
    }
    $stmt->close();

    // UPDATE
    $stmt = $conn->prepare("UPDATE tbl_category SET category_name=? WHERE category_id=?");
    $stmt->bind_param("si", $new_name, $id);

    if ($stmt->execute()) {
        Response::done([], "Category updated successfully");
    } else {
        Response::error([], "Update failed: " . $stmt->error);
    }

    $stmt->close();
}


// DELETE CATEGORY
function categoryDelete($conn)
{
    if (!isset($_POST['id'])) {
        Response::error([], "Missing category ID");
        return;
    }

    $id = intval($_POST['id']);

    $stmt = $conn->prepare("DELETE FROM tbl_category WHERE category_id=?");
    if (!$stmt) {
        Response::error([], "Prepare failed: " . $conn->error);
        return;
    }

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        Response::done([], "Category deleted successfully");
    } else {
        Response::error([], "Delete failed: " . $stmt->error);
    }

    $stmt->close();
}


function typeInsert($conn) {
    if (!isset($_POST['type_name'], $_POST['category_id']) || empty(trim($_POST['type_name']))) {
        Response::error([], "Missing parameters");
        return;
    }

    $type_name = trim($_POST['type_name']);
    $category_id = intval($_POST['category_id']);

    // 🔍 Check duplicate type per category
    $stmt = $conn->prepare("SELECT type_id FROM tbl_type WHERE type_name = ? AND id_category = ?");
    $stmt->bind_param("si", $type_name, $category_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        Response::error([], "Type already exists in this category");
        return;
    }
    $stmt->close();

    // INSERT
    $type_dtc = date("Y-m-d H:i:s");
    $stmt = $conn->prepare("INSERT INTO tbl_type (id_category, type_name, type_dtc) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $category_id, $type_name, $type_dtc);

    if ($stmt->execute()) {
        Response::done(["id" => $stmt->insert_id], "Type added successfully");
    } else {
        Response::error([], "Insert failed: ".$stmt->error);
    }

    $stmt->close();
}


function getAllTypes($conn) {
    $sql = "SELECT type_id AS id, category_name, type_name FROM vw_maintenance ORDER BY type_dtc DESC";
    $result = $conn->query($sql);

    $categories = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
    }

    Response::done($categories, "Categories retrieved successfully");
}

// UPDATE TYPE
function typeUpdate($conn)
{
    if (!isset($_POST['id'], $_POST['type_name'])) {
        Response::error([], "Missing parameters");
        return;
    }

    $id = intval($_POST['id']);
    $new_name = trim($_POST['type_name']);

    // Get current type
    $stmt = $conn->prepare("SELECT type_name, id_category FROM tbl_type WHERE type_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $current = $result->fetch_assoc();
    $stmt->close();

    if (!$current) {
        Response::error([], "Type not found");
        return;
    }

    // 🔍 No changes
    if ($current['type_name'] === $new_name) {
        Response::done([], "No changes detected");
        return;
    }

    // 🔍 Check duplicate within same category
    $stmt = $conn->prepare("SELECT type_id FROM tbl_type WHERE type_name = ? AND id_category = ? AND type_id != ?");
    $stmt->bind_param("sii", $new_name, $current['id_category'], $id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        Response::error([], "Type name already exists in this category");
        return;
    }
    $stmt->close();

    // UPDATE
    $stmt = $conn->prepare("UPDATE tbl_type SET type_name=? WHERE type_id=?");
    $stmt->bind_param("si", $new_name, $id);

    if ($stmt->execute()) {
        Response::done([], "Type updated successfully");
    } else {
        Response::error([], "Update failed: " . $stmt->error);
    }

    $stmt->close();
}

// DELETE TYPE
function typeDelete($conn)
{
    if (!isset($_POST['id'])) {
        Response::error([], "Missing type ID");
        return;
    }

    $id = intval($_POST['id']);

    $stmt = $conn->prepare("DELETE FROM tbl_type WHERE type_id=?");
    if (!$stmt) {
        Response::error([], "Prepare failed: " . $conn->error);
        return;
    }

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        Response::done([], "Type deleted successfully");
    } else {
        Response::error([], "Delete failed: " . $stmt->error);
    }

    $stmt->close();
}

// function getNextCBKSeries($conn) {
//     $brand = $_POST['brand'] ?? '';
//     $type  = $_POST['type'] ?? '';

//     if (!$brand || !$type) {
//         Response::error([], "Missing brand or type.");
//         return;
//     }

//     $prefix = "CBK-$brand-$type-";

//     $sql = "SELECT hostname
//             FROM tbl_devices_specs
//             WHERE hostname LIKE ?
//             ORDER BY CAST(SUBSTRING_INDEX(hostname, '-', -1) AS UNSIGNED) DESC
//             LIMIT 1";

//     $stmt = $conn->prepare($sql);
//     if (!$stmt) {
//         Response::error([], "Prepare failed: " . $conn->error);
//         return;
//     }

//     $likePattern = $prefix . "%";
//     $stmt->bind_param("s", $likePattern);
//     $stmt->execute();
//     $stmt->store_result();
//     $stmt->bind_result($lastHostname);

//     $series = 1;

//     if ($stmt->fetch() && $lastHostname) {
//         $parts = explode("-", $lastHostname);
//         $series = intval($parts[3]) + 1;
//     }

//     $next = str_pad($series, 5, "0", STR_PAD_LEFT);

//     Response::done(
//         [
//             "next" => $next,
//             "hostname" => $prefix . $next
//         ],
//         "Next hostname series generated."
//     );
// }

function getNextCBKSeries($conn) {
    $brand = $_POST['brand'] ?? '';
    $type  = $_POST['type'] ?? '';

    if (!$brand || !$type) {
        Response::error([], "Missing brand or type.");
        return;
    }

    // CBK-{brand}-{type}-{series}
    $sql = "SELECT hostname
            FROM tbl_devices_specs
            WHERE hostname LIKE 'CBK-%'
            ORDER BY CAST(SUBSTRING_INDEX(hostname, '-', -1) AS UNSIGNED) DESC
            LIMIT 1";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        Response::error([], "Prepare failed: " . $conn->error);
        return;
    }

    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($lastHostname);

    $series = 1;

    if ($stmt->fetch() && $lastHostname) {
        $parts = explode('-', $lastHostname);
        $series = intval(end($parts)) + 1;
    }

    $next = str_pad($series, 5, "0", STR_PAD_LEFT);

    $hostname = "CBK-$brand-$type-$next";

    Response::done(
        [
            "next"     => $next,
            "hostname" => $hostname
        ],
        "Next CBK generated (global continuous series)."
    );
}


function getNextITDSeries($conn)
{
    $type = $_POST['type'] ?? '';

    if (!$type) {
        Response::error([], "Missing type id");
        return;
    }

    // Format type to 3 digits, e.g., 1 → 001
    $typeCode = str_pad($type, 3, "0", STR_PAD_LEFT);

    $prefix = "ITD-" . $typeCode . "-"; // Correct concatenation

    // Find latest series safely
    $sql = "SELECT asset_tag
            FROM tbl_details
            WHERE asset_tag LIKE ?
            ORDER BY CAST(SUBSTRING_INDEX(asset_tag, '-', -1) AS UNSIGNED) DESC
            LIMIT 1";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        Response::error([], "Prepare failed: " . $conn->error);
        return;
    }

    $likePattern = $prefix . "%"; // e.g., ITD-001-%
    $stmt->bind_param("s", $likePattern);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($lastTag);

    $series = 1; // Default first series

    if ($stmt->fetch() && $lastTag) {
        // Split by '-' and take the last part
        $parts = explode("-", $lastTag);
        if (isset($parts[2]) && is_numeric($parts[2])) {
            $series = intval($parts[2]) + 1; // Increment
        }
    }

    $next = str_pad($series, 5, "0", STR_PAD_LEFT); // 5-digit series
    $newTag = $prefix . $next;

    Response::done(
        [
            "next" => $next,
            "asset_tag" => $newTag
        ],
        "Next ITD asset tag generated."
    );
}



