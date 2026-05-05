const db = require("../db/database");

// Obtener todos los cafés
const getAll = () => {
  return db.prepare("SELECT * FROM cafes ORDER BY created_at DESC").all();
};

// Obtener un café por ID
const getById = (id) => {
  return db.prepare("SELECT * FROM cafes WHERE id = ?").get(id);
};

// Crear un nuevo café
const create = (data) => {
  const stmt = db.prepare(`
    INSERT INTO cafes (name, origin, roast, flavor, price)
    VALUES (@name, @origin, @roast, @flavor, @price)
  `);
  const result = stmt.run(data);
  return getById(result.lastInsertRowid);
};

// Actualizar un café
const update = (id, data) => {
  db.prepare(
    `
    UPDATE cafes
    SET name = @name, origin = @origin, roast = @roast, flavor = @flavor, price = @price
    WHERE id = @id
  `,
  ).run({ ...data, id });
  return getById(id);
};

// Eliminar un café
const remove = (id) => {
  db.prepare("DELETE FROM cafes WHERE id = ?").run(id);
};

module.exports = { getAll, getById, create, update, remove };
