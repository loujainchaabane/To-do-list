<?php
require 'config.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $bday = trim($_POST['birthdate'] ?? '');
    $pw   = $_POST['password'] ?? '';

    if ($name === '' || $bday === '' || $pw === '') {
        $error = 'Please fill in all fields.';
    } else {
        $db = db();

        // Look for an existing account with this name + birthdate
        $check = $db->prepare('SELECT id, name, password FROM users WHERE name = ? AND birthdate = ?');
        $check->bindValue(1, $name, SQLITE3_TEXT);
        $check->bindValue(2, $bday, SQLITE3_TEXT);
        $row = $check->execute()->fetchArray(SQLITE3_ASSOC);

        if ($row) {
            // Existing account: log in
            if (password_verify($pw, $row['password'])) {
                $_SESSION['user_id']   = $row['id'];
                $_SESSION['user_name'] = $row['name'];
                header('Location: dashboard.php'); exit;
            }
            $error = 'Incorrect password.';
        } else {
            // New account: create it
            $ins = $db->prepare('INSERT INTO users(name, birthdate, password) VALUES (?,?,?)');
            $ins->bindValue(1, $name, SQLITE3_TEXT);
            $ins->bindValue(2, $bday, SQLITE3_TEXT);
            $ins->bindValue(3, password_hash($pw, PASSWORD_DEFAULT), SQLITE3_TEXT);
            $ins->execute();
            $_SESSION['user_id']   = $db->lastInsertRowID();
            $_SESSION['user_name'] = $name;
            header('Location: dashboard.php'); exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sign up or log in - Bloom</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container narrow">
    <h1>Sign up or log in</h1>
    <p>New here? Fill in the form to create an account. Returning? Enter the same name, birthday and password.</p>

    <?php if ($error): ?>
      <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">
      <label for="name">Name</label>
      <input type="text" id="name" name="name" required>

      <label for="birthdate">Birthday</label>
      <input type="date" id="birthdate" name="birthdate" required>

      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>

      <button class="btn" type="submit">Continue</button>
    </form>
  </div>
</body>
</html>
