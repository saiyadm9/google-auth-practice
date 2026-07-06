<?php

require '../includes/auth.php';
require '../config/admin_manager.php';

$admin = getAdmin();

$admin['two_factor'] = [
  'enabled' => false,
  'secret' => null
];

saveAdmin($admin);

header('Location: ../profile.php');
exit;