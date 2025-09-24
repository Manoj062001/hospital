<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../auth.php';
$user = get_current_user_record();

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
	echo json_encode(['success' => false, 'message' => 'Invalid JSON']);
	exit;
}

$patientId = (int)($input['patient_id'] ?? 0);
$comment = trim($input['comment'] ?? '');
$staffId = $user ? (int)$user['id'] : null;

if ($patientId <= 0 || $comment === '') {
	echo json_encode(['success' => false, 'message' => 'Validation failed']);
	exit;
}

$stmt = mysqli_prepare($conn, "INSERT INTO patient_comments (patient_id, comment, created_by) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, 'isi', $patientId, $comment, $staffId);
$ok = mysqli_stmt_execute($stmt);

if (!$ok) {
	echo json_encode(['success' => false, 'message' => 'Create failed']);
	exit;
}

echo json_encode(['success' => true]);


