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
$status = trim($input['status'] ?? '');
$note = trim($input['note'] ?? '');
$staffId = $user ? (int)$user['id'] : null;

$valid = ['Needs Surgery','Under Medication','Referred to Dept','Discharged','Deceased'];
if ($patientId <= 0 || !in_array($status, $valid)) {
	echo json_encode(['success' => false, 'message' => 'Validation failed']);
	exit;
}

// Update patient current status
$stmt = mysqli_prepare($conn, "UPDATE patients SET current_status=? WHERE id=?");
mysqli_stmt_bind_param($stmt, 'si', $status, $patientId);
$ok = mysqli_stmt_execute($stmt);

if (!$ok) {
	echo json_encode(['success' => false, 'message' => 'Update failed']);
	exit;
}

// Insert status history
$hist = mysqli_prepare($conn, "INSERT INTO patient_status_history (patient_id, status, note, changed_by) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($hist, 'issi', $patientId, $status, $note, $staffId);
mysqli_stmt_execute($hist);

echo json_encode(['success' => true]);


