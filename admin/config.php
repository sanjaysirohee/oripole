<?php
session_start();
require_once __DIR__ . '/../form/config.php';

function requireAdminLogin() {
    if (empty($_SESSION['oripole_admin_logged_in'])) {
        header("Location: login.php");
        exit();
    }
}
?>