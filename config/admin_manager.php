<?php

function getAdmin()
{
  return require __DIR__ . '/admin.php';
}

function saveAdmin($admin)
{
  $content =
    "<?php\n\nreturn "
    . var_export($admin, true)
    . ";\n";

  file_put_contents(
    __DIR__ . '/admin.php',
    $content,
    LOCK_EX
  );
}