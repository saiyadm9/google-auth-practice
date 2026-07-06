<?php

require 'includes/auth.php';

require 'config/database.php';
$data = getUsers();

include 'includes/header.php';
?>

<div class="card shadow border-0">

  <div class="card-header bg-white">

    <div class="d-flex justify-content-between">

      <h4>Users</h4>

      <a href="add.php"
         class="btn btn-success">
        Add User
      </a>

    </div>

  </div>

  <div class="card-body">

    <table class="table table-hover">

      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Role</th>
          <th width="200">
            Action
          </th>
        </tr>
      </thead>

      <tbody>

      <?php foreach ($data as $id => $row): ?>

        <tr>

          <td><?= $id ?></td>

          <td><?= $row['name'] ?></td>

          <td><?= $row['email'] ?></td>

          <td>
            <span class="badge bg-primary">
              <?= $row['role'] ?>
            </span>
          </td>

          <td>

            <a href="edit.php?id=<?= $id ?>"
               class="btn btn-warning btn-sm">
              Edit
            </a>

            <a href="delete.php?id=<?= $id ?>"
               class="btn btn-danger btn-sm">
              Delete
            </a>

          </td>

        </tr>

      <?php endforeach; ?>

      </tbody>

    </table>

  </div>

</div>

<?php include 'includes/footer.php'; ?>