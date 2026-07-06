<?php

require 'includes/auth.php';
require 'config/database.php';

$data = getUsers();

$id = $_GET['id'];

$user = $data[$id];

include 'includes/header.php';
?>

<div class="card shadow">

<div class="card-body">

<form action="save.php" method="POST">

<input
  type="hidden"
  name="id"
  value="<?= $id ?>">

<div class="mb-3">

<label>Name</label>

<input
  class="form-control"
  name="name"
  value="<?= $user['name'] ?>">

</div>

<div class="mb-3">

<label>Email</label>

<input
  class="form-control"
  name="email"
  value="<?= $user['email'] ?>">

</div>

<div class="mb-3">

<label>Role</label>

<input
  class="form-control"
  name="role"
  value="<?= $user['role'] ?>">

</div>

<button class="btn btn-primary">
  Save
</button>

</form>

</div>
</div>

<?php include 'includes/footer.php'; ?>