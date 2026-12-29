<?php require 'config.php'; require_login(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard - Bloom</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <div class="topbar">
      <span>Signed in as <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong></span>
      <a href="signup.php?logout=1" onclick="return confirm('Log out?')">Log out</a>
    </div>

    <h1>Dashboard</h1>

    <div class="grid">
      <a href="todo.php"     class="card">To-Do List</a>
      <a href="goals.php"    class="card">Goals</a>
      <a href="progress.php" class="card">Progress</a>
      <a href="contact.php"  class="card">Contact</a>
    </div>
  </div>
</body>
</html>