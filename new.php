<?php
require_once 'includes/db.php';

$errors = [];
$data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name'        => trim($_POST['name'] ?? ''),
        'origin'      => trim($_POST['origin'] ?? ''),
        'roast'       => trim($_POST['roast'] ?? ''),
        'flavor'      => trim($_POST['flavor'] ?? ''),
        'price'       => trim($_POST['price'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'author'      => trim($_POST['author'] ?? ''),
        'rating'      => intval($_POST['rating'] ?? 1),
    ];

    if (strlen($data['name']) < 3)         $errors[] = "El nombre debe tener al menos 3 caracteres.";
    if (strlen($data['origin']) < 3)       $errors[] = "El origen debe tener al menos 3 caracteres.";
    if (strlen($data['roast']) < 3)        $errors[] = "El tostado debe tener al menos 3 caracteres.";
    if (strlen($data['flavor']) < 3)       $errors[] = "El sabor debe tener al menos 3 caracteres.";
    if (!is_numeric($data['price']) || $data['price'] <= 0) $errors[] = "El precio debe ser mayor a 0.";
    if (strlen($data['description']) < 10) $errors[] = "La descripcion debe tener al menos 10 caracteres.";
    if (strlen($data['author']) < 2)       $errors[] = "El autor debe tener al menos 2 caracteres.";
    if ($data['rating'] < 1 || $data['rating'] > 5) $errors[] = "La calificacion debe ser entre 1 y 5.";

    // Manejo de imagen
    $imagen = null;
    if (!empty($_FILES['imagen']['name'])) {
        // var_dump($_FILES['imagen']);
        // var_dump($rutaAbsoluta);
        // die();
        $ext = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
        $nombreArchivo = uniqid() . '.' . $ext;
        $rutaRelativa = 'img/cafes/' . $nombreArchivo;
        $rutaAbsoluta = __DIR__ . '/img/cafes/' . $nombreArchivo;
        if (!move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaAbsoluta)) {
            $errors[] = "Error al subir la imagen.";
        } else {
            $imagen = $rutaRelativa;
        }
    }

    if (empty($errors)) {
        $stmt = $db->prepare("INSERT INTO cafes (name, origin, roast, flavor, price, description, author, rating, imagen) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$data['name'], $data['origin'], $data['roast'], $data['flavor'], $data['price'], $data['description'], $data['author'], $data['rating'], $imagen]);
        header('Location: catalogo.php?saved=1');
        exit;
    }
}
?>
<?php require_once 'includes/header.php'; ?>

<header class="masthead" style="background-image: url('img/header-bg.jpg')">
  <div class="container">
    <div class="masthead-subheading">Comparte tu cafe favorito</div>
    <div class="masthead-heading text-uppercase">Nuevo Cafe</div>
  </div>
</header>

<section class="page-section">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-heading text-uppercase">Agregar Cafe</h2>
    </div>

    <div class="row justify-content-center">
      <div class="col-md-8">

        <div id="error-container">
          <?php foreach ($errors as $error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
          <?php endforeach; ?>
        </div>

        <form id="cafeForm" action="new.php" method="POST" enctype="multipart/form-data">
          <div class="form-floating mb-3">
            <input class="form-control" id="name" name="name" type="text"
              placeholder="Nombre" value="<?= htmlspecialchars($data['name'] ?? '') ?>" />
            <label for="name">Nombre del cafe</label>
          </div>
          <div class="form-floating mb-3">
            <input class="form-control" id="origin" name="origin" type="text"
              placeholder="Origen" value="<?= htmlspecialchars($data['origin'] ?? '') ?>" />
            <label for="origin">Origen</label>
          </div>
          <div class="form-floating mb-3">
            <input class="form-control" id="roast" name="roast" type="text"
              placeholder="Tostado" value="<?= htmlspecialchars($data['roast'] ?? '') ?>" />
            <label for="roast">Tipo de tostado</label>
          </div>
          <div class="form-floating mb-3">
            <input class="form-control" id="flavor" name="flavor" type="text"
              placeholder="Sabor" value="<?= htmlspecialchars($data['flavor'] ?? '') ?>" />
            <label for="flavor">Perfil de sabor</label>
          </div>
          <div class="form-floating mb-3">
            <input class="form-control" id="price" name="price" type="number"
              step="0.01" placeholder="Precio" value="<?= htmlspecialchars($data['price'] ?? '') ?>" />
            <label for="price">Precio (MXN)</label>
          </div>
          <div class="form-floating mb-3">
            <textarea class="form-control" id="description" name="description"
              placeholder="Descripcion" style="height: 120px"><?= htmlspecialchars($data['description'] ?? '') ?></textarea>
            <label for="description">Descripcion</label>
          </div>
          <div class="form-floating mb-3">
            <input class="form-control" id="author" name="author" type="text"
              placeholder="Autor" value="<?= htmlspecialchars($data['author'] ?? '') ?>" />
            <label for="author">Tu nombre</label>
          </div>
          <div class="mb-3">
            <label class="form-label">Calificacion</label>
            <select class="form-select" id="rating" name="rating">
              <?php for ($i = 1; $i <= 5; $i++): ?>
                <option value="<?= $i ?>" <?= ($data['rating'] ?? 3) == $i ? 'selected' : '' ?>>
                  <?= $i ?> <?= $i === 1 ? 'estrella' : 'estrellas' ?>
                </option>
              <?php endfor; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Imagen del cafe</label>
            <input class="form-control" type="file" name="imagen" accept="image/*" />
          </div>
          <button type="submit" class="btn btn-primary btn-xl text-uppercase">Guardar Cafe</button>
          <a href="index.php" class="btn btn-outline-secondary btn-xl text-uppercase ms-2">Cancelar</a>
        </form>

      </div>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>