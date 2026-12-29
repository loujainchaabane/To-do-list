<?php
require 'config.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add']) && trim($_POST['text']) !== '') {
        run_py('goal_add',    [$_SESSION['user_id'], trim($_POST['text']), $_POST['deadline'] ?? '']);
    } elseif (isset($_POST['done'])) {
        run_py('goal_done',   [$_SESSION['user_id'], (int)$_POST['done']]);
    } elseif (isset($_POST['delete'])) {
        run_py('goal_delete', [$_SESSION['user_id'], (int)$_POST['delete']]);
    }
    header('Location: goals.php'); exit;
}

$goals = json_decode(run_py('goal_list', [$_SESSION['user_id']]), true) ?: [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Goals - Bloom</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <div class="topbar"><a href="dashboard.php">&larr; Dashboard</a><strong>Goals</strong></div>

    <form method="post">
      <label for="text">Goal</label>
      <input type="text" id="text" name="text" required>

      <label for="deadline">Deadline (optional)</label>
      <input type="date" id="deadline" name="deadline">

      <button class="btn" name="add" value="1">Add goal</button>
    </form>

    <ul class="list">
      <?php foreach ($goals as $g): ?>
        <li class="<?= $g['done'] ? 'done' : '' ?>">
          <div>
            <span class="text"><?= htmlspecialchars($g['text']) ?></span>
            <?php if ($g['deadline']): ?>
              <br><small>Due <?= htmlspecialchars($g['deadline']) ?></small>
            <?php endif; ?>
          </div>
          <div class="actions">
            <form method="post">
              <button name="done" value="<?= $g['id'] ?>" class="btn btn-secondary btn-small">
                <?= $g['done'] ? 'Undo' : 'Complete' ?>
              </button>
            </form>
            <form method="post">
              <button name="delete" value="<?= $g['id'] ?>" class="btn btn-danger btn-small">Delete</button>
            </form>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>

    <?php if (empty($goals)): ?>
      <p class="muted" style="margin-top:24px;">No goals yet. Add one above.</p>
    <?php endif; ?>
  </div>
</body>
</html>
