<?php
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

require_once __DIR__ . '/dbcon.php';

function get_current_user_record() {
	if (!isset($_SESSION['user_id'])) return null;
	global $conn;
	$uid = (int)$_SESSION['user_id'];
	$res = mysqli_query($conn, "SELECT id, name, email, role FROM users WHERE id = " . $uid . " LIMIT 1");
	return $res ? mysqli_fetch_assoc($res) : null;
}

function require_login($role = null) {
	$user = get_current_user_record();
	if (!$user) {
		header('Location: /hospital/admin/login.php');
		exit;
	}
	if ($role && $user['role'] !== $role) {
		header('HTTP/1.1 403 Forbidden');
		echo 'Forbidden';
		exit;
	}
	return $user;
}

function ensure_seed_admin() {
	global $conn;
	$emailOrName = 'admin';
	$check = mysqli_prepare($conn, "SELECT id FROM users WHERE email=? OR name=? LIMIT 1");
	mysqli_stmt_bind_param($check, 'ss', $emailOrName, $emailOrName);
	mysqli_stmt_execute($check);
	$r = mysqli_stmt_get_result($check);
	if ($r && mysqli_num_rows($r) > 0) return;
	$hash = password_hash('admin@123', PASSWORD_DEFAULT);
	$ins = mysqli_prepare($conn, "INSERT INTO users (name, email, password_hash, role) VALUES ('admin', 'admin', ?, 'admin')");
	mysqli_stmt_bind_param($ins, 's', $hash);
	mysqli_stmt_execute($ins);
}


