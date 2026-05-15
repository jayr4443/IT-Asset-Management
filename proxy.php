
/**
 * ============================================================
 *  proxy.php — ITAMS Integration Portal Proxy
 *  Author : Joshua (Fixed)
 *
 *  LOCATION: /ITAMS/proxy.php
 *
 *  FIXES:
 *  - apiTransactions() SQL corrected (removed invalid columns)
 *  - Added GET api/transactions/{no} endpoint
 *  - Added asset_tag normalization in apiAssets
 * ============================================================
 */

// if (session_status() === PHP_SESSION_NONE) {
//     session_start();
// }

// $origin = $_SERVER['HTTP_ORIGIN'] ?? '*';
// header('Access-Control-Allow-Origin: ' . $origin);
// header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
// header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');
// header('Access-Control-Allow-Credentials: true');
// header('Content-Type: application/json');

// if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

// require_once __DIR__ . '/services/database_connection.php'; // provides $conn

// $action = $_POST['action'] ?? $_GET['action'] ?? '';
// if (empty($action)) { jsonResponse(['status_code' => 400, 'error' => 'No action specified'], 400); }

// switch ($action) {
//     case 'authenticate': handleAuthenticate($conn); break;
//     case 'logout':       handleLogout();            break;
//     case 'whoami':       handleWhoami();            break;
//     case 'api':          handleApi($conn);          break;
//     default:             jsonResponse(['status_code' => 400, 'error' => 'Unknown action: ' . $action], 400);
// }

// // ── AUTHENTICATE ──────────────────────────────────────────
// function handleAuthenticate($conn) {
//     $username = trim($_POST['username'] ?? '');
//     $password = trim($_POST['password'] ?? '');

//     if (empty($username) || empty($password)) {
//         jsonResponse(['status_code' => 400, 'status_msg' => 'Username and password are required.'], 400);
//     }

//     $adServer = 'CBKHIAD.cbkhi.group.local';
//     $ldap = ldap_connect($adServer);
//     if (!$ldap) { jsonResponse(['status_code' => 500, 'status_msg' => 'Cannot connect to LDAP server.'], 500); }

//     ldap_set_option($ldap, LDAP_OPT_PROTOCOL_VERSION, 3);
//     ldap_set_option($ldap, LDAP_OPT_REFERRALS, 0);

//     $bind = @ldap_bind($ldap, $username . '@cbkhi.group.local', $password);
//     if (!$bind) {
//         jsonResponse(['status_code' => 401, 'status_msg' => 'Your username or password is incorrect.'], 401);
//     }

//     $search  = @ldap_search($ldap, 'DC=cbkhi, DC=group, DC=local', "(sAMAccountName=$username)", ['mail']);
//     $entries = @ldap_get_entries($ldap, $search);
//     @ldap_close($ldap);

//     if ($entries['count'] == 0 || empty($entries[0]['mail'][0])) {
//         jsonResponse(['status_code' => 401, 'status_msg' => 'LDAP email not found.'], 401);
//     }

//     $ldapEmail = $entries[0]['mail'][0];

//     $emailEsc = mysqli_real_escape_string($conn, $ldapEmail);
//     $result   = mysqli_query($conn, "SELECT id, company, empid, fullname, department, position, email, role FROM vw_login WHERE email = '$emailEsc'");

//     if (!$result || mysqli_num_rows($result) === 0) {
//         jsonResponse(['status_code' => 403, 'status_msg' => 'User not found or not authorized.'], 403);
//     }

//     $data = mysqli_fetch_assoc($result);
//     $_SESSION['user'] = $data;

//     error_log('[ITAMS Portal] Login OK: ' . $data['fullname'] . ' | Role: ' . $data['role']);

//     jsonResponse(['status_code' => 200, 'status_msg' => 'Login successful.', 'data' => $data], 200);
// }

// // ── API ROUTER ────────────────────────────────────────────
// function handleApi($conn) {
//     if (empty($_SESSION['user'])) {
//         jsonResponse(['status_code' => 401, 'status_msg' => 'Not authenticated.'], 401);
//     }

//     $method   = strtoupper(trim($_POST['method']   ?? 'GET'));
//     $endpoint = trim($_POST['endpoint'] ?? '');
//     $endpoint = ltrim($endpoint, '/');

//     // ── GET api/stats ──────────────────────────────────────
//     if ($method === 'GET' && $endpoint === 'api/stats') {
//         apiStats($conn);

//     // ── GET api/assets/{id} ────────────────────────────────
//     } elseif ($method === 'GET' && preg_match('#^api/assets/(.+)$#', $endpoint, $m)) {
//         apiAssetById($conn, $m[1]);

//     // ── GET api/assets ─────────────────────────────────────
//     } elseif ($method === 'GET' && $endpoint === 'api/assets') {
//         apiAssets($conn);

//     // ── POST api/assets ────────────────────────────────────
//     } elseif ($method === 'POST' && $endpoint === 'api/assets') {
//         apiCreateAsset($conn);

//     // ── GET api/employees ──────────────────────────────────
//     } elseif ($method === 'GET' && $endpoint === 'api/employees') {
//         apiEmployees($conn);

//     // ── GET api/transactions/{no} ──────────────────────────
//     } elseif ($method === 'GET' && preg_match('#^api/transactions/(.+)$#', $endpoint, $m)) {
//         apiTransactionByNo($conn, $m[1]);

//     // ── GET api/transactions ───────────────────────────────
//     } elseif ($method === 'GET' && $endpoint === 'api/transactions') {
//         apiTransactions($conn);

//     // ── POST api/transactions ──────────────────────────────
//     } elseif ($method === 'POST' && $endpoint === 'api/transactions') {
//         apiCreateTransaction($conn);

//     // ── GET health ─────────────────────────────────────────
//     } elseif ($method === 'GET' && $endpoint === 'health') {
//         jsonResponse(['status_code' => 200, 'status' => 'ok', 'version' => 'ITAMS v2.4'], 200);

//     } else {
//         jsonResponse(['status_code' => 404, 'error' => 'Endpoint not found: ' . $endpoint], 404);
//     }
// }

// // ── STATS ──────────────────────────────────────────────────
// function apiStats($conn) {
//     $total = 0;
//     $r = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM tbl_details");
//     if ($r) { $row = mysqli_fetch_assoc($r); $total = (int)$row['cnt']; }

//     $assigned = 0;
//     $r = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM tbl_details WHERE assigned_empid IS NOT NULL AND assigned_empid <> ''");
//     if ($r) { $row = mysqli_fetch_assoc($r); $assigned = (int)$row['cnt']; }

//     $expense = 0;
//     $r = mysqli_query($conn, "SELECT SUM(value) AS total_value FROM tbl_details");
//     if ($r) { $row = mysqli_fetch_assoc($r); $expense = (float)$row['total_value']; }

//     $categories = [];
//     $r = mysqli_query($conn, "
//         SELECT c.category_name, COUNT(*) AS cnt
//         FROM tbl_details d
//         JOIN tbl_category c ON d.category_id = c.category_id
//         GROUP BY c.category_name
//         ORDER BY cnt DESC
//     ");
//     if ($r) { while ($row = mysqli_fetch_assoc($r)) { $categories[$row['category_name']] = (int)$row['cnt']; } }

//     $statuses = [];
//     $r = mysqli_query($conn, "SELECT status, COUNT(*) AS cnt FROM tbl_details GROUP BY status");
//     if ($r) { while ($row = mysqli_fetch_assoc($r)) { $statuses[$row['status']] = (int)$row['cnt']; } }

//     $warranty_alerts = [];
//     $r = mysqli_query($conn, "
//         SELECT d.details_id, d.asset_tag, d.assigned_to, d.location, dt.warranty_date
//         FROM tbl_details d
//         JOIN tbl_dates dt ON d.details_id = dt.details_id
//         WHERE dt.warranty_date IS NOT NULL
//           AND dt.warranty_date >= CURDATE()
//           AND dt.warranty_date <= DATE_ADD(CURDATE(), INTERVAL 90 DAY)
//         ORDER BY dt.warranty_date ASC
//         LIMIT 20
//     ");
//     if ($r) { while ($row = mysqli_fetch_assoc($r)) { $warranty_alerts[] = $row; } }

//     jsonResponse([
//         'status_code' => 200,
//         'data' => [
//             'total'           => $total,
//             'assigned'        => $assigned,
//             'maintenance'     => $maintenance,
//             'api_calls'       => 0,
//             'categories'      => $categories,
//             'statuses'        => $statuses,
//             'warranty_alerts' => $warranty_alerts,
//         ]
//     ], 200);
// }

// // ── ASSETS LIST ────────────────────────────────────────────
// function apiAssets($conn) {
//     $sql = "
//         SELECT
//             d.details_id,
//             d.asset_tag,
//             tds.hostname,
//             d.brand,
//             d.model,
//             d.serial_number,
//             c.category_name,
//             t.type_name,
//             d.status,
//             d.`condition`,
//             d.location,
//             d.value,
//             v.vendor_name,
//             CONCAT(e.firstname,' ',e.lastname) AS assigned_to,
//             e.empid        AS assigned_empid,
//             e.department,
//             e.position
//         FROM tbl_details d
//         LEFT JOIN tbl_category c ON d.category_id = c.category_id
//         LEFT JOIN tbl_type t ON d.type_id = t.type_id
//         LEFT JOIN tbl_vendor v ON d.vendor = v.vendor_id
//         LEFT JOIN db_appraisal.v_emplist e ON d.assigned_empid = e.empid
//         LEFT JOIN tbl_devices_specs tds ON d.details_id = tds.details_id
//         ORDER BY d.details_id DESC
//     ";
//     $r = mysqli_query($conn, $sql);
//     if (!$r) { jsonResponse(['status_code' => 500, 'error' => mysqli_error($conn)], 500); }
//     $items = [];
//     while ($row = mysqli_fetch_assoc($r)) {
//         foreach ($row as $k => $v) { if (is_null($v) || $v === '') $row[$k] = '-'; }
//         $items[] = $row;
//     }
//     jsonResponse(['status_code' => 200, 'data' => $items, 'total' => count($items)], 200);
// }

// // ── ASSET BY ID ────────────────────────────────────────────
// function apiAssetById($conn, $id) {
//     $id = mysqli_real_escape_string($conn, $id);
//     $sql = "
//        SELECT
//     d.details_id,
//     d.asset_tag,
//     tds.hostname,
//     d.brand,
//     d.model,
//     d.serial_number,
//     c.category_name,
//     t.type_name,
//     d.status,
//     d.`condition`,
//     d.location,
//     d.value,
//     v.vendor_name,
//     CONCAT(e.firstname,' ',e.lastname) AS assigned_to,
//     e.empid AS assigned_empid,
//     e.department,
//     e.position,
//     p.processor_model,
//     r.ram_size,
//     s.ssd_capacity,
//     h.hdd_capacity,
//     sp.os_version,
//     sp.os_license,
//     dt.purchase_date,
//     dt.date_receive,
//     dt.date_deployment,
//     dt.warranty_date,
//     dt.dtc_date
// FROM tbl_details d
// LEFT JOIN tbl_category c ON d.category_id = c.category_id
// LEFT JOIN tbl_type t ON d.type_id = t.type_id
// LEFT JOIN tbl_vendor v ON d.vendor = v.vendor_id
// LEFT JOIN db_appraisal.v_emplist e ON d.assigned_empid = e.empid
// LEFT JOIN tbl_devices_specs sp ON d.details_id = sp.details_id
// LEFT JOIN tbl_devices_specs tds ON d.details_id = tds.details_id
// LEFT JOIN tbl_dates dt ON d.details_id = dt.details_id
// LEFT JOIN tbl_processor p ON sp.processor_id = p.processor_id
// LEFT JOIN tbl_gpu g ON sp.gpu_id = g.gpu_id
// LEFT JOIN tbl_ram r ON sp.ram_id = r.ram_id
// LEFT JOIN tbl_ssd s ON sp.ssd_id = s.ssd_id
// LEFT JOIN tbl_hdd h ON sp.hdd_id = h.hdd_id
// WHERE d.details_id = '$id' OR d.asset_tag = '$id'
// LIMIT 1;
//     ";
//     $r = mysqli_query($conn, $sql);
//     if (!$r) { jsonResponse(['status_code' => 500, 'error' => mysqli_error($conn)], 500); }
//     if (mysqli_num_rows($r) === 0) { jsonResponse(['status_code' => 404, 'error' => 'Asset not found'], 404); }
//     $row = mysqli_fetch_assoc($r);
//     foreach ($row as $k => $v) { if (is_null($v) || $v === '') $row[$k] = '-'; }
//     jsonResponse(['status_code' => 200, 'data' => $row], 200);
// }

// // ── CREATE ASSET ───────────────────────────────────────────
// function apiCreateAsset($conn) {
//     $payload  = json_decode($_POST['payload'] ?? '{}', true) ?: [];
//     $tag      = mysqli_real_escape_string($conn, $payload['asset_tag']     ?? '');
//     $brand    = mysqli_real_escape_string($conn, $payload['brand']         ?? '');
//     $model    = mysqli_real_escape_string($conn, $payload['model']         ?? '');
//     $serial   = mysqli_real_escape_string($conn, $payload['serial_number'] ?? '');
//     $status   = mysqli_real_escape_string($conn, $payload['status']        ?? 'Active');
//     $cond     = mysqli_real_escape_string($conn, $payload['condition']     ?? 'Good');
//     $location = mysqli_real_escape_string($conn, $payload['location']      ?? '');
//     $notes    = mysqli_real_escape_string($conn, $payload['notes']         ?? '');

//     if (empty($tag)) { jsonResponse(['status_code' => 400, 'error' => 'asset_tag is required'], 400); }

//     $sql = "INSERT INTO tbl_details (asset_tag, brand, model, serial_number, status, `condition`, location, notes)
//             VALUES ('$tag','$brand','$model','$serial','$status','$cond','$location','$notes')";
//     if (!mysqli_query($conn, $sql)) {
//         jsonResponse(['status_code' => 500, 'error' => mysqli_error($conn)], 500);
//     }
//     jsonResponse(['status_code' => 201, 'status_msg' => 'Asset created.', 'asset' => ['asset_tag' => $tag]], 201);
// }

// // ── EMPLOYEES ──────────────────────────────────────────────
// function apiEmployees($conn) {
//     $sql = "
//         SELECT
//             e.empid,
//             CONCAT(e.firstname,' ',e.lastname) AS fullname,
//             e.department,
//             e.position,
//             e.company,
//             e.email,
//             COUNT(d.details_id) AS assets_count
//         FROM db_appraisal.v_emplist e
//         LEFT JOIN tbl_details d ON e.empid = d.assigned_empid
//         GROUP BY e.empid, e.firstname, e.lastname, e.department, e.position, e.company, e.email
//         ORDER BY e.lastname ASC
//     ";
//     $r = mysqli_query($conn, $sql);
//     if (!$r) { jsonResponse(['status_code' => 500, 'error' => mysqli_error($conn)], 500); }
//     $items = [];
//     while ($row = mysqli_fetch_assoc($r)) { $items[] = $row; }
//     jsonResponse(['status_code' => 200, 'data' => $items, 'total' => count($items)], 200);
// }

// // ── TRANSACTIONS LIST ──────────────────────────────────────
// function apiTransactions($conn) {
//     // FIX: Use correct columns from tbl_user_history
//     $sql = "
// SELECT d.details_id, transaction_no, d.asset_tag, tp.type_name, 
// d.assigned_to, d.assigned_empid, e.department, dat.dtc_date, d.`status`, d.notes
// FROM tbl_details d 
// LEFT JOIN tbl_type tp ON d.type_id = tp.type_id
// LEFT JOIN vw_employee e ON d.assigned_empid = e.empid
// LEFT JOIN tbl_dates dat ON d.date_id = dat.date_id
// ORDER BY d.details_id DESC
// LIMIT 200
//     ";
//     $r = mysqli_query($conn, $sql);
//     if (!$r) { jsonResponse(['status_code' => 500, 'error' => mysqli_error($conn)], 500); }
//     $items = [];
//     while ($row = mysqli_fetch_assoc($r)) {
//         foreach ($row as $k => $v) { if (is_null($v) || $v === '') $row[$k] = '-'; }
//         $items[] = $row;
//     }
//     jsonResponse(['status_code' => 200, 'data' => $items, 'total' => count($items)], 200);
// }

// // ── TRANSACTION BY NO ──────────────────────────────────────
// function apiTransactionByNo($conn, $txNo) {
//     $txNo = mysqli_real_escape_string($conn, $txNo);
//     $sql = "
//         SELECT
//             h.transaction_no,
//             h.asset_tag,
//             h.type,
//             CONCAT(e.firstname,' ',e.lastname) AS assigned_to,
//             h.empid         AS assigned_empid,
//             e.department,
//             DATE(h.changed_at) AS date,
//             h.status,
//             h.notes
//         FROM tbl_user_history h
//         LEFT JOIN db_appraisal.v_emplist e ON h.empid = e.empid
//         WHERE h.transaction_no = '$txNo'
//         LIMIT 1
//     ";
//     $r = mysqli_query($conn, $sql);
//     if (!$r) { jsonResponse(['status_code' => 500, 'error' => mysqli_error($conn)], 500); }
//     if (mysqli_num_rows($r) === 0) { jsonResponse(['status_code' => 404, 'error' => 'Transaction not found'], 404); }
//     $row = mysqli_fetch_assoc($r);
//     foreach ($row as $k => $v) { if (is_null($v) || $v === '') $row[$k] = '-'; }
//     jsonResponse(['status_code' => 200, 'data' => $row], 200);
// }

// // ── CREATE TRANSACTION ─────────────────────────────────────
// function apiCreateTransaction($conn) {
//     $payload = json_decode($_POST['payload'] ?? '{}', true) ?: [];
//     $type    = mysqli_real_escape_string($conn, $payload['type']           ?? 'Assignment');
//     $tag     = mysqli_real_escape_string($conn, $payload['asset_tag']      ?? '');
//     $empid   = mysqli_real_escape_string($conn, $payload['assigned_empid'] ?? '');
//     $dept    = mysqli_real_escape_string($conn, $payload['department']     ?? '');
//     $notes   = mysqli_real_escape_string($conn, $payload['notes']          ?? '');

//     if (empty($tag)) { jsonResponse(['status_code' => 400, 'error' => 'asset_tag is required'], 400); }

//     $year  = date('Y');
//     $r     = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM tbl_user_history WHERE YEAR(changed_at) = $year");
//     $count = $r ? (int)mysqli_fetch_assoc($r)['cnt'] + 1 : 1;
//     $txNo  = 'TXN-' . $year . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);

//     $sql = "INSERT INTO tbl_user_history (transaction_no, asset_tag, type, empid, notes, status, changed_at)
//             VALUES ('$txNo','$tag','$type','$empid','$notes','Pending',NOW())";
//     if (!mysqli_query($conn, $sql)) {
//         jsonResponse(['status_code' => 500, 'error' => mysqli_error($conn)], 500);
//     }
//     jsonResponse(['status_code' => 201, 'status_msg' => 'Transaction created.', 'transaction' => ['transaction_no' => $txNo]], 201);
// }

// // ── LOGOUT ────────────────────────────────────────────────
// function handleLogout() {
//     $_SESSION = [];
//     if (ini_get('session.use_cookies')) {
//         $p = session_get_cookie_params();
//         setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
//     }
//     session_destroy();
//     jsonResponse(['status_code' => 200, 'status_msg' => 'Logged out.'], 200);
// }

// // ── WHOAMI ─────────────────────────────────────────────────
// function handleWhoami() {
//     if (!empty($_SESSION['user'])) {
//         jsonResponse(['status_code' => 200, 'data' => $_SESSION['user']], 200);
//     } else {
//         jsonResponse(['status_code' => 401, 'status_msg' => 'Not logged in.'], 401);
//     }
// }

// function jsonResponse($data, $code = 200) { http_response_code($code); echo json_encode($data); exit; }
// ?>