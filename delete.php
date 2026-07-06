<?php

require 'includes/auth.php';
require 'config/database.php';

$data = getUsers();

unset($data[$_GET['id']]);

saveUsers($data);

header('Location: dashboard.php');
exit;