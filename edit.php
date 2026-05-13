<?php
require_once 'includes/db.php';

$id = intval($_GET['id'] ?? $_POST['id'] ?? 0);
if (!$id) {
    header('Location: catalogo.php');
    exit;
}

$errors = [];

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

    // Manejo de imagen
    $imagen = $_POST['imagen_actual'] ?? null;
    if (!empty($_FILES['imagen']['name'])) {
        $ext = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
        $nombreArchivo = uniqid() . '.' . $ext;
        $rutaRelativa = 'img/cafes/' . $nombreArchivo;
        $rutaAbsoluta = __DIR__ . '/img/cafes/' . $nombreArchivo;
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaAbsoluta)) {
            if ($imagen && file_exists(__DIR__ . '/' . $imagen)) unlink(__DIR__ . '/' . $imagen);
            $imagen = $rutaRelativa;
        }
    }

    if (empty($errors)) {
        $stmt = $db->prepare("UPDATE cafes SET name=?, origin=?, roast=?, flavor=?, price=?, description=?, author=?, rating=?, imagen=? WHERE id=?");
        $stmt->execute([$data['name'], $data['origin'], $data['roast'], $data['flavor'], $data['price'], $data['description'], $data['author'], $data['rating'], $imagen, $id]);
        header('Location: detail.php?id=' . $id . '&saved=1');
        exit;
    }
} else {
    $stmt = $db->prepare("SELECT * FROM cafes WHERE id = ?");
    $stmt->execute([$id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$data) {
        header('Location: catalogo.php');
        exit;
    }
}
?>
<?php require_once 'includes/header.php'; ?>

<header class="masthead" style="background-image: url('img/Contact-bg.png')">
  <div class="container">
    <div class="masthead-subheading">Modifica la informacion</div>
    <div class="masthead-heading text-uppercase">Editar Cafe</div>
  </div>
</header>

<section class="page-section">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-heading text-uppercase">Editar Cafe</h2>
    </div>

    <div class="row justify-content-center">
      <div class="col-md-8">

        <div id="error-container">
          <?php foreach ($errors as $error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
          <?php endforeach; ?>
        </div>

        <form id="cafeForm" action="edit.php" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="id" value="<?= $id ?>">
          <input type="hidden" name="imagen_actual" value="<?= htmlspecialchars($data['imagen'] ?? '') ?>">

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
            <label class="form-label">Imagen</label>
            <?php if (!empty($data['imagen'])): ?>
              <div class="mb-2">
                <img src="<?= htmlspecialchars($data['imagen']) ?>"
                  style="height: 100px; object-fit: cover;" class="rounded" />
                <p class="text-muted small">Imagen actual — sube una nueva para reemplazarla</p>
              </div>
            <?php endif; ?>
            <input class="form-control" type="file" name="imagen" accept="image/*" />
          </div>

          <button type="submit" class="btn btn-primary btn-xl text-uppercase">Guardar Cambios</button>
          <a href="detail.php?id=<?= $id ?>" class="btn btn-outline-secondary btn-xl text-uppercase ms-2">Cancelar</a>
        </form>

      </div>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>