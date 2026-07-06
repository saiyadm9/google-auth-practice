<?php

session_start();

require '../vendor/autoload.php';
require '../config/admin_manager.php';

use PragmaRX\Google2FA\Google2FA;

if (!isset($_SESSION['pending_admin'])) {

  header('../login.php');
  exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $admin = getAdmin();

  $google2fa = new Google2FA();

  $valid = $google2fa->verifyKey(
    $admin['two_factor']['secret'],
    $_POST['code']
  );

  if ($valid) {

    unset($_SESSION['pending_admin']);

    $_SESSION['admin'] = true;

    header('Location: ../dashboard.php');
    exit;
  }

  $error = 'Invalid authentication code';
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Verify 2FA</title>

  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card">

<div class="card-body">

<h3 class="mb-4">
Google Authenticator
</h3>

<?php if($error): ?>

<div class="alert alert-danger">
  <?= $error ?>
</div>

<?php endif; ?>

<form method="POST">

<input
  type="text"
  name="code"
  class="form-control mb-3"
  placeholder="123456"
  required>

<button class="btn btn-primary w-100">
  Verify
</button>

</form>

</div>
</div>
</div>
</div>
</div>

</body>
</html>