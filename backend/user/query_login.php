<?php
include '../../services/action_handle.php';

function ldapAndLogin($conn)
{
    session_start();

    if (!isset($_POST['un']) || !isset($_POST['up'])) {
        Response::error([], 'Username or password not provided.');
        return;
    }

    $username = $_POST['un'];
    $password = $_POST['up'];
    $rememberMe = isset($_POST['rememberMe']) && $_POST['rememberMe'] == 1;

    // LDAP server
    $adServer = "CBKHIAD.cbkhi.group.local";
    $ldap = ldap_connect($adServer);

    if (!$ldap) {
        Response::error([], "Cannot connect to LDAP server.");
        return;
    }

    ldap_set_option($ldap, LDAP_OPT_PROTOCOL_VERSION, 3);
    ldap_set_option($ldap, LDAP_OPT_REFERRALS, 0);

    $ldaprdn = $username . '@cbkhi.group.local';
    $bind = @ldap_bind($ldap, $ldaprdn, $password);

    if (!$bind) {
        Response::error([], "Your username or password is incorrect.");
        return;
    }

    // Search in LDAP
    $baseDn = "DC=cbkhi, DC=group, DC=local";
    $filter = "(sAMAccountName=$username)";
    $attributes = ["mail", "sAMAccountName"];
    $search = @ldap_search($ldap, $baseDn, $filter, $attributes);
    $entries = @ldap_get_entries($ldap, $search);

    if ($entries['count'] == 0) {
        Response::error([], "LDAP user not found.");
        return;
    }

    $ldapEmail = $entries[0]["mail"][0] ?? null;

    if (!$ldapEmail) {
        Response::error([], "Email not found in LDAP.");
        return;
    }

    @ldap_close($ldap);

    // Query internal DB
    $emailEscaped = mysqli_real_escape_string($conn, $ldapEmail);
    $sql = "SELECT id, company, empid, fullname, department, position, email, role
            FROM vw_login 
            WHERE email = '$emailEscaped'";

    $result = mysqli_query($conn, $sql);

    if (!$result || mysqli_num_rows($result) == 0) {
        Response::error([], 'User not found or not authorized.');
        return;
    }

    $data = mysqli_fetch_assoc($result);
    $_SESSION['user'] = $data;

    // Remember me logic
    if ($rememberMe) {
        $token = bin2hex(random_bytes(32));
        $hashedToken = hash('sha256', $token);
        $expires = date("Y-m-d H:i:s", time() + (86400 * 30)); // 30 days
        $userId = $data['id'];

        mysqli_query($conn, "INSERT INTO user_tokens (user_id, token_hash, expires_at)
                             VALUES ('$userId', '$hashedToken', '$expires')");

        setcookie("remember_token", $token, time() + (86400 * 30), "/", "", false, true);
    }

    Response::done($data, "Login successful.");
}
