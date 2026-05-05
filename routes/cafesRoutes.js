const express = require("express");
const router = express.Router();
const cafesControllers = require("../controllers/cafesControllers");

// Listar todos
router.get("/", cafesControllers.getAll);

// Formulario nuevo café
router.get("/new", cafesControllers.getNew);

// Crear café
router.post("/store", cafesControllers.create);

// Detalle de un café
router.get("/:id", cafesControllers.getOne);

// Formulario editar café
router.get("/:id/edit", cafesControllers.getEdit);

// Actualizar café
router.post("/:id/update", cafesControllers.update);

// Eliminar café
router.post("/:id/delete", cafesControllers.remove);

module.exports = router;
