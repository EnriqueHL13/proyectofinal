<?php
// Conexión a la base de datos SQLite
$db = new PDO('sqlite:' . __DIR__ . '/../database.db');
 
// Activar errores como excepciones
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 
// Crear tabla "cafes" si no existe
$db->exec("CREATE TABLE IF NOT EXISTS cafes (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  name        TEXT    NOT NULL,
  origin      TEXT    NOT NULL,
  roast       TEXT    NOT NULL,
  flavor      TEXT    NOT NULL,
  price       REAL    NOT NULL,
  description TEXT    NOT NULL,
  author      TEXT    NOT NULL,
  rating      INTEGER NOT NULL DEFAULT 1,
  imagen      TEXT    DEFAULT NULL,
  created_at  TEXT    DEFAULT (datetime('now'))
)");
?>
 