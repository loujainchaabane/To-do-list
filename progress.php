<?php
require 'config.php';
require_login();
$stats = json_decode(run_py('progress', [$_SESSION['user_id']]), true)
    ?: ['total' => 0, 'done' => 0, 'percent' => 0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Progress - Bloom</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <div class="topbar"><a href="dashboard.php">&larr; Dashboard</a><strong>Progress</strong></div>

    <div class="stat"><?= (int)$stats['percent'] ?>%</div>
    <div class="bar"><div class="bar-fill" style="width: <?= (int)$stats['percent'] ?>%;"></div></div>
    <p class="center"><?= (int)$stats['done'] ?> of <?= (int)$stats['total'] ?> tasks completed</p>
  </div>
</body>
</html>
