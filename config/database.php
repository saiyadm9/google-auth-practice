<?php

function getUsers()
{
  return require __DIR__ . '/data.php';
}

function saveUsers($users)
{
  $content =
    "<?php\n\nreturn "
    . var_export($users, true)
    . ";\n";

  file_put_contents(
    __DIR__ . '/data.php',
    $content
  );
}