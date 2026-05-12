<?php
require_once 'includes/db.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    header('Location: catalogo.php');
    exit;
}

$stmt = $db->prepare("SELECT * FROM cafes WHERE id = ?");
$stmt->execute([$id]);
$cafe = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cafe) {
    header('Location: catalogo.php');
    exit;
}
?>
<?php require_once 'includes/header.php'; ?>

<header class="masthead" style="background-image: url('img/header-bg.jpg')">
  <div class="container">
    <div class="masthead-subheading"><?= htmlspecialchars($cafe['origin']) ?></div>
    <div class="masthead-heading text-uppercase"><?= htmlspecialchars($cafe['name']) ?></div>
  </div>
</header>

<section class="page-section">
  <div class="container">
    <div class="row justify-content-center">

      <!-- Imagen -->
      <div class="col-md-5 mb-4">
        <?php if ($cafe['imagen']): ?>
          <img src="<?= htmlspecialchars($cafe['imagen']) ?>"
            class="img-fluid rounded shadow" alt="<?= htmlspecialchars($cafe['name']) ?>" />
        <?php else: ?>
          <div class="rounded shadow d-flex align-items-center justify-content-center bg-dark text-white"
            style="height: 350px;">
            <i class="bi bi-cup-hot" style="font-size: 5rem;"></i>
          </div>
        <?php endif; ?>
      </div>

      <!-- Informacion -->
      <div class="col-md-6 ms-md-4">
        <h2 class="section-heading text-uppercase"><?= htmlspecialchars($cafe['name']) ?></h2>

        <div class="mb-3">
          <?php for ($i = 1; $i <= 5; $i++): ?>
            <i class="bi bi-star<?= $i <= $cafe['rating'] ? '-fill text-warning' : '' ?>"
              style="font-size: 1.3rem;"></i>
          <?php endfor; ?>
        </div>

        <table class="table">
          <tr>
            <th>Origen</th>
            <td><?= htmlspecialchars($cafe['origin']) ?></td>
          </tr>
          <tr>
            <th>Tostado</th>
            <td><?= htmlspecialchars($cafe['roast']) ?></td>
          </tr>
          <tr>
            <th>Sabor</th>
            <td><?= htmlspecialchars($cafe['flavor']) ?></td>
          </tr>
          <tr>
            <th>Precio</th>
            <td>$<?= number_format($cafe['price'], 2) ?> MXN</td>
          </tr>
          <tr>
            <th>Autor</th>
            <td><?= htmlspecialchars($cafe['author']) ?></td>
          </tr>
          <tr>
            <th>Fecha</th>
            <td><?= $cafe['created_at'] ?></td>
          </tr>
        </table>

        <h4 class="mt-4">Descripcion</h4>
        <p class="text-muted"><?= htmlspecialchars($cafe['description']) ?></p>

        <div class="mt-4 d-flex gap-2">
          <a href="edit.php?id=<?= $cafe['id'] ?>" class="btn btn-primary">Editar</a>
          <form action="delete.php" method="POST"
            onsubmit="return confirm('¿Eliminar este cafe?')">
            <input type="hidden" name="id" value="<?= $cafe['id'] ?>">
            <button type="submit" class="btn btn-danger">Eliminar</button>
          </form>
          <a href="catalogo.php" class="btn btn-outline-secondary">Volver al catalogo</a>
        </div>

      </div>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>