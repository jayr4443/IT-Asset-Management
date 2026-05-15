<?php
include '../../services/action_handle.php';

function getEmployeeData($conn)
{
    $query = "
        SELECT 
            id,
            company,
            empid,
            firstname,
            middlename,
            lastname,
            status,
            department,
            position,
            email,
            datehired,
            tenure
        FROM vw_employee
        ORDER BY id DESC
    ";

    $result = mysqli_query($conn, $query);

    // DATABASE ERROR
    if (!$result) {

        Response::error(
            [],
            "Database query failed: " . mysqli_error($conn)
        );

        return;
    }

    $employees = [];

    while ($row = mysqli_fetch_assoc($result)) {

        $employees[] = $row;

    }

    // ALWAYS RETURN SUCCESS
    Response::done(
        $employees,
        empty($employees)
            ? "No employees found"
            : "Employee list fetched successfully"
    );
}

function insertEmployee($conn)
{
    $company = $_POST['company'] ?? '';
    $empid = $_POST['empid'] ?? '';
    $firstname = $_POST['firstname'] ?? '';
    $middlename = $_POST['middlename'] ?? '';
    $lastname = $_POST['lastname'] ?? '';
    $email = $_POST['email'] ?? '';
    $datehired = $_POST['datehired'] ?? '';
    $department = $_POST['department'] ?? '';
    $position = $_POST['position'] ?? '';
    $status = $_POST['status'] ?? '';

    if (empty($company) || empty($empid) || empty($firstname) || empty($lastname)) {
        Response::error([], "Missing required fields");
        return;
    }

    $stmt = $conn->prepare("
        INSERT INTO tbl_employee_list 
        (company, empid, firstname, middlename, lastname, email, datehired, department, position, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "ssssssssss",
        $company,
        $empid,
        $firstname,
        $middlename,
        $lastname,
        $email,
        $datehired,
        $department,
        $position,
        $status
    );

    if ($stmt->execute()) {
        Response::done([
            "company" => $company,
            "empid" => $empid,
            "firstname" => $firstname,
            "lastname" => $lastname
        ], "Employee inserted successfully");
    } else {
        Response::error([], $stmt->error);
    }

    $stmt->close();
}

function updateEmployee($conn)
{
    $id = $_POST['id'] ?? null;

    if (!$id) {
        Response::error([], "Missing employee ID");
        return;
    }

    $empid = $_POST['empid'];
    $company = $_POST['company'];
    $firstname = $_POST['firstname'];
    $middlename = $_POST['middlename'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $datehired = $_POST['datehired'];
    $department = $_POST['department'];
    $position = $_POST['position'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("
        UPDATE tbl_employee_list 
        SET company=?, empid=?, firstname=?, middlename=?, lastname=?, email=?, datehired=?, department=?, position=?, status=?
        WHERE id=?
    ");

    $stmt->bind_param(
        "ssssssssssi",
        $company,
        $empid,
        $firstname,
        $middlename,
        $lastname,
        $email,
        $datehired,
        $department,
        $position,
        $status,
        $id
    );

    if ($stmt->execute()) {
        Response::done([
            "id" => $id,
            "empid" => $empid,
            "firstname" => $firstname,
            "lastname" => $lastname
        ], "Employee updated successfully");
    } else {
        Response::error([], $stmt->error);
    }

    $stmt->close();
}

function deleteEmployee($conn)
{
    $id = $_POST['id'] ?? null;

    if (!$id) {
        Response::error([], "Missing employee ID");
        return;
    }

    $stmt = $conn->prepare("DELETE FROM tbl_employee_list WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        Response::done(["id" => $id], "Employee deleted successfully");
    } else {
        Response::error([], $stmt->error);
    }

    $stmt->close();
}