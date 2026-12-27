<?php
session_start();
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

switch ($_SESSION['role']) {
    case 'superadmin':
        header("Location: admin/index.php"); break;
    case 'admin':
        header("Location: admin_simple/dashboard.php"); break;
    case 'agriculteur':
        header("Location: agriculteur/dashboard.php"); break;
    case 'inspecteur':
        header("Location: inspecteur/dashboard.php"); break;
}
exit();
?>
