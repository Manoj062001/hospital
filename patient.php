<?php
require_once __DIR__ . '/server/dbcon.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: /hospital/'); exit; }

$res = mysqli_query($conn, "SELECT * FROM patients WHERE id = " . $id . " LIMIT 1");
$p = mysqli_fetch_assoc($res);
if (!$p) { header('Location: /hospital/'); exit; }

$photosRes = mysqli_query($conn, "SELECT * FROM patient_photos WHERE patient_id = " . $id . " ORDER BY created_at ASC");
$photos = [];
if ($photosRes) { while ($row = mysqli_fetch_assoc($photosRes)) { $photos[] = $row; } }

$histRes = mysqli_query($conn, "SELECT h.*, u.name AS staff_name FROM patient_status_history h LEFT JOIN users u ON u.id = h.changed_by WHERE patient_id = " . $id . " ORDER BY changed_at DESC");
$cmtRes = mysqli_query($conn, "SELECT c.*, u.name AS staff_name FROM patient_comments c LEFT JOIN users u ON u.id = c.created_by WHERE patient_id = " . $id . " ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo htmlspecialchars($p['name']); ?> - Patient Profile</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
	<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
		<div class="container">
			<a class="navbar-brand fw-bold" href="/hospital/">Hospital</a>
		</div>
	</nav>

	<div class="container py-4">
		<div class="d-flex justify-content-between align-items-center mb-3">
			<h1 class="h4 mb-0"><?php echo htmlspecialchars($p['name']); ?></h1>
			<span class="badge bg-info-subtle text-info-emphasis border border-info-subtle"><?php echo htmlspecialchars($p['current_status']); ?></span>
		</div>

		<div class="row g-4">
			<div class="col-lg-4">
				<div class="card shadow-sm">
					<div class="card-body">
						<div class="mb-2"><span class="text-secondary">Gender:</span> <?php echo htmlspecialchars($p['gender']); ?></div>
						<div class="mb-2"><span class="text-secondary">Age:</span> <?php echo (int)$p['age']; ?></div>
						<div class="mb-2"><span class="text-secondary">Origin:</span> <?php echo htmlspecialchars($p['origin']); ?></div>
						<div class="mb-2"><span class="text-secondary">Admitted:</span> <?php echo htmlspecialchars(date('d M Y, h:i A', strtotime($p['admitted_at']))); ?></div>
					</div>
				</div>
			</div>
			<div class="col-lg-8">
				<div class="card shadow-sm mb-4">
					<div class="card-header"><strong>Photo Comparison</strong></div>
					<div class="card-body">
						<div class="row g-3">
							<div class="col-md-6">
								<div class="small text-secondary mb-1">First Uploaded</div>
								<?php if (!empty($photos)): ?>
									<div class="ratio ratio-4x3"><img src="./<?php echo htmlspecialchars($photos[0]['path']); ?>" class="object-fit-cover rounded"></div>
								<?php else: ?>
									<div class="ratio ratio-4x3 bg-light d-flex align-items-center justify-content-center text-secondary">No Image</div>
								<?php endif; ?>
							</div>
							<div class="col-md-6">
								<div class="small text-secondary mb-1">Latest Uploaded</div>
								<?php if (count($photos) > 0): $last = $photos[count($photos)-1]; ?>
									<div class="ratio ratio-4x3"><img src="./<?php echo htmlspecialchars($last['path']); ?>" class="object-fit-cover rounded"></div>
								<?php else: ?>
									<div class="ratio ratio-4x3 bg-light d-flex align-items-center justify-content-center text-secondary">No Image</div>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>

				<div class="card shadow-sm mb-4">
					<div class="card-header"><strong>Status Timeline</strong></div>
					<ul class="list-group list-group-flush">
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
					<div class="card-header"><strong>Comments Timeline</strong></div>
					<ul class="list-group list-group-flush">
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

		<div class="mt-3">
			<a href="/hospital/" class="text-decoration-none">&larr; Back to Public Home</a>
		</div>
	</div>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


