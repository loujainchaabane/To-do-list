import sqlite3, os
db = os.path.join(os.path.dirname(__file__), "data.db")
conn = sqlite3.connect(db)
c = conn.cursor()
c.executescript("""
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