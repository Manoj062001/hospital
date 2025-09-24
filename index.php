<?php
require_once __DIR__ . '/server/dbcon.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Hospital Admissions - Public</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
	<link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
	<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
		<div class="container">
			<a class="navbar-brand fw-bold" href="/hospital/">Hospital</a>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsMain" aria-controls="navbarsMain" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarsMain">
				<ul class="navbar-nav ms-auto mb-2 mb-lg-0">
					<li class="nav-item"><a class="nav-link" href="/hospital/admin/">Admin</a></li>
				</ul>
			</div>
		</div>
	</nav>

	<header class="py-5 bg-light border-bottom">
		<div class="container">
			<div class="row align-items-center g-4">
				<div class="col-lg-8">
					<h1 class="display-6 mb-2">Patient Admissions</h1>
					<p class="text-secondary mb-0">Public view of current patients with their latest status.</p>
				</div>
				<div class="col-lg-4">
					<div class="row text-center g-3">
						<div class="col-4">
							<div class="stat-tile bg-white rounded-3 shadow-sm p-3">
								<div class="small text-secondary">Active</div>
								<div class="h5 mb-0" id="count-active">0</div>
							</div>
						</div>
						<div class="col-4">
							<div class="stat-tile bg-white rounded-3 shadow-sm p-3">
								<div class="small text-secondary">Discharged</div>
								<div class="h5 mb-0" id="count-discharged">0</div>
							</div>
						</div>
						<div class="col-4">
							<div class="stat-tile bg-white rounded-3 shadow-sm p-3">
								<div class="small text-secondary">Deceased</div>
								<div class="h5 mb-0" id="count-deceased">0</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>

	<section class="py-4">
		<div class="container">
			<div class="card shadow-sm mb-4">
				<div class="card-body">
					<form class="row gy-2 gx-3 align-items-end" id="filter-form">
						<div class="col-sm-6 col-lg-4">
							<label for="date" class="form-label">Date of Admission</label>
							<input type="date" class="form-control" id="date" name="date">
						</div>
						<div class="col-sm-6 col-lg-4">
							<label for="status" class="form-label">Current Status</label>
							<select class="form-select" id="status" name="status">
								<option value="">Any</option>
								<option>Needs Surgery</option>
								<option>Under Medication</option>
								<option>Referred to Dept</option>
								<option>Discharged</option>
								<option>Deceased</option>
							</select>
						</div>
						<div class="col-sm-6 col-lg-4">
							<button type="button" class="btn btn-primary w-100" id="apply-filters">Apply Filters</button>
						</div>
					</form>
				</div>
			</div>

			<?php
			$q = "SELECT id, name, age, gender, current_status, COALESCE(profile_picture, '') AS img FROM patients ORDER BY admitted_at DESC";
			$res = mysqli_query($conn, $q);
			?>

			<div class="row g-4" id="patients-grid">
				<?php if ($res && mysqli_num_rows($res) > 0): ?>
					<?php while ($p = mysqli_fetch_assoc($res)): ?>
						<div class="col-12 col-sm-6 col-lg-4">
							<div class="card h-100 shadow-sm">
								<a href="patient.php?id=<?php echo (int)$p['id']; ?>" class="ratio ratio-4x3">
									<?php if (!empty($p['img'])): ?>
										<img src="./<?php echo htmlspecialchars($p['img']); ?>" class="object-fit-cover rounded-top" alt="<?php echo htmlspecialchars($p['name']); ?>">
									<?php else: ?>
										<div class="bg-light rounded-top d-flex align-items-center justify-content-center text-secondary" style="font-size:14px;">No Image</div>
									<?php endif; ?>
								</a>
								<div class="card-body">
									<h5 class="card-title mb-1"><?php echo htmlspecialchars($p['name']); ?></h5>
									<p class="card-text text-secondary mb-2"><?php echo htmlspecialchars($p['gender']); ?> • Age <?php echo (int)$p['age']; ?></p>
									<span class="badge bg-info-subtle text-info-emphasis border border-info-subtle"><?php echo htmlspecialchars($p['current_status']); ?></span>
								</div>
							</div>
						</div>
					<?php endwhile; ?>
				<?php else: ?>
					<div class="col-12 text-center text-secondary py-4">No patients found.</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<footer class="py-4 border-top bg-light">
		<div class="container text-center text-secondary small">
			&copy; <?php echo date('Y'); ?> Hospital Admissions
		</div>
	</footer>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
	<script src="assets/js/app.js"></script>
</body>
</html>


