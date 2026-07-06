<?php

require 'includes/auth.php';
require 'config/database.php';

$data = getUsers();

$data[$_POST['id']] = [
  'name' => $_POST['name'],
  'email' => $_POST['email'],
  'role' => $_POST['role']
];

saveUsers($data);

header('Location: dashboard.php');
exit;