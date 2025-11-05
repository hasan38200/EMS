<?php
require_once './includes/functions.php';
require_login();
require_once './config/db.php';
if (!is_admin()) { header('Location: billing.php'); exit; }
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) { header('Location: billing.php'); exit; }
$id = (int)$_GET['id'];
$stmt = mysqli_prepare($conn, "DELETE FROM bills WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
header('Location: billing.php');
exit;
