<?php
require_once __DIR__ . '/../../server/auth.php';
$user = require_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: index.php'); exit; }

$res = mysqli_query($conn, "SELECT * FROM patients WHERE id = " . $id . " LIMIT 1");
$patient = mysqli_fetch_assoc($res);
if (!$patient) { header('Location: index.php'); exit; }

// Status history
$histRes = mysqli_query($conn, "SELECT h.*, u.name AS staff_name FROM patient_status_history h LEFT JOIN users u ON u.id = h.changed_by WHERE patient_id = " . $id . " ORDER BY changed_at DESC");

// Comments
$cmtRes = mysqli_query($conn, "SELECT c.*, u.name AS staff_name FROM patient_comments c LEFT JOIN users u ON u.id = c.created_by WHERE patient_id = " . $id . " ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Patient #<?php echo (int)$patient['id']; ?> - Admin</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php include __DIR__ . '/../partials/header_nav.php'; ?>
<div class="container py-4">
	<div class="d-flex justify-content-between align-items-center mb-3">
		<h1 class="h4 mb-0"><?php echo htmlspecialchars($patient['name']); ?></h1>
		<div class="d-flex gap-2">
			<a class="btn btn-outline-secondary" href="edit.php?id=<?php echo (int)$patient['id']; ?>">Edit</a>
			<a class="btn btn-outline-danger" href="delete.php?id=<?php echo (int)$patient['id']; ?>" onclick="return confirm('Delete this patient?');">Delete</a>
		</div>
	</div>

	<div class="row g-4">
		<div class="col-lg-4">
			<div class="card shadow-sm">
				<?php if ($patient['profile_picture']): ?>
					<img src="/<?php echo htmlspecialchars($patient['profile_picture']); ?>" class="card-img-top" alt="Profile">
				<?php else: ?>
					<div class="ratio ratio-4x3 bg-light d-flex align-items-center justify-content-center text-secondary">No Image</div>
				<?php endif; ?>
				<div class="card-body">
					<div class="mb-2"><span class="text-secondary">Gender:</span> <?php echo htmlspecialchars($patient['gender']); ?></div>
					<div class="mb-2"><span class="text-secondary">Age:</span> <?php echo (int)$patient['age']; ?></div>
					<div class="mb-2"><span class="text-secondary">Origin:</span> <?php echo htmlspecialchars($patient['origin']); ?></div>
					<div class="mb-2"><span class="text-secondary">Admitted:</span> <?php echo htmlspecialchars(date('d M Y, h:i A', strtotime($patient['admitted_at']))); ?></div>
					<div class="mb-2"><span class="text-secondary">Current Status:</span> <span class="badge bg-secondary"><?php echo htmlspecialchars($patient['current_status']); ?></span></div>
				</div>
			</div>
		</div>
		<div class="col-lg-8">
			<div class="card shadow-sm mb-4">
				<div class="card-header d-flex justify-content-between align-items-center">
					<strong>Status Updates</strong>
					<div>
						<select id="status-select" class="form-select form-select-sm d-inline-block" style="width:auto;">
							<?php foreach (['Needs Surgery','Under Medication','Referred to Dept','Discharged','Deceased'] as $s): ?>
								<option><?php echo $s; ?></option>
							<?php endforeach; ?>
						</select>
						<input type="text" id="status-note" class="form-control form-control-sm d-inline-block" style="width:220px;" placeholder="Note (optional)">
						<button class="btn btn-sm btn-primary" id="btn-update-status">Update</button>
					</div>
				</div>
				<ul class="list-group list-group-flush" id="status-list">
					<?php if ($histRes && mysqli_num_rows($histRes) > 0): ?>
						<?php while ($h = mysqli_fetch_assoc($histRes)): ?>
							<li class="list-group-item">
								<div class="small text-secondary"><?php echo htmlspecialchars(date('d M Y, h:i A', strtotime($h['changed_at']))); ?></div>
								<div><span class="badge bg-info"><?php echo htmlspecialchars($h['status']); ?></span> <?php if ($h['note']) echo ' - ' . htmlspecialchars($h['note']); ?></div>
								<div class="small text-secondary">By: <?php echo htmlspecialchars($h['staff_name'] ?: 'N/A'); ?></div>
							</li>
						<?php endwhile; ?>
					<?php else: ?>
						<li class="list-group-item text-secondary">No updates yet.</li>
					<?php endif; ?>
				</ul>
			</div>

			<div class="card shadow-sm">
				<div class="card-header"><strong>Comments</strong></div>
				<div class="card-body">
					<div class="mb-3 d-flex gap-2">
						<input type="text" id="comment-input" class="form-control" placeholder="Add a comment...">
						<button class="btn btn-primary" id="btn-add-comment">Add</button>
					</div>
					<ul class="list-group" id="comments-list">
						<?php if ($cmtRes && mysqli_num_rows($cmtRes) > 0): ?>
							<?php while ($c = mysqli_fetch_assoc($cmtRes)): ?>
								<li class="list-group-item">
									<div class="small text-secondary"><?php echo htmlspecialchars(date('d M Y, h:i A', strtotime($c['created_at']))); ?></div>
									<div><?php echo nl2br(htmlspecialchars($c['comment'])); ?></div>
									<div class="small text-secondary">By: <?php echo htmlspecialchars($c['staff_name'] ?: 'N/A'); ?></div>
								</li>
							<?php endwhile; ?>
						<?php else: ?>
							<li class="list-group-item text-secondary">No comments yet.</li>
						<?php endif; ?>
					</ul>
				</div>
			</div>
		</div>
	</div>

	<div class="mt-3">
		<a href="index.php" class="text-decoration-none">&larr; Back to Admissions</a>
	</div>
</div>
<?php include __DIR__ . '/../template/footer.php'; ?>

<script>
const patientId = <?php echo (int)$patient['id']; ?>;
document.getElementById('btn-update-status').addEventListener('click', async () => {
	const status = document.getElementById('status-select').value;
	const note = document.getElementById('status-note').value.trim();
	const res = await fetch('../../server/api/status_update.php', {
		method: 'POST',
		headers: { 'Content-Type': 'application/json' },
		body: JSON.stringify({ patient_id: patientId, status, note, staff_id: 1 }) // TODO use session user id
	});
	const data = await res.json();
	if (data.success) { location.reload(); } else { alert(data.message || 'Failed'); }
});

document.getElementById('btn-add-comment').addEventListener('click', async () => {
	const input = document.getElementById('comment-input');
	const comment = input.value.trim();
	if (!comment) return;
	const res = await fetch('../../server/api/add_comment.php', {
		method: 'POST',
		headers: { 'Content-Type': 'application/json' },
		body: JSON.stringify({ patient_id: patientId, comment, staff_id: 1 }) // TODO use session user id
	});
	const data = await res.json();
	if (data.success) { location.reload(); } else { alert(data.message || 'Failed'); }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


