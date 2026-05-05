const Cafe = require("../models/Cafe");

// Mostrar todos los cafés
exports.getAll = (req, res) => {
  const cafes = Cafe.getAll();
  res.render("index", { cafes });
};

// Mostrar detalle de un café
exports.getOne = (req, res) => {
  const cafe = Cafe.getById(req.params.id);
  if (!cafe)
    return res
      .status(404)
      .render("error", { message: "Café no encontrado", status: 404 });
  res.render("cafe", { cafe });
};

// Mostrar formulario de nuevo café
exports.getNew = (req, res) => {
  res.render("newCafe", { errors: [], data: {} });
};

// Crear nuevo café
exports.create = (req, res) => {
  const { name, origin, roast, flavor, price } = req.body;
  const errors = [];

  if (!name || name.trim().length < 3)
    errors.push("El nombre debe tener al menos 3 caracteres.");
  if (!origin || origin.trim().length < 3)
    errors.push("El origen debe tener al menos 3 caracteres.");
  if (!roast || roast.trim().length < 3)
    errors.push("El tostado debe tener al menos 3 caracteres.");
  if (!flavor || flavor.trim().length < 3)
    errors.push("El sabor debe tener al menos 3 caracteres.");
  if (!price || isNaN(price) || Number(price) <= 0)
    errors.push("El precio debe ser un número mayor a 0.");

  if (errors.length > 0) {
    return res.render("newCafe", { errors, data: req.body });
  }

  const cafe = Cafe.create({
    name: name.trim(),
    origin: origin.trim(),
    roast: roast.trim(),
    flavor: flavor.trim(),
    price: Number(price),
  });
  res.redirect(`/cafes/${cafe.id}`);
};

// Mostrar formulario de edición
exports.getEdit = (req, res) => {
  const cafe = Cafe.getById(req.params.id);
  if (!cafe)
    return res
      .status(404)
      .render("error", { message: "Café no encontrado", status: 404 });
  res.render("editCafe", { cafe, errors: [] });
};

// Actualizar café
exports.update = (req, res) => {
  const { name, origin, roast, flavor, price } = req.body;
  const errors = [];

  if (!name || name.trim().length < 3)
    errors.push("El nombre debe tener al menos 3 caracteres.");
  if (!origin || origin.trim().length < 3)
    errors.push("El origen debe tener al menos 3 caracteres.");
  if (!roast || roast.trim().length < 3)
    errors.push("El tostado debe tener al menos 3 caracteres.");
  if (!flavor || flavor.trim().length < 3)
    errors.push("El sabor debe tener al menos 3 caracteres.");
  if (!price || isNaN(price) || Number(price) <= 0)
    errors.push("El precio debe ser un número mayor a 0.");

  if (errors.length > 0) {
    const cafe = Cafe.getById(req.params.id);
    return res.render("editCafe", { cafe, errors });
  }

  Cafe.update(req.params.id, {
    name: name.trim(),
    origin: origin.trim(),
    roast: roast.trim(),
    flavor: flavor.trim(),
    price: Number(price),
  });
  res.redirect(`/cafes/${req.params.id}`);
};

// Eliminar café
exports.remove = (req, res) => {
  Cafe.remove(req.params.id);
  res.redirect("/");
};
