<?php
// ?? Check login via localStorage BEFORE rendering page
echo '
<script>
  if (!localStorage.getItem("userData")) {
    window.location.href = "/ITAMS/pages/user/login.php";
  }
</script>
';

require_once 'includes/header.php';
require_once 'includes/navbar.php';
require_once 'includes/sidebar.php';
require_once 'includes/body.php';
require_once 'includes/footer.php';
?>