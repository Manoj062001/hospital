<?php
require_once __DIR__ . '/../../server/auth.php';
$user = get_current_user_record();
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-3">
	<div class="container">
		<a class="navbar-brand fw-bold" href="/hospital/admin/">Admin Panel</a>
		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav" aria-controls="adminNav" aria-expanded="false" aria-label="Toggle navigation">
			<span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse" id="adminNav">
			<ul class="navbar-nav ms-auto">
			<li class="nav-item"><a class="nav-link" href="/hospital/admin/">Dashboard</a></li>
			<li class="nav-item"><a class="nav-link" href="/hospital/admin/patients/">Admissions</a></li>
				<?php if ($user): ?>
					<li class="nav-item"><a class="btn btn-sm btn-outline-light" href="/hospital/admin/logout.php">Logout</a></li>
				<?php else: ?>
					<li class="nav-item"><a class="btn btn-sm btn-outline-light" href="/hospital/admin/login.php">Login</a></li>
				<?php endif; ?>
			</ul>
		</div>
	</div>
</nav>


