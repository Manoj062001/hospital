<?php
require_once __DIR__ . '/../server/auth.php';
ensure_seed_admin();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$identifier = trim($_POST['identifier'] ?? ''); // email or name
	$password = $_POST['password'] ?? '';
	if ($identifier === '' || $password === '') {
		$error = 'Enter credentials';
	} else {
		$stmt = mysqli_prepare($conn, "SELECT id, name, email, password_hash, role FROM users WHERE email=? OR name=? LIMIT 1");
		mysqli_stmt_bind_param($stmt, 'ss', $identifier, $identifier);
		mysqli_stmt_execute($stmt);
		$res = mysqli_stmt_get_result($stmt);
		$user = $res ? mysqli_fetch_assoc($res) : null;
		if ($user && password_verify($password, $user['password_hash'])) {
			$_SESSION['user_id'] = (int)$user['id'];
			header('Location: /hospital/admin/');
			exit;
		} else {
			$error = 'Invalid credentials';
		}
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Admin Login</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height:100vh;">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-md-5">
				<div class="card shadow-sm">
					<div class="card-body p-4">
						<h1 class="h4 mb-3 text-center">Admin Login</h1>
						<?php if ($error): ?><div class="alert alert-danger py-2"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
						<form method="post">
							<div class="mb-3">
								<label class="form-label">Username / Email</label>
								<input type="text" name="identifier" class="form-control" placeholder="admin" required>
							</div>
							<div class="mb-3">
								<label class="form-label">Password</label>
								<input type="password" name="password" class="form-control" placeholder="admin@123" required>
							</div>
							<button class="btn btn-primary w-100">Login</button>
						</form>
						<div class="text-center mt-3">
							<a href="/hospital/" class="text-decoration-none">&larr; Back to Home</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


