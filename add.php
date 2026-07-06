<?php

require 'includes/auth.php';
require 'config/database.php';

$data = getUsers();

$id = max(array_keys($data)) + 1;

$data[$id] = [
  'name' => '',
  'email' => '',
  'role' => ''
];

saveUsers($data);

header("Location: edit.php?id=$id");