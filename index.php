<?php require_once 'includes/db.php'; ?>
<?php require_once 'includes/header.php'; ?>

<!-- Hero -->
<header class="masthead" style="background-image: url('img/header-bg.jpg')">
  <div class="container">
    <div class="masthead-subheading">Bienvenido a Coffee World</div>
    <div class="masthead-heading text-uppercase">Descubre el cafe del mundo</div>
    <a class="btn btn-primary btn-xl text-uppercase" href="catalogo.php">Ver Catalogo</a>
  </div>
</header>

<!-- Sobre nosotros -->
<section class="page-section" id="about">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-heading text-uppercase">Que es Coffee World</h2>
      <h3 class="section-subheading text-muted">Un espacio para los amantes del cafe</h3>
    </div>
    <div class="row text-center">
      <div class="col-md-4">
        <i class="bi bi-cup-hot" style="font-size: 3rem; color: #ffc800;"></i>
        <h4 class="my-3">Descubre</h4>
        <p class="text-muted">Explora cafes de distintas partes del mundo compartidos por nuestra comunidad.</p>
      </div>
      <div class="col-md-4">
        <i class="bi bi-share" style="font-size: 3rem; color: #ffc800;"></i>
        <h4 class="my-3">Comparte</h4>
        <p class="text-muted">Agrega tu cafe favorito al catalogo y cuentale al mundo sus caracteristicas.</p>
      </div>
      <div class="col-md-4">
        <i class="bi bi-star" style="font-size: 3rem; color: #ffc800;"></i>
        <h4 class="my-3">Califica</h4>
        <p class="text-muted">Dale una calificacion a cada cafe y ayuda a otros a encontrar el mejor.</p>
      </div>
    </div>
  </div>
</section>

<!-- Call to action -->
<section class="page-section bg-dark text-white">
  <div class="container text-center">
    <h2 class="mb-4">Listo para compartir tu cafe?</h2>
    <a class="btn btn-primary btn-xl text-uppercase" href="new.php">Compartir Cafe</a>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>