<?php

session_start();

if (isset($_SESSION['admin'])) {
  header('Location: dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $admin = require 'config/admin.php';

  if (
    $_POST['email'] === $admin['email']
    &&
    $_POST['password'] === $admin['password']
  ) {

		if ($admin['two_factor']['enabled']) {
			$_SESSION['pending_admin'] = true;
			header('Location: 2fa/verify.php');
			exit;
		}

    $_SESSION['admin'] = true;

    header('Location: dashboard.php');
    exit;
  }

  $error = 'Invalid credentials';
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login</title>

  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
    rel="stylesheet">

  <link rel="stylesheet" href="style.css">
</head>

<body class="login-page">

	<div class="login-card">

		<h2 class="mb-4 text-center">
			Admin Login
		</h2>

		<?php if ($error): ?>
			<div class="alert alert-danger">
				<?= $error ?>
			</div>
		<?php endif; ?>

		<form method="POST">

			<div class="mb-3">
				<label>Email</label>

				<input
					type="email"
					name="email"
					class="form-control"
					required>
			</div>

			<div class="mb-4">
				<label>Password</label>

				<input
					type="password"
					name="password"
					class="form-control"
					required>
			</div>

			<button class="btn btn-primary w-100">
				Login
			</button>

		</form>

	</div>

</body>
</html>