<?php
require_once 'includes/db.php';

$stmt = $db->query("SELECT * FROM cafes ORDER BY created_at DESC");
$cafes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php require_once 'includes/header.php'; ?>

<!-- Header -->
<header class="masthead" style="background-image: url('img/header-bg.jpg')">
  <div class="container">
    <div class="masthead-subheading">Bienvenido a Coffee World</div>
    <div class="masthead-heading text-uppercase">Descubre el cafe del mundo</div>
    <a class="btn btn-primary btn-xl text-uppercase" href="new.php">Compartir tu Cafe</a>
  </div>
</header>

<!-- Catalogo -->
<section class="page-section" id="catalogo">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-heading text-uppercase">Catalogo de Cafes</h2>
      <h3 class="section-subheading text-muted">Cafes compartidos por nuestra comunidad</h3>
    </div>

    <!-- Busqueda -->
    <div class="row justify-content-center mb-4">
      <div class="col-md-6">
        <input type="text" id="searchInput" class="form-control" placeholder="Buscar por nombre u origen..." />
      </div>
    </div>

    <div class="row" id="cafesGrid">
      <?php if (count($cafes) === 0): ?>
        <div class="col-12 text-center">
          <p class="text-muted">No hay cafes registrados aun. <a href="new.php">Se el primero en compartir uno</a>.</p>
        </div>
      <?php else: ?>
        <?php foreach ($cafes as $cafe): ?>
        <div class="col-md-4 mb-4 cafe-card" data-name="<?= strtolower($cafe['name']) ?>" data-origin="<?= strtolower($cafe['origin']) ?>">
          <div class="card h-100 shadow-sm">
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($cafe['name']) ?></h5>
              <h6 class="card-subtitle mb-2 text-muted"><?= htmlspecialchars($cafe['origin']) ?></h6>
              <p class="card-text"><?= htmlspecialchars(substr($cafe['description'], 0, 100)) ?>...</p>
              <div class="mb-2">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                  <i class="bi bi-star<?= $i <= $cafe['rating'] ? '-fill text-warning' : '' ?>"></i>
                <?php endfor; ?>
              </div>
              <p class="fw-bold">$<?= number_format($cafe['price'], 2) ?> MXN</p>
              <p class="text-muted small">Por: <?= htmlspecialchars($cafe['author']) ?></p>
            </div>
            <div class="card-footer d-flex justify-content-between">
              <a href="detail.php?id=<?= $cafe['id'] ?>" class="btn btn-primary btn-sm">Ver mas</a>
              <div>
                <a href="edit.php?id=<?= $cafe['id'] ?>" class="btn btn-outline-secondary btn-sm">Editar</a>
                <form action="delete.php" method="POST" style="display:inline"
                  onsubmit="return confirm('¿Eliminar este cafe?')">
                  <input type="hidden" name="id" value="<?= $cafe['id'] ?>">
                  <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                </form>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

  </div>
</section>

<?php require_once 'includes/footer.php'; ?>