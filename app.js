const express = require("express");
const path = require("path");
const cookieParser = require("cookie-parser");
const logger = require("morgan");

const rootRoutes = require("./routes/rootRoutes");
const cafesRoutes = require("./routes/cafesRoutes");

const app = express();

// Motor de vistas
app.set("views", path.join(__dirname, "views"));
app.set("view engine", "ejs");

// Middlewares
app.use(logger("dev"));
app.use(express.json());
app.use(express.urlencoded({ extended: false }));
app.use(cookieParser());
app.use(express.static(path.join(__dirname, "public")));

// Rutas
app.use("/", rootRoutes);
app.use("/cafes", cafesRoutes);

// Manejo de 404
app.use((req, res) => {
  res
    .status(404)
    .render("error", { message: "Página no encontrada", status: 404 });
});

// Manejo de errores generales
app.use((err, req, res, next) => {
  console.error(err.stack);
  res.status(err.status || 500).render("error", {
    message: err.message,
    status: err.status || 500,
  });
});

module.exports = app;
