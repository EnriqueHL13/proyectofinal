<?php
require_once 'includes/db.php';

$stmt = $db->query("SELECT * FROM cafes ORDER BY created_at DESC");
$cafes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php require_once 'includes/header.php'; ?>

<header class="masthead" style="background-image: url('img/header-bg.jpg')">
  <div class="container">
    <div class="masthead-subheading">Explora nuestra coleccion</div>
    <div class="masthead-heading text-uppercase">Catalogo de Cafes</div>
  </div>
</header>

<section class="page-section">
  <div class="container">

    <!-- Busqueda -->
    <div class="row justify-content-center mb-5">
      <div class="col-md-6">
        <input type="text" id="searchInput" class="form-control form-control-lg"
          placeholder="Buscar por nombre u origen..." />
      </div>
    </div>

    <div class="row" id="cafesGrid">
      <?php if (count($cafes) === 0): ?>
        <div class="col-12 text-center">
          <p class="text-muted">No hay cafes registrados aun. 
            <a href="new.php">Se el primero en compartir uno</a>.
          </p>
        </div>
      <?php else: ?>
        <?php foreach ($cafes as $cafe): ?>
        <div class="col-md-4 mb-4 cafe-card"
          data-name="<?= strtolower($cafe['name']) ?>"
          data-origin="<?= strtolower($cafe['origin']) ?>">
          <div class="card h-100 shadow-sm">

            <!-- Imagen -->
            <?php if ($cafe['imagen']): ?>
              <img src="<?= htmlspecialchars($cafe['imagen']) ?>"
                class="card-img-top" style="height: 200px; object-fit: cover;"
                alt="<?= htmlspecialchars($cafe['name']) ?>" />
            <?php else: ?>
              <div style="height: 200px; background-color: #212529; display: flex;
                align-items: center; justify-content: center;">
                <i class="bi bi-cup-hot text-white" style="font-size: 3rem;"></i>
              </div>
            <?php endif; ?>

            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($cafe['name']) ?></h5>
              <p class="text-muted small mb-1">
                <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($cafe['origin']) ?> &nbsp;|&nbsp;
                <i class="bi bi-fire"></i> <?= htmlspecialchars($cafe['roast']) ?>
              </p>
              <p class="text-muted small mb-2">
                Por: <?= htmlspecialchars($cafe['author']) ?>
              </p>
              <div>
                <?php for ($i = 1; $i <= 5; $i++): ?>
                  <i class="bi bi-star<?= $i <= $cafe['rating'] ? '-fill text-warning' : '' ?>"></i>
                <?php endfor; ?>
              </div>
            </div>

            <div class="card-footer">
              <a href="detail.php?id=<?= $cafe['id'] ?>"
                class="btn btn-primary btn-sm w-100">Ver mas</a>
            </div>

          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

  </div>
</section>

<?php require_once 'includes/footer.php'; ?>