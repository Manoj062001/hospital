<?php
require_once __DIR__ . '/../../server/auth.php';
$user = require_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: index.php'); exit; }

$res = mysqli_query($conn, "SELECT * FROM patients WHERE id = " . $id . " LIMIT 1");
$patient = mysqli_fetch_assoc($res);
if (!$patient) { header('Location: index.php'); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$name = trim($_POST['name'] ?? '');
	$age = (int)($_POST['age'] ?? 0);
	$gender = $_POST['gender'] ?? '';
	$origin = trim($_POST['origin'] ?? '');
	$initial = trim($_POST['initial_diagnosis'] ?? '');
	$status = $_POST['current_status'] ?? $patient['current_status'];

	if ($name === '') $errors[] = 'Name is required';
	if ($age <= 0) $errors[] = 'Valid age is required';
	if (!in_array($gender, ['Male','Female','Other'])) $errors[] = 'Gender is invalid';
	if ($origin === '') $errors[] = 'Origin is required';
	if (!in_array($status, ['Needs Surgery','Under Medication','Referred to Dept','Discharged','Deceased'])) $status = $patient['current_status'];

	$picturePath = $patient['profile_picture'];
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
				// Save a photo version for comparison
				$pstmt = mysqli_prepare($conn, "INSERT INTO patient_photos (patient_id, path) VALUES (?, ?)");
				mysqli_stmt_bind_param($pstmt, 'is', $id, $picturePath);
				mysqli_stmt_execute($pstmt);
			}
		}
	}

	if (!$errors) {
		$stmt = mysqli_prepare($conn, "UPDATE patients SET name=?, age=?, gender=?, origin=?, initial_diagnosis=?, current_status=?, profile_picture=? WHERE id=?");
		mysqli_stmt_bind_param($stmt, 'sisssssi', $name, $age, $gender, $origin, $initial, $status, $picturePath, $id);
		if (mysqli_stmt_execute($stmt)) {
			header('Location: view.php?id=' . $id);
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
	<title>Edit Admission - Admin</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php include __DIR__ . '/../template/header_nav.php'; ?>
<div class="container py-4">
	<h1 class="h4 mb-3">Edit Patient</h1>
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
				<input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($patient['name']); ?>" required>
			</div>
			<div class="col-md-3">
				<label class="form-label">Age</label>
				<input type="number" name="age" class="form-control" value="<?php echo (int)$patient['age']; ?>" min="0" required>
			</div>
			<div class="col-md-3">
				<label class="form-label">Gender</label>
				<select name="gender" class="form-select" required>
					<?php foreach (['Male','Female','Other'] as $g): $sel = $patient['gender']===$g?'selected':''; ?>
						<option <?php echo $sel; ?>><?php echo $g; ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-6">
				<label class="form-label">Origin</label>
				<input type="text" name="origin" class="form-control" value="<?php echo htmlspecialchars($patient['origin']); ?>" required>
			</div>
			<div class="col-md-6">
				<label class="form-label">Profile Picture</label>
				<input type="file" name="profile_picture" accept="image/*" class="form-control">
				<?php if ($patient['profile_picture']): ?>
					<div class="form-text">Current: <?php echo htmlspecialchars($patient['profile_picture']); ?></div>
				<?php endif; ?>
			</div>
			<div class="col-12">
				<label class="form-label">Initial Diagnosis</label>
				<textarea name="initial_diagnosis" class="form-control" rows="3"><?php echo htmlspecialchars($patient['initial_diagnosis']); ?></textarea>
			</div>
			<div class="col-md-6">
				<label class="form-label">Current Status</label>
				<select name="current_status" class="form-select">
					<?php $statuses = ['Under Medication','Needs Surgery','Referred to Dept','Discharged','Deceased'];
					foreach ($statuses as $s): $sel = $patient['current_status']===$s?'selected':''; ?>
						<option <?php echo $sel; ?>><?php echo $s; ?></option>
					<?php endforeach; ?>
				</select>
			</div>
		</div>
		<div class="mt-3 d-flex gap-2">
			<button class="btn btn-primary">Save Changes</button>
			<a href="view.php?id=<?php echo (int)$id; ?>" class="btn btn-outline-secondary">Cancel</a>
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


