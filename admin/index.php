<?php require_once __DIR__ . '/../server/auth.php'; $user = require_login(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Admin - Hospital</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body class="bg-light">
	<?php include __DIR__ . '/template/header_nav.php'; ?>
	<div class="container py-5">
		<div class="text-center mb-4">
			<h1 class="h4">Admin Area</h1>
			<p class="text-secondary">Manage admissions and updates.</p>
			<div class="small mb-2">Signed in as: <strong><?php echo htmlspecialchars($user['name']); ?></strong> (<?php echo htmlspecialchars($user['role']); ?>)</div>
			<div class="d-flex justify-content-center gap-2">
				<a class="btn btn-primary" href="/hospital/admin/patients/">Open Admissions</a>
				<a class="btn btn-outline-danger" href="/hospital/admin/logout.php">Logout</a>
				<a class="btn btn-outline-primary" href="/hospital/">Back to Home</a>
			</div>
		</div>
	</div>
	<?php include __DIR__ . '/template/footer.php'; ?>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>


