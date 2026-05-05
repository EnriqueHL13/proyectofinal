const Database = require("better-sqlite3");
const path = require("path");

const db = new Database(path.join(__dirname, "cafes.db"));

db.pragma("journal_mode = WAL");

db.exec(`
  CREATE TABLE IF NOT EXISTS cafes (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    name       TEXT    NOT NULL,
    origin     TEXT    NOT NULL,
    roast      TEXT    NOT NULL,
    flavor     TEXT    NOT NULL,
    price      REAL    NOT NULL,
    created_at TEXT    DEFAULT (datetime('now'))
  )
`);

console.log("Conectado a SQLite ✓");

module.exports = db;
