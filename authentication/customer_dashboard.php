<?php
session_start();

if (!isset($_SESSION['customer_id'])) {
    header('Location: customer_login.php');
    exit();
}

header('Location: ../dashboard/customer_dashboard.php');
exit();
