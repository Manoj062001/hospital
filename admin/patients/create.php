<?php
require_once __DIR__ . '/../../server/auth.php';
$user = require_login();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$name = trim($_POST['name'] ?? '');
	$age = (int)($_POST['age'] ?? 0);
	$gender = $_POST['gender'] ?? '';
	$origin = trim($_POST['origin'] ?? '');
	$initial = trim($_POST['initial_diagnosis'] ?? '');
	$status = $_POST['current_status'] ?? 'Under Medication';
	$staffId = isset($_POST['staff_id']) ? (int)$_POST['staff_id'] : null; // placeholder until auth

	// Validate staff id against users table; set to NULL if invalid/missing to satisfy FK
	if (!$staffId) {
		$staffId = null;
	} else {
		$chk = mysqli_prepare($conn, "SELECT id FROM users WHERE id=? LIMIT 1");
		mysqli_stmt_bind_param($chk, 'i', $staffId);
		mysqli_stmt_execute($chk);
		$r = mysqli_stmt_get_result($chk);
		if (!$r || mysqli_num_rows($r) === 0) {
			$staffId = null;
		}
	}

	if ($name === '') $errors[] = 'Name is required';
	if ($age <= 0) $errors[] = 'Valid age is required';
	if (!in_array($gender, ['Male','Female','Other'])) $errors[] = 'Gender is invalid';
	if ($origin === '') $errors[] = 'Origin is required';
	if (!in_array($status, ['Needs Surgery','Under Medication','Referred to Dept','Discharged','Deceased'])) $status = 'Under Medication';

	$picturePath = null;
	if (!empty($_FILES['profile_picture']['name'])) {
		$dir = __DIR__ . '/../../assets/img/uploads/';
		if (!is_dir($dir)) { mkdir($dir, 0777, true); }
		$ext = strtolower(pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION));
		$allowed = ['jpg','jpeg','png','gif'];
		if (!in_array($ext, $allowed)) {
			$errors[] = 'Invalid image type';
		} else {
			$fname = 'p_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
			$target = $dir . $fname;
			if (!move_uploaded_file($_FILES['profile_picture']['tmp_name'], $target)) {
				$errors[] = 'Failed to upload image';
			} else {
				$picturePath = 'assets/img/uploads/' . $fname;
			}
		}
	}

	if (!$errors) {
		if ($staffId === null) {
			$stmt = mysqli_prepare($conn, "INSERT INTO patients (name, age, gender, origin, initial_diagnosis, current_status, profile_picture, admitted_by) VALUES (?, ?, ?, ?, ?, ?, ?, NULL)");
			mysqli_stmt_bind_param($stmt, 'sisssss', $name, $age, $gender, $origin, $initial, $status, $picturePath);
		} else {
			$stmt = mysqli_prepare($conn, "INSERT INTO patients (name, age, gender, origin, initial_diagnosis, current_status, profile_picture, admitted_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
			mysqli_stmt_bind_param($stmt, 'sisssssi', $name, $age, $gender, $origin, $initial, $status, $picturePath, $staffId);
		}
		if (mysqli_stmt_execute($stmt)) {
			$patientId = mysqli_insert_id($conn);
			// Save photo version if uploaded
			if ($picturePath) {
				$pstmt = mysqli_prepare($conn, "INSERT INTO patient_photos (patient_id, path) VALUES (?, ?)");
				mysqli_stmt_bind_param($pstmt, 'is', $patientId, $picturePath);
				mysqli_stmt_execute($pstmt);
			}
			// Initial status history
			$hist = mysqli_prepare($conn, "INSERT INTO patient_status_history (patient_id, status, note, changed_by) VALUES (?, ?, ?, ?)");
			$note = 'Initial status on admission';
			mysqli_stmt_bind_param($hist, 'issi', $patientId, $status, $note, $staffId);
			mysqli_stmt_execute($hist);
			header('Location: view.php?id=' . $patientId);
			exit;
		} else {
			$errors[] = 'Database error: ' . mysqli_error($conn);
		}
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>New Admission - Admin</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php include __DIR__ . '/../template/header_nav.php'; ?>
<div class="container py-4">
	<h1 class="h4 mb-3">New Patient Admission</h1>
	<?php if (!empty($errors)): ?>
		<div class="alert alert-danger">
			<ul class="mb-0">
				<?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>
	<form method="post" enctype="multipart/form-data" class="card shadow-sm p-3">
		<div class="row g-3">
			<div class="col-md-6">
				<label class="form-label">Patient Name</label>
				<input type="text" name="name" class="form-control" required>
			</div>
			<div class="col-md-3">
				<label class="form-label">Age</label>
				<input type="number" name="age" class="form-control" min="0" required>
			</div>
			<div class="col-md-3">
				<label class="form-label">Gender</label>
				<select name="gender" class="form-select" required>
					<option>Male</option>
					<option>Female</option>
					<option>Other</option>
				</select>
			</div>
			<div class="col-md-6">
				<label class="form-label">Origin</label>
				<input type="text" name="origin" class="form-control" required>
			</div>
			<div class="col-md-6">
				<label class="form-label">Profile Picture</label>
				<input type="file" name="profile_picture" accept="image/*" class="form-control">
			</div>
			<div class="col-12">
				<label class="form-label">Initial Diagnosis</label>
				<textarea name="initial_diagnosis" class="form-control" rows="3"></textarea>
			</div>
			<div class="col-md-6">
				<label class="form-label">Current Status</label>
				<select name="current_status" class="form-select">
					<option>Under Medication</option>
					<option>Needs Surgery</option>
					<option>Referred to Dept</option>
					<option>Discharged</option>
					<option>Deceased</option>
				</select>
			</div>
			<div class="col-md-6">
				<label class="form-label">Staff ID (temporary)</label>
				<input type="number" name="staff_id" class="form-control" placeholder="Your staff ID">
			</div>
		</div>
		<div class="mt-3 d-flex gap-2">
			<button class="btn btn-primary">Create Admission</button>
			<a href="index.php" class="btn btn-outline-secondary">Cancel</a>
		</div>
	</form>
	<div class="mt-3">
		<a href="index.php" class="text-decoration-none">&larr; Back to Admissions</a>
	</div>
</div>
<?php include __DIR__ . '/../template/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


