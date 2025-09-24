<?php
require_once __DIR__ . '/../../server/auth.php';
$user = require_login('admin');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
	$stmt = mysqli_prepare($conn, "DELETE FROM patients WHERE id = ?");
	mysqli_stmt_bind_param($stmt, 'i', $id);
	mysqli_stmt_execute($stmt);
}
header('Location: index.php');
exit;


