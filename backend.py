#!/usr/bin/env python3
"""
Bloom App Backend — single-file Python helper.
Usage:  python3 backend.py <command> [args...]

Commands:
  init                                  -> create tables
  task_add   <uid> <text>
  task_toggle <uid> <task_id>
  task_delete <uid> <task_id>
  task_list  <uid>                      -> JSON
  goal_add    <uid> <text> <deadline>
  goal_done   <uid> <goal_id>
  goal_delete <uid> <goal_id>
  goal_list   <uid>                     -> JSON
  progress    <uid>                     -> JSON
  contact_save <name> <email> <message>
"""

import sys, os, json, sqlite3

DB = os.path.join(os.path.dirname(os.path.abspath(__file__)), "data.db")


def connect():
    conn = sqlite3.connect(DB, timeout=5)
    conn.execute("PRAGMA journal_mode=WAL")
    return conn


def init_db():
    conn = connect()
    conn.executescript("""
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
    """)
    conn.commit()
    conn.close()
    print("Database ready ✨")


# ---------- Tasks ----------
def task_add(uid, text):
    c = connect()
    c.execute("INSERT INTO tasks(user_id,text) VALUES(?,?)", (int(uid), text))
    c.commit(); c.close()


def task_toggle(uid, tid):
    c = connect()
    c.execute("UPDATE tasks SET done = 1-done WHERE id=? AND user_id=?", (int(tid), int(uid)))
    c.commit(); c.close()


def task_delete(uid, tid):
    c = connect()
    c.execute("DELETE FROM tasks WHERE id=? AND user_id=?", (int(tid), int(uid)))
    c.commit(); c.close()


def task_list(uid):
    c = connect()
    rows = c.execute(
        "SELECT id,text,done FROM tasks WHERE user_id=? ORDER BY id DESC",
        (int(uid),)
    ).fetchall()
    c.close()
    print(json.dumps([{"id": r[0], "text": r[1], "done": r[2]} for r in rows]))


# ---------- Goals ----------
def goal_add(uid, text, deadline):
    c = connect()
    c.execute("INSERT INTO goals(user_id,text,deadline) VALUES(?,?,?)",
              (int(uid), text, deadline))
    c.commit(); c.close()


def goal_done(uid, gid):
    c = connect()
    c.execute("UPDATE goals SET done=1-done WHERE id=? AND user_id=?",
              (int(gid), int(uid)))
    c.commit(); c.close()


def goal_delete(uid, gid):
    c = connect()
    c.execute("DELETE FROM goals WHERE id=? AND user_id=?", (int(gid), int(uid)))
    c.commit(); c.close()


def goal_list(uid):
    c = connect()
    rows = c.execute(
        "SELECT id,text,deadline,done FROM goals WHERE user_id=? ORDER BY id DESC",
        (int(uid),)
    ).fetchall()
    c.close()
    print(json.dumps([
        {"id": r[0], "text": r[1], "deadline": r[2], "done": r[3]}
        for r in rows
    ]))


# ---------- Progress ----------
def progress(uid):
    c = connect()
    total = c.execute("SELECT COUNT(*) FROM tasks WHERE user_id=?", (int(uid),)).fetchone()[0]
    done  = c.execute("SELECT COUNT(*) FROM tasks WHERE user_id=? AND done=1", (int(uid),)).fetchone()[0]
    c.close()
    pct = int(done * 100 / total) if total else 0
    print(json.dumps({"total": total, "done": done, "percent": pct}))


# ---------- Contacts ----------
def contact_save(name, email, message):
    c = connect()
    c.execute("INSERT INTO contacts(name,email,message) VALUES(?,?,?)",
              (name, email, message))
    c.commit(); c.close()


# ---------- Dispatcher ----------
def main():
    if len(sys.argv) < 2:
        print("no command", file=sys.stderr); sys.exit(1)

    cmd, a = sys.argv[1], sys.argv[2:]

    routes = {
        "init":         lambda: init_db(),
        "task_add":     lambda: task_add(a[0], a[1]),
        "task_toggle":  lambda: task_toggle(a[0], a[1]),
        "task_delete":  lambda: task_delete(a[0], a[1]),
        "task_list":    lambda: task_list(a[0]),
        "goal_add":     lambda: goal_add(a[0], a[1], a[2] if len(a) > 2 else ""),
        "goal_done":    lambda: goal_done(a[0], a[1]),
        "goal_delete":  lambda: goal_delete(a[0], a[1]),
        "goal_list":    lambda: goal_list(a[0]),
        "progress":     lambda: progress(a[0]),
        "contact_save": lambda: contact_save(a[0], a[1], a[2]),
    }

    if cmd not in routes:
        print(f"unknown command: {cmd}", file=sys.stderr); sys.exit(1)

    try:
        routes[cmd]()
    except Exception as e:
        print(f"error: {e}", file=sys.stderr); sys.exit(1)


if __name__ == "__main__":
    main()