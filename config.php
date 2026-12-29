<?php
session_start();
$db_file = __DIR__ . '/data.db';

// handle logout from anywhere
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: signup.php');
    exit;
}

function db() {
    global $db_file;
    $conn = new SQLite3($db_file);
    $conn->enableExceptions(true);
    $conn->busyTimeout(3000);
    // Make sure every table exists (safe to run on every request)
    $conn->exec("
        CREATE TABLE IF NOT EXISTS users(
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT, birthdate TEXT, password TEXT
        );
        CREATE TABLE IF NOT EXISTS tasks(
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER, text TEXT, done INTEGER DEFAULT 0,
            created TEXT DEFAULT CURRENT_TIMESTAMP
        );
        CREATE TABLE IF NOT EXISTS goals(
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER, text TEXT, deadline TEXT, done INTEGER DEFAULT 0
        );
        CREATE TABLE IF NOT EXISTS contacts(
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT, email TEXT, message TEXT,
            sent TEXT DEFAULT CURRENT_TIMESTAMP
        );
    ");
    return $conn;
}

// Run a prepared statement. Integers are bound as INTEGER, everything else as TEXT.
function db_exec($conn, $sql, $params = []) {
    $st = $conn->prepare($sql);
    foreach ($params as $i => $p) {
        $st->bindValue($i + 1, $p, is_int($p) ? SQLITE3_INTEGER : SQLITE3_TEXT);
    }
    return $st->execute();
}

function db_rows($conn, $sql, $params = []) {
    $res = db_exec($conn, $sql, $params);
    $rows = [];
    while ($r = $res->fetchArray(SQLITE3_ASSOC)) $rows[] = $r;
    return $rows;
}

function run_py($cmd, $args = []) {
    try {
        $c = db();
        $uid = (int)($args[0] ?? 0);

        switch ($cmd) {
            // ----- Tasks -----
            case 'task_add':
                db_exec($c, 'INSERT INTO tasks(user_id,text) VALUES(?,?)', [$uid, (string)$args[1]]);
                return '';
            case 'task_toggle':
                db_exec($c, 'UPDATE tasks SET done = 1-done WHERE id=? AND user_id=?', [(int)$args[1], $uid]);
                return '';
            case 'task_delete':
                db_exec($c, 'DELETE FROM tasks WHERE id=? AND user_id=?', [(int)$args[1], $uid]);
                return '';
            case 'task_list':
                return json_encode(array_map(fn($r) => [
                    'id' => (int)$r['id'], 'text' => $r['text'], 'done' => (int)$r['done']
                ], db_rows($c, 'SELECT id,text,done FROM tasks WHERE user_id=? ORDER BY id DESC', [$uid])));

            // ----- Goals -----
            case 'goal_add':
                db_exec($c, 'INSERT INTO goals(user_id,text,deadline) VALUES(?,?,?)',
                        [$uid, (string)$args[1], (string)($args[2] ?? '')]);
                return '';
            case 'goal_done':
                db_exec($c, 'UPDATE goals SET done = 1-done WHERE id=? AND user_id=?', [(int)$args[1], $uid]);
                return '';
            case 'goal_delete':
                db_exec($c, 'DELETE FROM goals WHERE id=? AND user_id=?', [(int)$args[1], $uid]);
                return '';
            case 'goal_list':
                return json_encode(array_map(fn($r) => [
                    'id' => (int)$r['id'], 'text' => $r['text'],
                    'deadline' => $r['deadline'], 'done' => (int)$r['done']
                ], db_rows($c, 'SELECT id,text,deadline,done FROM goals WHERE user_id=? ORDER BY id DESC', [$uid])));

            // ----- Progress -----
            case 'progress':
                $total = (int)db_rows($c, 'SELECT COUNT(*) n FROM tasks WHERE user_id=?', [$uid])[0]['n'];
                $done  = (int)db_rows($c, 'SELECT COUNT(*) n FROM tasks WHERE user_id=? AND done=1', [$uid])[0]['n'];
                return json_encode([
                    'total' => $total, 'done' => $done,
                    'percent' => $total ? intdiv($done * 100, $total) : 0
                ]);

            // ----- Contact -----
            case 'contact_save':
                db_exec($c, 'INSERT INTO contacts(name,email,message) VALUES(?,?,?)',
                        [(string)$args[0], (string)$args[1], (string)$args[2]]);
                return '';
        }
    } catch (Throwable $e) {
        error_log('Bloom DB error in ' . $cmd . ': ' . $e->getMessage());
    }
    return '';
}

function require_login() {
    if (empty($_SESSION['user_id'])) {
        header('Location: signup.php');
        exit;
    }
}
?>