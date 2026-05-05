const express = require("express");
const router = express.Router();
const cafesControllers = require("../controllers/cafesControllers");

router.get("/", cafesControllers.getAll);

module.exports = router;
