<?php
require_once __DIR__ . '/../../server/auth.php';
$user = require_login();

// Filters
$status = isset($_GET['status']) ? trim($_GET['status']) : '';
$date = isset($_GET['date']) ? trim($_GET['date']) : '';

$where = [];
$params = [];
if ($status !== '') {
	$where[] = "current_status = ?";
	$params[] = $status;
}
if ($date !== '') {
	$where[] = "DATE(admitted_at) = ?";
	$params[] = $date;
}

$sql = "SELECT id, name, age, gender, origin, current_status, admitted_at FROM patients";
if (!empty($where)) {
	$sql .= " WHERE " . implode(' AND ', $where);
}
$sql .= " ORDER BY admitted_at DESC";

$stmt = null;
if (!empty($params)) {
	$types = str_repeat('s', count($params));
	$stmt = mysqli_prepare($conn, $sql);
	mysqli_stmt_bind_param($stmt, $types, ...$params);
	mysqli_stmt_execute($stmt);
	$result = mysqli_stmt_get_result($stmt);
} else {
	$result = mysqli_query($conn, $sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Patients - Admin</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php include __DIR__ . '/../template/header_nav.php'; ?>
<div class="container py-4">
	<div class="d-flex justify-content-between align-items-center mb-3">
		<h1 class="h4 mb-0">Admissions</h1>
		<a href="create.php" class="btn btn-primary">New Admission</a>
	</div>

	<div class="card shadow-sm mb-3">
		<div class="card-body">
			<form class="row gy-2 gx-2 align-items-end">
				<div class="col-sm-4">
					<label class="form-label">Date of Admission</label>
					<input type="date" name="date" value="<?php echo htmlspecialchars($date); ?>" class="form-control">
				</div>
				<div class="col-sm-4">
					<label class="form-label">Status</label>
					<select name="status" class="form-select">
						<option value="">Any</option>
						<?php
						$statuses = ['Needs Surgery','Under Medication','Referred to Dept','Discharged','Deceased'];
						foreach ($statuses as $s) {
							$sel = $status === $s ? 'selected' : '';
							echo "<option $sel>" . htmlspecialchars($s) . "</option>";
						}
						?>
					</select>
				</div>
				<div class="col-sm-4">
					<button class="btn btn-outline-primary w-100">Apply</button>
				</div>
			</form>
		</div>
	</div>

	<div class="card shadow-sm">
		<div class="table-responsive">
			<table class="table table-striped table-hover mb-0 align-middle">
				<thead class="table-light">
					<tr>
						<th>#</th>
						<th>Name</th>
						<th>Age</th>
						<th>Gender</th>
						<th>Origin</th>
						<th>Status</th>
						<th>Admitted</th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if ($result && mysqli_num_rows($result) > 0): ?>
						<?php while ($row = mysqli_fetch_assoc($result)): ?>
							<tr>
								<td><?php echo (int)$row['id']; ?></td>
								<td><a href="view.php?id=<?php echo (int)$row['id']; ?>" class="text-decoration-none"><?php echo htmlspecialchars($row['name']); ?></a></td>
								<td><?php echo (int)$row['age']; ?></td>
								<td><?php echo htmlspecialchars($row['gender']); ?></td>
								<td><?php echo htmlspecialchars($row['origin']); ?></td>
								<td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['current_status']); ?></span></td>
								<td><?php echo htmlspecialchars(date('d M Y, h:i A', strtotime($row['admitted_at']))); ?></td>
								<td class="text-end">
									<a href="edit.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
									<a href="delete.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this patient?');">Delete</a>
								</td>
							</tr>
						<?php endwhile; ?>
					<?php else: ?>
						<tr><td colspan="8" class="text-center text-secondary py-4">No admissions found.</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>

	<div class="mt-3">
		<a href="/hospital/" class="text-decoration-none">&larr; Back to Public Home</a>
	</div>
</div>
<?php include __DIR__ . '/../template/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


