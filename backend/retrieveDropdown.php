<?php
include '../services/action_handle.php';

function retrievePopulateDropdown($conn) {
    $categories = [];
    $types = [];

    // Fetch categories
    $catResult = $conn->query("SELECT category_id, category_name FROM tbl_category ORDER BY category_name ASC");
    while ($row = $catResult->fetch_assoc()) {
        $categories[] = $row;
    }

    // Fetch types
    $typeResult = $conn->query("SELECT type_id, type_name, id_category FROM tbl_type ORDER BY type_name ASC");
    while ($row = $typeResult->fetch_assoc()) {
        $types[] = $row;
    }

    $data = [
        'categories' => $categories,
        'types' => $types
    ];

    Response::done($data, "Dropdown data retrieved successfully.");
}

function getSoftwareApps($conn) {
    $softwareApps = [];
    $result = $conn->query("SELECT softwareapp_id, software_name FROM tbl_softwareapp ORDER BY software_name ASC");
    while ($row = $result->fetch_assoc()) {
        $softwareApps[] = $row;
    }

    // Return array directly in res.data
    Response::done($softwareApps, "Software applications retrieved successfully.");
}
