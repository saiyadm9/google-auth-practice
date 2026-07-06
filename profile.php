<?php

require 'includes/auth.php';
require 'config/admin_manager.php';

$admin = getAdmin();

include 'includes/header.php';
?>

<div class="card shadow">

  <div class="card-header">
    <h4>Admin Profile</h4>
  </div>

  <div class="card-body">

    <p>
      <strong>Email:</strong>
      <?= $admin['email'] ?>
    </p>

    <p>
      <strong>Two Factor:</strong>

      <?php if ($admin['two_factor']['enabled']): ?>

        <span class="badge bg-success">
          Enabled
        </span>

      <?php else: ?>

        <span class="badge bg-danger">
          Disabled
        </span>

      <?php endif; ?>
    </p>

    <?php if (!$admin['two_factor']['enabled']): ?>

      <a
        href="2fa/setup.php"
        class="btn btn-primary">
        Enable 2FA
      </a>

    <?php else: ?>

      <a
        href="2fa/disable.php"
        class="btn btn-danger">
        Disable 2FA
      </a>

    <?php endif; ?>

  </div>

</div>

<?php include 'includes/footer.php'; ?>