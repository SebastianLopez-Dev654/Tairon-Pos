<?php
session_start();
if (isset($_SESSION['tairon_user'])) {
    header('Location: app.php?module=dashboard');
    exit;
}
header('Location: login.php');
exit;
