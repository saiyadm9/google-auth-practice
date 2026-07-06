<?php

session_start();

require '../includes/auth.php';
require '../vendor/autoload.php';
require '../config/admin_manager.php';

use PragmaRX\Google2FA\Google2FA;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Writer;

$google2fa = new Google2FA();

if (!isset($_SESSION['new_2fa_secret'])) {

  $_SESSION['new_2fa_secret']
    = $google2fa->generateSecretKey();
}

$secret = $_SESSION['new_2fa_secret'];

$qrUrl = $google2fa->getQRCodeUrl(
  'SimpleAdmin',
  'admin@example.com',
  $secret
);

$renderer = new ImageRenderer(
  new RendererStyle(300),
  new SvgImageBackEnd()
);

$writer = new Writer($renderer);

$qr = $writer->writeString($qrUrl);

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $valid = $google2fa->verifyKey(
    $secret,
    $_POST['code']
  );

  if ($valid) {

    $admin = getAdmin();

    $admin['two_factor'] = [
      'enabled' => true,
      'secret' => $secret
    ];

    saveAdmin($admin);

    unset($_SESSION['new_2fa_secret']);

    header('Location: ../profile.php');
    exit;
  }

  $error = 'Invalid code';
}
?>

<?php include '../includes/header.php'; ?>

<div class="card shadow">

  <div class="card-header">
    <h4>Enable Google Authenticator</h4>
  </div>

  <div class="card-body">

    <?= $qr ?>

    <hr>

    <h5>Secret Key</h5>

    <div class="alert alert-secondary">
      <?= $secret ?>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-danger">
        <?= $error ?>
      </div>
    <?php endif; ?>

    <form method="POST">

      <label>
        Enter current authenticator code
      </label>

      <input
        type="text"
        name="code"
        class="form-control mb-3"
        required>

      <button class="btn btn-primary">
        Verify & Enable
      </button>

    </form>

  </div>

</div>

<?php include '../includes/footer.php'; ?>