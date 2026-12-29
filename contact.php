<?php
require 'config.php';
$sent = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    run_py('contact_save', [$_POST['name'], $_POST['email'], $_POST['message']]);
    $sent = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Contact - Bloom</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <div class="topbar"><a href="dashboard.php">&larr; Dashboard</a><strong>Contact</strong></div>

    <?php if ($sent): ?>
      <p class="success">Thanks, your message has been sent.</p>
    <?php endif; ?>

    <form method="post">
      <label for="name">Name</label>
      <input type="text" id="name" name="name" required>

      <label for="email">Email</label>
      <input type="email" id="email" name="email" required>

      <label for="message">Message</label>
      <textarea id="message" name="message" rows="5" required></textarea>

      <button class="btn" type="submit">Send message</button>
    </form>
  </div>
</body>
</html>
