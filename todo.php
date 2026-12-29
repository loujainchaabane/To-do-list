<?php
require 'config.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add']) && trim($_POST['text']) !== '') {
        run_py('task_add',    [$_SESSION['user_id'], trim($_POST['text'])]);
    } elseif (isset($_POST['toggle'])) {
        run_py('task_toggle', [$_SESSION['user_id'], (int)$_POST['toggle']]);
    } elseif (isset($_POST['delete'])) {
        run_py('task_delete', [$_SESSION['user_id'], (int)$_POST['delete']]);
    }
    header('Location: todo.php'); exit;
}

$tasks = json_decode(run_py('task_list', [$_SESSION['user_id']]), true) ?: [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>To-Do List - Bloom</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <div class="topbar"><a href="dashboard.php">&larr; Dashboard</a><strong>To-Do List</strong></div>

    <form method="post" class="inline-form">
      <input type="text" name="text" placeholder="New task" required>
      <button class="btn" name="add" value="1">Add</button>
    </form>

    <ul class="list">
      <?php foreach ($tasks as $t): ?>
        <li class="<?= $t['done'] ? 'done' : '' ?>">
          <span class="text"><?= htmlspecialchars($t['text']) ?></span>
          <div class="actions">
            <form method="post">
              <button name="toggle" value="<?= $t['id'] ?>" class="btn btn-secondary btn-small">
                <?= $t['done'] ? 'Undo' : 'Complete' ?>
              </button>
            </form>
            <form method="post">
              <button name="delete" value="<?= $t['id'] ?>" class="btn btn-danger btn-small">Delete</button>
            </form>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>

    <?php if (empty($tasks)): ?>
      <p class="muted" style="margin-top:24px;">No tasks yet. Add one above.</p>
    <?php endif; ?>
  </div>
</body>
</html>
