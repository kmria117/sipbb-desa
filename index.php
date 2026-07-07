<?php
session_start();
// Pengalihan otomatis sesuai status session login
if (isset($_SESSION['login'])) {
    header("Location: pages/dashboard.php");
} else {
    header("Location: login.php");
}
exit;
?>